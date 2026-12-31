<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../APP/Controller.php";

class TonKhoController extends Controller
{
    private $tonKhoModel;

    public function __construct()
    {
        $this->tonKhoModel = $this->model("TonKhoModel");
    }

    // Danh sách tồn kho
    public function index()
    {
        $danhSach = $this->tonKhoModel->getAllTonKho();

        $this->view("tonkho/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Nhập kho
    public function nhap()
    {
        $danhSachSanPham = $this->tonKhoModel->getSanPham();
        $danhSachNhaCungCap = $this->tonKhoModel->getNhaCungCap();

        $this->view("tonkho/nhap", [
            "danhSachSanPham" => $danhSachSanPham,
            "danhSachNhaCungCap" => $danhSachNhaCungCap
        ]);
    }

    // Lưu phiếu nhập
    public function luuNhap()
    {
        $maSP = (int) ($_POST["maSP"] ?? 0);
        $maNCC = (int) ($_POST["maNCC"] ?? 0);
        $soLuongNhap = (int) ($_POST["soLuongNhap"] ?? 0);
        $donGiaNhap = (float) ($_POST["donGiaNhap"] ?? 0);

        if ($maSP <= 0 || $maNCC <= 0) {
            echo "<script>alert('Vui lòng chọn sản phẩm và nhà cung cấp'); history.back();</script>";
            exit;
        }

        if ($soLuongNhap <= 0) {
            echo "<script>alert('Số lượng nhập phải lớn hơn 0'); history.back();</script>";
            exit;
        }

        if ($donGiaNhap < 0) {
            echo "<script>alert('Đơn giá nhập không hợp lệ'); history.back();</script>";
            exit;
        }

        if (empty($_SESSION["maND"])) {
            echo "<script>alert('Vui lòng đăng nhập lại'); history.back();</script>";
            exit;
        }

        // Kiểm tra nhà cung cấp có hợp đồng hiệu lực
        if (!$this->tonKhoModel->kiemTraHopDongHieuLuc($maNCC)) {
            echo "<script>alert('Nhà cung cấp không có hợp đồng hiệu lực hoặc đã ngừng hợp tác'); history.back();</script>";
            exit;
        }

        // Kiểm tra nhà cung cấp có được phép cung cấp sản phẩm này không
        if (!$this->tonKhoModel->kiemTraDanhMucNhaCungCap($maNCC, $maSP)) {
            echo "<script>alert('Nhà cung cấp không được phép cung cấp danh mục của sản phẩm này. Vui lòng kiểm tra lại danh mục nhà cung cấp!'); history.back();</script>";
            exit;
        }

        $data = [
            "maSP" => $maSP,
            "soLuongNhap" => $soLuongNhap,
            "donGiaNhap" => $donGiaNhap,
            "maNCC" => $maNCC,
            "maND" => $_SESSION["maND"],
            "ghiChu" => trim($_POST["ghiChu"] ?? "")
        ];

        $ketQua = $this->tonKhoModel->nhapKho($data);

        if (!$ketQua) {
            echo "<script>alert('Nhập kho thất bại. Vui lòng kiểm tra lại dữ liệu'); history.back();</script>";
            exit;
        }

        header("Location: /TiMiShop/index.php?url=TonKho/index");
        exit;
    }

    // Xuất kho
    public function xuat()
    {
        $danhSachSanPham = $this->tonKhoModel->getSanPham();

        $this->view("tonkho/xuat", [
            "danhSachSanPham" => $danhSachSanPham
        ]);
    }

    // Lưu phiếu xuất
    public function luuXuat()
    {
        $maSP = (int) ($_POST["maSP"] ?? 0);
        $soLuongXuat = (int) ($_POST["soLuongXuat"] ?? 0);

        // Lấy sản phẩm
        $sanPham = $this->tonKhoModel->getById($maSP);

        if (!$sanPham) {
            echo "<script>alert('Sản phẩm không tồn tại'); history.back();</script>";
            exit;
        }

        if ($soLuongXuat <= 0) {
            echo "<script>alert('Số lượng xuất phải lớn hơn 0'); history.back();</script>";
            exit;
        }

        if ($soLuongXuat > $sanPham["soLuong"]) {
            echo "<script>alert('Số lượng xuất vượt quá số lượng tồn kho'); history.back();</script>";
            exit;
        }

        if (empty($_SESSION["maND"])) {
            echo "<script>alert('Vui lòng đăng nhập lại'); history.back();</script>";
            exit;
        }

        $data = [
            "maSP" => $maSP,
            "soLuongXuat" => $soLuongXuat,
            "lyDoXuat" => trim($_POST["lyDoXuat"] ?? ""),
            "maND" => $_SESSION["maND"],
            "ghiChu" => trim($_POST["ghiChu"] ?? "")
        ];

        $ketQua = $this->tonKhoModel->xuatKho($data);

        if (!$ketQua) {
            echo "<script>alert('Xuất kho thất bại. Vui lòng kiểm tra lại số lượng tồn kho'); history.back();</script>";
            exit;
        }

        header("Location: /TiMiShop/index.php?url=TonKho/index");
        exit;
    }

    // Lịch sử nhập kho
    public function lichSuNhap()
    {
        $danhSach = $this->tonKhoModel->getLichSuNhap();

        $this->view("tonkho/lichSuNhap", [
            "danhSach" => $danhSach
        ]);
    }

    // Lịch sử xuất kho
    public function lichSuXuat()
    {
        $danhSach = $this->tonKhoModel->getLichSuXuat();

        $this->view("tonkho/lichSuXuat", [
            "danhSach" => $danhSach
        ]);
    }
}
