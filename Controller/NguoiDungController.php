<?php

require_once __DIR__ . "/../APP/Controller.php";

class NguoiDungController extends Controller
{
    private $nguoiDungModel;

    public function __construct()
    {
        $this->nguoiDungModel = $this->model("NguoiDungModel");
    }

    // =========================
    // ĐĂNG NHẬP
    // =========================

    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Nếu đã đăng nhập thì chuyển về trang theo vai trò
        if (isset($_SESSION["vaiTro"])) {
            $this->chuyenTrangTheoVaiTro();
        }

        $this->view("nguoidung/login");
    }

    public function xuLyLogin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=NguoiDung/login");
            exit;
        }

        $email = trim($_POST["email"] ?? "");
        $matKhau = $_POST["matKhau"] ?? "";

        if ($email === "" || $matKhau === "") {
            $this->thongBao("Vui lòng nhập đầy đủ email và mật khẩu.");
        }

        $nguoiDung = $this->nguoiDungModel->dangNhap(
            $email,
            $matKhau
        );

        if (!$nguoiDung) {
            $this->thongBao("Email hoặc mật khẩu không đúng.");
        }

        // Database sử dụng hoat_dong và bi_khoa
        if (($nguoiDung["trangThai"] ?? "") !== "hoat_dong") {
            $this->thongBao("Tài khoản đã bị khóa hoặc không hoạt động.");
        }

        // Chỉ chấp nhận các vai trò hợp lệ
        $cacVaiTroHopLe = ["admin", "nhanvien", "user"];

        if (!in_array($nguoiDung["vaiTro"], $cacVaiTroHopLe, true)) {
            $this->thongBao("Vai trò tài khoản không hợp lệ.");
        }

        // Tạo session mới sau khi đăng nhập thành công
        session_regenerate_id(true);

        $_SESSION["maND"] = $nguoiDung["maND"];
        $_SESSION["hoTen"] = $nguoiDung["hoTen"];
        $_SESSION["vaiTro"] = $nguoiDung["vaiTro"];

        $this->chuyenTrangTheoVaiTro();
    }

    // Chuyển trang dựa trên vai trò tài khoản
    private function chuyenTrangTheoVaiTro()
    {
        $vaiTro = $_SESSION["vaiTro"] ?? "";

        if ($vaiTro === "admin") {
            $url = "DanhMuc/index";
        } elseif ($vaiTro === "nhanvien") {
            $url = "TonKho/index";
        } elseif ($vaiTro === "user") {
            $url = "KhachHang/index";
        } else {
            header("Location: /TiMiShop/index.php?url=NguoiDung/login");
            exit;
        }

        header("Location: /TiMiShop/index.php?url=" . $url);
        exit;
    }

    // =========================
    // ĐĂNG KÝ
    // =========================

    public function dangKy()
    {
        $this->view("nguoidung/dangky");
    }

    public function xuLyDangKy()
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=NguoiDung/dangKy");
            exit;
        }

        $hoTen = trim($_POST["hoTen"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $matKhau = $_POST["matKhau"] ?? "";
        $sdt = trim($_POST["sdt"] ?? "");
        $diaChi = trim($_POST["diaChi"] ?? "");

        if (
            $hoTen === "" ||
            $email === "" ||
            $matKhau === "" ||
            $sdt === "" ||
            $diaChi === ""
        ) {
            $this->thongBao("Vui lòng nhập đầy đủ thông tin đăng ký.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->thongBao("Email không đúng định dạng.");
        }

        if (strlen($matKhau) < 6) {
            $this->thongBao("Mật khẩu phải có ít nhất 6 ký tự.");
        }

        if ($this->nguoiDungModel->kiemTraEmail($email)) {
            $this->thongBao("Email này đã được sử dụng.");
        }

        $data = [
            "hoTen" => $hoTen,
            "email" => $email,
            "matKhau" => $matKhau,
            "sdt" => $sdt,
            "diaChi" => $diaChi
        ];

        $this->nguoiDungModel->dangKy($data);

        header("Location: /TiMiShop/index.php?url=NguoiDung/login");
        exit;
    }

    // =========================
    // ĐĂNG XUẤT
    // =========================

    public function dangXuat()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $thamSoCookie = session_get_cookie_params();

            setcookie(
                session_name(),
                "",
                time() - 42000,
                $thamSoCookie["path"],
                $thamSoCookie["domain"],
                $thamSoCookie["secure"],
                $thamSoCookie["httponly"]
            );
        }

        session_destroy();

        header("Location: /TiMiShop/index.php?url=NguoiDung/login");
        exit;
    }

    // =========================
    // QUÊN MẬT KHẨU
    // =========================

    public function quenMatKhau()
    {
        $this->view("nguoidung/quenmatkhau");
    }

        
    // =========================
    // TÀI KHOẢN CÁ NHÂN
    // Khách hàng sử dụng
    // =========================

    public function taiKhoan()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kiểm tra khách hàng đã đăng nhập
        $this->checkRole("user");

        // Lấy mã người dùng từ session
        $maND = $_SESSION["maND"];

        // Lấy thông tin tài khoản
        $nguoiDung = $this->nguoiDungModel->getThongTinCaNhan($maND);

        // Kiểm tra tài khoản có tồn tại không
        if (!$nguoiDung) {
            $this->thongBao("Không tìm thấy thông tin tài khoản.");
        }

        // Hiển thị trang tài khoản
        $this->view("nguoidung/indexnguoidung", [
            "nguoiDung" => $nguoiDung
        ]);
    }

    public function capNhatTaiKhoan()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->checkRole("user");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=NguoiDung/taiKhoan");
            exit;
        }

        $maND = $_SESSION["maND"];

        $data = [
            "hoTen" => trim($_POST["hoTen"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "sdt" => trim($_POST["sdt"] ?? ""),
            "diaChi" => trim($_POST["diaChi"] ?? "")
        ];

        if (
            $data["hoTen"] === "" ||
            $data["email"] === "" ||
            $data["sdt"] === "" ||
            $data["diaChi"] === ""
        ) {
            $this->thongBao("Vui lòng nhập đầy đủ thông tin.");
        }

        if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            $this->thongBao("Email không đúng định dạng.");
        }

        if ($this->nguoiDungModel->kiemTraEmailTrung($data["email"], $maND)) {
            $this->thongBao("Email này đã được sử dụng.");
        }

        $this->nguoiDungModel->capNhatThongTin($data, $maND);

        $_SESSION["hoTen"] = $data["hoTen"];

        header("Location: /TiMiShop/index.php?url=NguoiDung/taiKhoan");
        exit;
    }

    // =========================
    // QUẢN LÝ NGƯỜI DÙNG
    // Chỉ admin được sử dụng
    // =========================

    public function index()
    {
        $this->checkRole("admin");

        $danhSach = $this->nguoiDungModel->getAll();

        $this->view("nguoidung/index", [
            "danhSach" => $danhSach
        ]);
    }

    public function them()
    {
        $this->checkRole("admin");

        $this->view("nguoidung/them");
    }

    public function luu()
    {
        $this->checkRole("admin");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=NguoiDung/index");
            exit;
        }

        $data = [
            "hoTen" => trim($_POST["hoTen"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "matKhau" => $_POST["matKhau"] ?? "",
            "sdt" => trim($_POST["sdt"] ?? ""),
            "diaChi" => trim($_POST["diaChi"] ?? ""),
            "vaiTro" => $_POST["vaiTro"] ?? "",
            "trangThai" => $_POST["trangThai"] ?? ""
        ];

        if (!in_array($data["vaiTro"], ["admin", "nhanvien", "user"], true)) {
            $this->thongBao("Vai trò người dùng không hợp lệ.");
        }

        if (!in_array($data["trangThai"], ["hoat_dong", "bi_khoa"], true)) {
            $this->thongBao("Trạng thái tài khoản không hợp lệ.");
        }

        if ($data["hoTen"] === "" || $data["email"] === "" || $data["matKhau"] === "") {
            $this->thongBao("Vui lòng nhập đầy đủ thông tin bắt buộc.");
        }

        if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            $this->thongBao("Email không đúng định dạng.");
        }

        if ($this->nguoiDungModel->kiemTraEmail($data["email"])) {
            $this->thongBao("Email này đã được sử dụng.");
        }

        $this->nguoiDungModel->insert($data);

        header("Location: /TiMiShop/index.php?url=NguoiDung/index");
        exit;
    }

    public function sua($id)
    {
        $this->checkRole("admin");

        $id = (int) $id;
        $nguoiDung = $this->nguoiDungModel->getById($id);

        if (!$nguoiDung) {
            $this->thongBao("Không tìm thấy người dùng.");
        }

        $this->view("nguoidung/sua", [
            "nguoiDung" => $nguoiDung
        ]);
    }

    public function capNhat($id)
    {
        $this->checkRole("admin");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=NguoiDung/index");
            exit;
        }

        $id = (int) $id;

        $nguoiDungCu = $this->nguoiDungModel->getById($id);

        if (!$nguoiDungCu) {
            $this->thongBao("Không tìm thấy người dùng.");
        }

        $data = [
            "hoTen" => trim($_POST["hoTen"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "matKhau" => $_POST["matKhau"] ?? "",
            "sdt" => trim($_POST["sdt"] ?? ""),
            "diaChi" => trim($_POST["diaChi"] ?? ""),
            "vaiTro" => $_POST["vaiTro"] ?? "",
            "trangThai" => $_POST["trangThai"] ?? ""
        ];

        if (!in_array($data["vaiTro"], ["admin", "nhanvien", "user"], true)) {
            $this->thongBao("Vai trò người dùng không hợp lệ.");
        }

        if (!in_array($data["trangThai"], ["hoat_dong", "bi_khoa"], true)) {
            $this->thongBao("Trạng thái tài khoản không hợp lệ.");
        }

        if ($data["hoTen"] === "" || $data["email"] === "") {
            $this->thongBao("Vui lòng nhập họ tên và email.");
        }

        if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            $this->thongBao("Email không đúng định dạng.");
        }

        // Không cho trùng email với người dùng khác
        if (
            strtolower($data["email"]) !== strtolower($nguoiDungCu["email"]) &&
            $this->nguoiDungModel->kiemTraEmail($data["email"])
        ) {
            $this->thongBao("Email này đã được sử dụng.");
        }

        // Nếu không nhập mật khẩu mới thì giữ mật khẩu cũ
        if ($data["matKhau"] === "") {
            unset($data["matKhau"]);
        } elseif (strlen($data["matKhau"]) < 6) {
            $this->thongBao("Mật khẩu mới phải có ít nhất 6 ký tự.");
        }

        $this->nguoiDungModel->update($id, $data);

        header("Location: /TiMiShop/index.php?url=NguoiDung/index");
        exit;
    }

    public function xoa($id)
    {
        $this->checkRole("admin");

        $id = (int) $id;

        if ($id <= 0) {
            $this->thongBao("Mã người dùng không hợp lệ.");
        }

        // Không cho admin tự xóa tài khoản đang đăng nhập
        if ($id === (int) ($_SESSION["maND"] ?? 0)) {
            $this->thongBao("Bạn không thể xóa tài khoản đang đăng nhập.");
        }

        $this->nguoiDungModel->delete($id);

        header("Location: /TiMiShop/index.php?url=NguoiDung/index");
        exit;
    }
    
// =========================
// ĐỔI MẬT KHẨU KHÁCH HÀNG
// =========================

public function doiMatKhau()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Chỉ khách hàng đã đăng nhập mới được đổi mật khẩu
    $this->checkRole("user");

    // Chỉ xử lý khi gửi form POST
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: /TiMiShop/index.php?url=NguoiDung/taiKhoan");
        exit;
    }

    $matKhauMoi = $_POST["matKhauMoi"] ?? "";
    $xacNhanMatKhau = $_POST["xacNhanMatKhau"] ?? "";

    $thongBao = "";
    $loai = "danger";

    if ($matKhauMoi === "" || $xacNhanMatKhau === "") {
        $thongBao = "Vui lòng nhập đầy đủ thông tin!";
    } elseif (strlen($matKhauMoi) < 8) {
        $thongBao = "Mật khẩu mới phải có ít nhất 8 ký tự!";
    } elseif ($matKhauMoi !== $xacNhanMatKhau) {
        $thongBao = "Mật khẩu xác nhận không khớp!";
    } else {
        $ketQua = $this->nguoiDungModel->capNhatMatKhau(
            $_SESSION["maND"],
            $matKhauMoi
        );

        if ($ketQua) {
            $thongBao = "Đổi mật khẩu thành công!";
            $loai = "success";
        } else {
            $thongBao = "Đổi mật khẩu thất bại. Vui lòng thử lại!";
        }
    }

    $_SESSION["thongBaoMatKhau"] = [
        "loai" => $loai,
        "noiDung" => $thongBao
    ];

    header("Location: /TiMiShop/index.php?url=NguoiDung/taiKhoan");
    exit;
}

public function xuLyQuenMatKhau()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: /TiMiShop/index.php?url=NguoiDung/quenMatKhau");
        exit;
    }

    $email = trim($_POST["email"] ?? "");

    if (empty($email)) {
        $_SESSION["thongBaoQuenMatKhau"] = "Vui lòng nhập email!";
        header("Location: /TiMiShop/index.php?url=NguoiDung/quenMatKhau");
        exit;
    }

    $nguoiDung = $this->nguoiDungModel->kiemTraEmail($email);

    if (!$nguoiDung) {
        $_SESSION["thongBaoQuenMatKhau"] = "Email không tồn tại trong hệ thống!";
        header("Location: /TiMiShop/index.php?url=NguoiDung/quenMatKhau");
        exit;
    }

    $_SESSION["emailQuenMatKhau"] = $email;

    header("Location: /TiMiShop/index.php?url=NguoiDung/datLaiMatKhau");
    exit;
}

public function datLaiMatKhau()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION["emailQuenMatKhau"])) {
        header("Location: /TiMiShop/index.php?url=NguoiDung/quenMatKhau");
        exit;
    }

    $this->view("nguoidung/datlaimatkhau");
}

// =========================
// XỬ LÝ ĐẶT LẠI MẬT KHẨU
// =========================

public function xuLyDatLaiMatKhau()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: /TiMiShop/index.php?url=NguoiDung/quenMatKhau");
        exit;
    }

    // Kiểm tra email đã được lưu trong session
    $email = $_SESSION["emailQuenMatKhau"] ?? "";

    if (empty($email)) {
        header("Location: /TiMiShop/index.php?url=NguoiDung/quenMatKhau");
        exit;
    }

    $matKhauMoi = $_POST["matKhauMoi"] ?? "";
    $xacNhanMatKhau = $_POST["xacNhanMatKhau"] ?? "";

    if (empty($matKhauMoi) || empty($xacNhanMatKhau)) {
        $_SESSION["thongBaoDatLaiMatKhau"] = "Vui lòng nhập đầy đủ thông tin!";
        header("Location: /TiMiShop/index.php?url=NguoiDung/datLaiMatKhau");
        exit;
    }

    if (strlen($matKhauMoi) < 8) {
        $_SESSION["thongBaoDatLaiMatKhau"] = "Mật khẩu phải có ít nhất 8 ký tự!";
        header("Location: /TiMiShop/index.php?url=NguoiDung/datLaiMatKhau");
        exit;
    }

    if ($matKhauMoi !== $xacNhanMatKhau) {
        $_SESSION["thongBaoDatLaiMatKhau"] = "Mật khẩu xác nhận không khớp!";
        header("Location: /TiMiShop/index.php?url=NguoiDung/datLaiMatKhau");
        exit;
    }

    // Cập nhật mật khẩu
    $ketQua = $this->nguoiDungModel->datLaiMatKhau(
        $email,
        $matKhauMoi
    );

    if ($ketQua) {
        unset($_SESSION["emailQuenMatKhau"]);

        $_SESSION["thongBaoDangNhap"] = "Đặt lại mật khẩu thành công! Vui lòng đăng nhập.";

        header("Location: /TiMiShop/index.php?url=NguoiDung/login");
        exit;
    }

    $_SESSION["thongBaoDatLaiMatKhau"] = "Đặt lại mật khẩu thất bại!";
    header("Location: /TiMiShop/index.php?url=NguoiDung/login");    exit;
}
// Thống kê lượt mua và tổng chi tiêu của khách hàng
    public function thongKeKhachHang()
    {
        $this->checkRole("admin");

        // Lấy từ khóa tìm kiếm
        $tuKhoa = trim($_GET["tuKhoa"] ?? "");

        // Lấy danh sách khách hàng kèm thống kê
        $danhSach = $this->nguoiDungModel->getDanhSachKhachHangThongKe($tuKhoa);

        // Gửi dữ liệu sang View
        $this->view("nguoidung/thongKeKhachHang", [
            "danhSach" => $danhSach,
            "tuKhoa" => $tuKhoa
        ]);
    }
}
