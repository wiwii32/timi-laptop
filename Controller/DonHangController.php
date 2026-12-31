
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../APP/Controller.php";
require_once __DIR__ . "/../APP/Mailer.php";

class DonHangController extends Controller
{
    private $donHangModel;

    public function __construct()
    {
        $this->donHangModel = $this->model("DonHangModel");
    }

    private function kiemTraDangNhap()
    {
        if (!isset($_SESSION["maND"])) {
            header("Location: /TiMiShop/index.php?url=NguoiDung/login");
            exit;
        }
    }

    // Danh sách đơn hàng của khách hàng
    public function index()
    {
        $this->kiemTraDangNhap();

        $maND = $_SESSION["maND"];

        $danhSach = $this->donHangModel->getDonHangTheoNguoiDung($maND);

        $this->view("donhang/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Chi tiết đơn hàng
    public function chiTiet($maDH)
    {
        $this->kiemTraDangNhap();

        $maND = $_SESSION["maND"];
        $maDH = (int) $maDH;

        $danhSach = $this->donHangModel->getChiTietDonHang($maDH, $maND);

        if (empty($danhSach)) {
            $this->thongBao("Không tìm thấy đơn hàng.");
            exit;
        }

        $donHang = $danhSach[0];

        $this->view("donhang/chitiet", [
            "donHang" => $donHang,
            "danhSach" => $danhSach
        ]);
    }
    
    // Khách hàng hủy đơn hàng
    public function huy()
    {
        $this->kiemTraDangNhap();

        // Chỉ cho phép gửi yêu cầu hủy bằng POST
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=DonHang/index");
            exit;
        }

        $maND = (int) $_SESSION["maND"];
        $maDH = (int) ($_POST["maDH"] ?? 0);
        $lyDo = trim($_POST["lyDoHuy"] ?? "");

        if ($maDH <= 0 || $lyDo === "") {
            $_SESSION["thongBaoDonHang"] = [
                "loai" => "danger",
                "noiDung" => "Thông tin hủy đơn hàng không hợp lệ."
            ];

            header("Location: /TiMiShop/index.php?url=DonHang/index");
            exit;
        }

        // Gọi Model xử lý hủy đơn và hoàn kho
        $ketQua = $this->donHangModel->huyDonHang(
            $maDH,
            $maND,
            $lyDo
        );

        // Lưu thông báo
        $_SESSION["thongBaoDonHang"] = [
            "loai" => !empty($ketQua["success"]) ? "success" : "danger",
            "noiDung" => $ketQua["message"] ?? "Không thể hủy đơn hàng."
        ];

        // Quay lại danh sách đơn hàng
        header("Location: /TiMiShop/index.php?url=DonHang/index");
        exit;
    }

    // Khách xác nhận đã nhận hàng
    public function xacNhanDaNhanHang($maDH)
    {
        $this->kiemTraDangNhap();

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=DonHang/index");
            exit;
        }

        $maND = (int) $_SESSION["maND"];
        $maDH = (int) $maDH;

        if ($maDH <= 0) {
            header("Location: /TiMiShop/index.php?url=DonHang/index");
            exit;
        }

        // Cập nhật trạng thái đơn hàng
        $ketQua = $this->donHangModel->xacNhanDaNhanHang($maDH, $maND);

        if (!empty($ketQua["success"])) {

            // Lấy email và tên khách hàng
            $thongTin = $this->donHangModel->getThongTinEmailXacNhan($maDH, $maND);

            if ($thongTin && !empty($thongTin["email"])) {

                // Gửi email xác nhận đã nhận hàng
                $guiMail = Mailer::guiEmailXacNhan(
                    $thongTin["email"],
                    $thongTin["hoTen"],
                    $maDH
                );

                if ($guiMail === false) {
                    $ketQua["message"] .= " Tuy nhiên, hệ thống chưa gửi được email xác nhận.";
                } else {
                    $ketQua["message"] .= " Email xác nhận đã được gửi đến bạn.";
                }

            } else {
                $ketQua["message"] .= " Không tìm thấy email của khách hàng.";
            }
        }

        $_SESSION["thongBaoDonHang"] = [
            "loai" => !empty($ketQua["success"]) ? "success" : "danger",
            "noiDung" => $ketQua["message"]
        ];

        header("Location: /TiMiShop/index.php?url=DonHang/chiTiet/" . $maDH);
        exit;
    }

    // Khách xác nhận đơn hàng thông qua email
    public function xacNhanDonHangQuaEmail()
    {
        // Lấy token từ đường dẫn email
        $token = trim($_GET["token"] ?? "");

        // Kiểm tra định dạng token
        if (empty($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
            $this->view("donhang/xacnhan_email", [
                "thanhCong" => false,
                "thongBao" => "Liên kết xác nhận không hợp lệ."
            ]);
            return;
        }

        // Kiểm tra token và cập nhật trạng thái đơn hàng
        $ketQua = $this->donHangModel->xacNhanDonHangQuaEmail($token);

        // Hiển thị kết quả
        $this->view("donhang/xacnhan_email", [
            "thanhCong" => !empty($ketQua["success"]),
            "thongBao" => $ketQua["message"] ?? "Có lỗi xảy ra khi xác nhận đơn hàng."
        ]);
    }

        // Khách xác nhận đã nhận hàng thông qua email
    public function xacNhanDaNhanHangQuaEmail()
    {
        $token = trim($_GET["token"] ?? "");

        // Kiểm tra định dạng token
        if (
            empty($token) ||
            !preg_match('/^[a-f0-9]{64}$/', $token)
        ) {
            $this->view("donhang/xacnhan_email", [
                "thanhCong" => false,
                "thongBao" => "Liên kết xác nhận không hợp lệ."
            ]);
            return;
        }

        // Xác nhận đơn hàng bằng token
        $ketQua = $this->donHangModel
            ->xacNhanDaNhanHangQuaEmail($token);

        $this->view("donhang/xacnhan_email", [
            "thanhCong" => !empty($ketQua["success"]),
            "thongBao" => $ketQua["message"]
                ?? "Có lỗi xảy ra khi xác nhận nhận hàng."
        ]);
    }

    
}
?>
