<?php

require_once __DIR__ . "/../APP/Controller.php";
require_once __DIR__ . "/../APP/Mailer.php";

class QuanLyDonHangController extends Controller
{
    private $donHangModel;

    public function __construct()
    {
        $this->donHangModel = $this->model("QuanLyDonHangModel");
    }

    // Danh sách đơn hàng
    public function index()
    {
    $this->checkRole(["admin", "nhanvien"]);

        $danhSach = $this->donHangModel->getDanhSachDonHang();

        $this->view("quanlydonhang/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Chi tiết đơn hàng
    public function chiTiet($maDH)
    {
        $this->checkRole(["admin", "nhanvien"]);

        $maDH = (int) $maDH;

        if ($maDH <= 0) {
            $this->thongBao("Mã đơn hàng không hợp lệ.");
            exit;
        }

        $danhSach = $this->donHangModel->getChiTietDonHang($maDH);

        if (empty($danhSach)) {
            $this->thongBao("Không tìm thấy đơn hàng.");
            exit;
        }

        $donHang = $danhSach[0];

        $this->view("quanlydonhang/chitiet", [
            "donHang" => $donHang,
            "danhSach" => $danhSach
        ]);
    }

   
    // Cập nhật trạng thái đơn hàng
    public function capNhatTrangThai($maDH)
    {
        $this->checkRole(["admin", "nhanvien"]);

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=QuanLyDonHang/index");
            exit;
        }

        $maDH = (int) $maDH;
        $trangThaiMoi = $_POST["trangThai"] ?? "";

        $cacTrangThaiHopLe = [
            "da_xac_nhan",
            "dang_giao",
            "da_giao"
        ];

        if (
            $maDH <= 0 ||
            !in_array($trangThaiMoi, $cacTrangThaiHopLe, true)
        ) {
            $_SESSION["thongBaoDonHangAdmin"] =
                "Thông tin cập nhật không hợp lệ.";

            header("Location: /TiMiShop/index.php?url=QuanLyDonHang/index");
            exit;
        }

        $ketQua = $this->donHangModel->capNhatTrangThai(
            $maDH,
            $trangThaiMoi
        );

        $thongBao = $ketQua["message"];

        // Chỉ gửi email khi cập nhật thành công sang trạng thái đã giao
        if (
            !empty($ketQua["success"]) &&
            $trangThaiMoi === "da_giao"
        ) {
            $guiMail = $this->guiEmailXacNhanNhanHang($maDH);

            if ($guiMail) {
                $thongBao .= " Đã gửi email xác nhận nhận hàng cho khách.";
            } else {
                $thongBao .= " Tuy nhiên, hệ thống chưa gửi được email cho khách.";
            }
        }

        $_SESSION["thongBaoDonHangAdmin"] = $thongBao;

        header(
            "Location: /TiMiShop/index.php?url=QuanLyDonHang/chiTiet/"
            . $maDH
        );
        exit;
    }


    // Gửi email xác nhận đã nhận hàng
    private function guiEmailXacNhanNhanHang($maDH)
    {
        try {
            $thongTin = $this->donHangModel
                ->getThongTinEmailTheoDonHang($maDH);

            if (!$thongTin || empty($thongTin["email"])) {
                error_log("Không tìm thấy email đơn hàng: " . $maDH);
                return false;
            }

            $token = $this->donHangModel
                ->taoTokenXacNhanNhanHang($maDH);

            if (!$token) {
                error_log("Không tạo được token nhận hàng: " . $maDH);
                return false;
            }

            $link = "http://localhost/TiMiShop/index.php"
                . "?url=DonHang/xacNhanDaNhanHangQuaEmail"
                . "&token=" . urlencode($token);

            return Mailer::guiEmailXacNhanDaNhanHang(
                $thongTin["email"],
                $thongTin["hoTen"],
                $maDH,
                $link
            );

        } catch (Throwable $e) {
            error_log(
                "Lỗi gửi email xác nhận nhận hàng #" .
                $maDH . ": " . $e->getMessage()
            );

            return false;
        }
    }

}
?>
