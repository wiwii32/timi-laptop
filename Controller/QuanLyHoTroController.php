<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../APP/Controller.php";

class QuanLyHoTroController extends Controller
{
    private $hoTroModel;

    public function __construct()
    {
        $this->hoTroModel = $this->model("HoTroModel");
    }
    
    // Hiển thị giao diện quản lý hỗ trợ trực tuyến
    public function index()
    {
        $this->kiemTraQuyen();

        $this->view("QuanLyHoTro/index");
    }
    // Kiểm tra quyền admin và nhân viên
    private function kiemTraQuyen()
    {
        if (
            !isset($_SESSION["maND"]) ||
            !in_array($_SESSION["vaiTro"] ?? "", ["admin", "nhanvien"], true)
        ) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Bạn không có quyền truy cập chức năng này!"
            ], 403);
        }

        return (int) $_SESSION["maND"];
    }

    // Trả dữ liệu JSON
    private function traJSON($data, $status = 200)
    {
        http_response_code($status);
        header("Content-Type: application/json; charset=UTF-8");

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE
        );

        exit;
    }

    // Kiểm tra cuộc trò chuyện tồn tại
    private function kiemTraChat($maChat)
    {
        $chat = $this->hoTroModel->getChatTheoMa($maChat);

        if (!$chat) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Không tìm thấy cuộc trò chuyện!"
            ], 404);
        }

        return $chat;
    }

    // 1. Hiển thị danh sách cuộc trò chuyện
    public function danhSach()
    {
        $this->kiemTraQuyen();

        $danhSachChat = $this->hoTroModel->getDanhSachChat();

        $this->traJSON([
            "thanhCong" => true,
            "danhSachChat" => $danhSachChat
        ]);
    }

    // 2. Xem chi tiết cuộc trò chuyện
    public function chiTiet()
    {
        $maND = $this->kiemTraQuyen();

        $maChat = (int) ($_GET["maChat"] ?? 0);

        if ($maChat <= 0) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Mã cuộc trò chuyện không hợp lệ!"
            ], 400);
        }

        $chat = $this->kiemTraChat($maChat);

        // Đánh dấu tin nhắn khách hàng đã đọc
        $this->hoTroModel->danhDauDaDoc($maChat, $maND);

        $danhSachTinNhan = $this->hoTroModel->getTinNhan($maChat);

        $this->traJSON([
            "thanhCong" => true,
            "chat" => $chat,
            "danhSachTinNhan" => $danhSachTinNhan
        ]);
    }

    // 3. Lấy tin nhắn mới để cập nhật bằng AJAX
    public function layTinNhan()
    {
        $maND = $this->kiemTraQuyen();

        $maChat = (int) ($_GET["maChat"] ?? 0);

        if ($maChat <= 0) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Mã cuộc trò chuyện không hợp lệ!"
            ], 400);
        }

        $chat = $this->kiemTraChat($maChat);

        $this->hoTroModel->danhDauDaDoc($maChat, $maND);

        $danhSachTinNhan = $this->hoTroModel->getTinNhan($maChat);

        $this->traJSON([
            "thanhCong" => true,
            "danhSachTinNhan" => $danhSachTinNhan,
            "trangThai" => $chat["trangThai"]
        ]);
    }

    // 4. Nhân viên hoặc admin gửi tin nhắn trả lời
    public function guiTinNhan()
    {
        $maND = $this->kiemTraQuyen();

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Phương thức yêu cầu không hợp lệ!"
            ], 405);
        }

        $maChat = (int) ($_POST["maChat"] ?? 0);
        $noiDung = trim($_POST["noiDung"] ?? "");

        if ($maChat <= 0 || $noiDung === "") {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Vui lòng nhập nội dung tin nhắn!"
            ], 400);
        }

        if (mb_strlen($noiDung, "UTF-8") > 2000) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Tin nhắn không được vượt quá 2000 ký tự!"
            ], 400);
        }

        $chat = $this->kiemTraChat($maChat);

        if ($chat["trangThai"] !== "dang_mo") {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Cuộc trò chuyện đã đóng!"
            ], 400);
        }

        $ketQua = $this->hoTroModel->guiTinNhan(
            $maChat,
            $maND,
            $noiDung
        );

        if (!$ketQua) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Gửi tin nhắn thất bại!"
            ], 500);
        }

        $this->traJSON([
            "thanhCong" => true,
            "thongBao" => "Đã gửi tin nhắn thành công!"
        ]);
    }

    // 5. Đóng hoặc mở lại cuộc trò chuyện
    public function capNhatTrangThai()
    {
        $this->kiemTraQuyen();

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Phương thức yêu cầu không hợp lệ!"
            ], 405);
        }

        $maChat = (int) ($_POST["maChat"] ?? 0);
        $trangThai = $_POST["trangThai"] ?? "";

        if ($maChat <= 0) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Mã cuộc trò chuyện không hợp lệ!"
            ], 400);
        }

        $this->kiemTraChat($maChat);

        if (!in_array($trangThai, ["dang_mo", "da_dong"], true)) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Trạng thái không hợp lệ!"
            ], 400);
        }

        $ketQua = $this->hoTroModel->capNhatTrangThai(
            $maChat,
            $trangThai
        );

        $this->traJSON([
            "thanhCong" => $ketQua,
            "thongBao" => $ketQua
                ? "Cập nhật trạng thái thành công!"
                : "Cập nhật trạng thái thất bại!"
        ]);
    }
}
