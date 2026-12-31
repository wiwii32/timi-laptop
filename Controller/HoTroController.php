<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../APP/Controller.php";

class HoTroController extends Controller
{
    private $hoTroModel;

    public function __construct()
    {
        $this->hoTroModel = $this->model("HoTroModel");
    }

    // Kiểm tra khách hàng đăng nhập
    private function kiemTraDangNhap()
    {
        if (
            !isset($_SESSION["maND"]) ||
            ($_SESSION["vaiTro"] ?? "") !== "user"
        ) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Vui lòng đăng nhập để sử dụng hỗ trợ trực tuyến!"
            ], 401);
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

    // Kiểm tra cuộc trò chuyện có thuộc khách hàng không
    private function kiemTraChat($maChat, $maND)
    {
        $chat = $this->hoTroModel->getChatTheoMa($maChat);

        if (!$chat || (int) $chat["maND"] !== $maND) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Cuộc trò chuyện không tồn tại!"
            ], 404);
        }

        return $chat;
    }

    // 1. Mở hoặc tạo cuộc trò chuyện
    public function moChat()
    {
        $this->kiemTraDangNhap();

        $maND = $_SESSION["maND"];

        $maSP = isset($_POST["maSP"]) && $_POST["maSP"] !== ""
            ? (int) $_POST["maSP"]
            : null;

        // Nếu khách đã có cuộc trò chuyện đang mở
        $chat = $this->hoTroModel->getChatDangMo($maND);

        if (!$chat) {
            $tieuDe = $maSP
                ? "Tư vấn sản phẩm"
                : "Hỗ trợ khách hàng";

            $maChat = $this->hoTroModel->taoChat($maND, $tieuDe, $maSP);

            $chat = $this->hoTroModel->getChatTheoMa($maChat);
        } elseif ($maSP !== null && empty($chat["maSP"])) {
            // Gắn sản phẩm nếu cuộc trò chuyện chưa có sản phẩm
            $this->hoTroModel->capNhatSanPham($chat["maChat"], $maSP);

            $chat = $this->hoTroModel->getChatTheoMa($chat["maChat"]);
        }

        $this->traJSON([
            "thanhCong" => true,
            "chat" => $chat
        ]);
    }

    // 2. Lấy danh sách tin nhắn
    public function layTinNhan()
    {
        $maND = $this->kiemTraDangNhap();

        $maChat = (int) ($_GET["maChat"] ?? 0);

        if ($maChat <= 0) {
            $this->traJSON([
                "thanhCong" => false,
                "thongBao" => "Mã cuộc trò chuyện không hợp lệ!"
            ], 400);
        }

        $chat = $this->kiemTraChat($maChat, $maND);

        // Đánh dấu tin nhắn của nhân viên/admin đã đọc
        $this->hoTroModel->danhDauDaDoc($maChat, $maND);

        $danhSachTinNhan = $this->hoTroModel->getTinNhan($maChat);

        $this->traJSON([
            "thanhCong" => true,
            "danhSachTinNhan" => $danhSachTinNhan,
            "trangThai" => $chat["trangThai"]
        ]);
    }

    // 3. Gửi tin nhắn
    public function guiTinNhan()
    {
        $maND = $this->kiemTraDangNhap();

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

        $chat = $this->kiemTraChat($maChat, $maND);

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
                "thongBao" => "Không thể gửi tin nhắn!"
            ], 500);
        }

        $this->traJSON([
            "thanhCong" => true,
            "thongBao" => "Gửi tin nhắn thành công!"
        ]);
    }
}
