
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../APP/Controller.php";
require_once __DIR__ . "/../APP/Mailer.php";

class VnpayController extends Controller
{
    private $donHangModel;

    public function __construct()
    {
        $this->donHangModel = $this->model("DonHangModel");
    }

    // Nạp cấu hình VNPAY
    private function napCauHinh()
    {
        $fileConfig = __DIR__ . "/../vnpay_php/config.php";

        if (!file_exists($fileConfig)) {
            throw new Exception(
                "Không tìm thấy vnpay_php/config.php. Kiểm tra vị trí thư mục."
            );
        }

        require $fileConfig;

        if (empty($vnp_TmnCode) || empty($vnp_HashSecret)) {
            throw new Exception(
                "Chưa cấu hình mã Terminal ID hoặc Secret Key VNPAY."
            );
        }

        $vnp_Returnurl =
            "http://localhost/TiMiShop/index.php?url=Vnpay/ketQua";

        return [
            "tmnCode" => $vnp_TmnCode,
            "hashSecret" => $vnp_HashSecret,
            "url" => $vnp_Url,
            "returnUrl" => $vnp_Returnurl,
            "expire" => $expire
        ];
    }

    // Gửi email xác nhận đơn hàng sau khi thanh toán thành công
    private function guiEmailXacNhanDonHang($maDH)
    {
        try {
            $thongTin = $this->donHangModel
                ->getThongTinEmailTheoDonHang($maDH);

            if (!$thongTin || empty($thongTin["email"])) {
                error_log("Không tìm thấy email đơn hàng: " . $maDH);
                return false;
            }

            $token = $this->donHangModel->taoTokenXacNhan($maDH);

            if (!$token) {
                error_log("Không thể tạo token đơn hàng: " . $maDH);
                return false;
            }

            $link = "http://localhost/TiMiShop/index.php"
                . "?url=DonHang/xacNhanDonHangQuaEmail"
                . "&token=" . urlencode($token);

            return Mailer::guiEmailXacNhanDonHang(
                $thongTin["email"],
                $thongTin["hoTen"],
                $maDH,
                $link
            );

        } catch (Throwable $e) {
            error_log(
                "Lỗi gửi email xác nhận đơn hàng #" .
                $maDH . ": " . $e->getMessage()
            );

            return false;
        }
    }

    // Chuyển khách sang cổng VNPAY
    public function thanhToan()
    {
        if (empty($_SESSION["maND"])) {
            header(
                "Location: /TiMiShop/index.php?url=NguoiDung/login"
            );
            exit;
        }

        try {
            $maDH = (int) ($_GET["maDH"] ?? 0);
            $maND = (int) $_SESSION["maND"];

            if ($maDH <= 0) {
                throw new Exception("Mã đơn hàng không hợp lệ.");
            }

            $donHang = $this->donHangModel
                ->getDonHangThanhToan($maDH, $maND);

            if (!$donHang) {
                throw new Exception(
                    "Không tìm thấy đơn hàng VNPAY của tài khoản này."
                );
            }

            if (
                $donHang["trangThaiGiaoDich"] !== "cho_thanh_toan" ||
                $donHang["trangThaiTT"] !== "chua_thanh_toan"
            ) {
                throw new Exception(
                    "Đơn hàng không còn ở trạng thái chờ thanh toán."
                );
            }

            $config = $this->napCauHinh();

            $soTien = (int) round(
                (float) $donHang["tongTien"]
            );

            if ($soTien <= 0) {
                throw new Exception("Số tiền thanh toán không hợp lệ.");
            }

            $vnp_TxnRef = (string) $maDH;

            $inputData = [
                "vnp_Version" => "2.1.0",
                "vnp_TmnCode" => $config["tmnCode"],
                "vnp_Amount" => $soTien * 100,
                "vnp_Command" => "pay",
                "vnp_CreateDate" => date("YmdHis"),
                "vnp_CurrCode" => "VND",
                "vnp_IpAddr" => $_SERVER["REMOTE_ADDR"] ?? "127.0.0.1",
                "vnp_Locale" => "vn",
                "vnp_OrderInfo" => "Thanh toan don hang " . $maDH,
                "vnp_OrderType" => "other",
                "vnp_ReturnUrl" => $config["returnUrl"],
                "vnp_TxnRef" => $vnp_TxnRef,
                "vnp_ExpireDate" => $config["expire"]
            ];

            ksort($inputData);

            $hashParts = [];
            $queryParts = [];

            foreach ($inputData as $key => $value) {
                $keyEncoded = urlencode((string) $key);
                $valueEncoded = urlencode((string) $value);

                $hashParts[] = $keyEncoded . "=" . $valueEncoded;
                $queryParts[] = $keyEncoded . "=" . $valueEncoded;
            }

            $hashData = implode("&", $hashParts);

            $secureHash = hash_hmac(
                "sha512",
                $hashData,
                $config["hashSecret"]
            );

            $paymentUrl =
                $config["url"] . "?" .
                implode("&", $queryParts) .
                "&vnp_SecureHash=" . $secureHash;

            header("Location: " . $paymentUrl);
            exit;

        } catch (Throwable $e) {
            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                "UTF-8"
            );
            exit;
        }
    }

    // Kiểm tra chữ ký dữ liệu VNPAY
    private function kiemTraChuKy($duLieu, $hashSecret)
    {
        if (empty($duLieu["vnp_SecureHash"])) {
            return false;
        }

        $chuKyNhan = $duLieu["vnp_SecureHash"];

        unset($duLieu["vnp_SecureHash"]);
        unset($duLieu["vnp_SecureHashType"]);

        ksort($duLieu);

        $hashParts = [];

        foreach ($duLieu as $key => $value) {
            $hashParts[] =
                urlencode((string) $key) . "=" .
                urlencode((string) $value);
        }

        $hashData = implode("&", $hashParts);

        $chuKyTinh = hash_hmac(
            "sha512",
            $hashData,
            $hashSecret
        );

        return hash_equals($chuKyTinh, $chuKyNhan);
    }

    // Khách quay lại TiMiShop sau thanh toán
    public function ketQua()
    {
        $thanhCong = false;
        $thongBao = "Không thể xác minh kết quả giao dịch.";
        $maDH = (int) ($_GET["vnp_TxnRef"] ?? 0);

        try {
            $config = $this->napCauHinh();

            $duLieu = [];

            foreach ($_GET as $key => $value) {
                if (strpos($key, "vnp_") === 0) {
                    $duLieu[$key] = $value;
                }
            }

            if (!$this->kiemTraChuKy(
                $duLieu,
                $config["hashSecret"]
            )) {
                throw new Exception(
                    "Chữ ký VNPAY không hợp lệ."
                );
            }

            $maDH = (int) ($duLieu["vnp_TxnRef"] ?? 0);
            $soTienVnpay = (int) ($duLieu["vnp_Amount"] ?? 0);
            $maGiaoDich = $duLieu["vnp_TransactionNo"] ?? "";

            $giaoDichThanhCong =
                ($duLieu["vnp_ResponseCode"] ?? "") === "00" &&
                ($duLieu["vnp_TransactionStatus"] ?? "") === "00";

            $ketQua = $this->donHangModel->xuLyKetQuaVnpay(
                $maDH,
                $giaoDichThanhCong,
                $maGiaoDich,
                $soTienVnpay
            );

            $thanhCong = !empty($ketQua["success"]);
            $thongBao = $ketQua["message"];

            // Chỉ gửi email khi thanh toán thành công lần đầu
            if (
                $thanhCong &&
                empty($ketQua["already"])
            ) {
                $guiMail = $this->guiEmailXacNhanDonHang($maDH);

                if ($guiMail) {
                    $thongBao .=
                        " Email xác nhận đơn hàng đã được gửi. Vui lòng kiểm tra hộp thư.";
                } else {
                    $thongBao .=
                        " Tuy nhiên, hệ thống chưa gửi được email xác nhận.";
                }
            }

        } catch (Throwable $e) {
            $thongBao = $e->getMessage();
        }

        $this->view("thanhtoan/vnpay_ketqua", [
            "maDH" => $maDH,
            "thanhCong" => $thanhCong,
            "thongBao" => $thongBao
        ]);
    }
}
