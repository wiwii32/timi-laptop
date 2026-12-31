
<?php

require_once __DIR__ . "/../APP/Controller.php";

class NhaCungCapDanhMucController extends Controller
{
    private $phanLoaiModel;

    public function __construct()
    {
        $this->phanLoaiModel = $this->model("NhaCungCapDanhMucModel");
    }

    // Hiển thị danh sách danh mục nhà cung cấp
    public function index()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $danhSachPhanLoai = $this->phanLoaiModel->getDanhSachPhanLoai();
        $danhSachNhaCungCap = $this->phanLoaiModel->getNhaCungCap();

        $this->view("nhacungcapdanhmuc/index", [
            "danhSachPhanLoai" => $danhSachPhanLoai,
            "danhSachNhaCungCap" => $danhSachNhaCungCap
        ]);
    }

    // Hiển thị form phân loại cho nhà cung cấp
    public function phanLoai($maNCC)
    {
        $this->checkRole(["admin", "nhanvien"]);

        $maNCC = (int) $maNCC;

        $danhSachNhaCungCap = $this->phanLoaiModel->getNhaCungCap();
        $nhaCungCap = null;

        foreach ($danhSachNhaCungCap as $ncc) {
            if ((int) $ncc["maNCC"] === $maNCC) {
                $nhaCungCap = $ncc;
                break;
            }
        }

        if (!$nhaCungCap) {
            echo "<script>alert('Nhà cung cấp không tồn tại'); window.location.href='/TiMiShop/index.php?url=NhaCungCapDanhMuc/index';</script>";
            exit;
        }

        $danhSachDanhMuc = $this->phanLoaiModel->getDanhMuc();
        $danhSachDaChon = $this->phanLoaiModel->getDanhMucTheoNCC($maNCC);

        $this->view("nhacungcapdanhmuc/phanLoai", [
            "nhaCungCap" => $nhaCungCap,
            "danhSachDanhMuc" => $danhSachDanhMuc,
            "danhSachDaChon" => $danhSachDaChon
        ]);
    }

    // Lưu danh mục được gán cho nhà cung cấp
    public function luu()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $maNCC = (int) ($_POST["maNCC"] ?? 0);
        $danhSachMaDM = $_POST["maDM"] ?? [];

        if ($maNCC <= 0) {
            echo "<script>alert('Vui lòng chọn nhà cung cấp'); history.back();</script>";
            exit;
        }

        if (!is_array($danhSachMaDM)) {
            $danhSachMaDM = [];
        }

        // Kiểm tra nhà cung cấp có tồn tại
        $nhaCungCapHopLe = false;

        foreach ($this->phanLoaiModel->getNhaCungCap() as $ncc) {
            if ((int) $ncc["maNCC"] === $maNCC) {
                $nhaCungCapHopLe = true;
                break;
            }
        }

        if (!$nhaCungCapHopLe) {
            echo "<script>alert('Nhà cung cấp không hợp lệ'); history.back();</script>";
            exit;
        }

        // Chuẩn hóa và kiểm tra danh sách mã danh mục
        $danhSachMaDM = array_unique(array_map("intval", $danhSachMaDM));
        $danhSachMaDM = array_filter($danhSachMaDM, function ($maDM) {
            return $maDM > 0;
        });

        $danhSachDanhMuc = $this->phanLoaiModel->getDanhMuc();
        $maDMHopLe = array_column($danhSachDanhMuc, "maDM");

        foreach ($danhSachMaDM as $maDM) {
            if (!in_array($maDM, $maDMHopLe)) {
                echo "<script>alert('Danh mục được chọn không hợp lệ'); history.back();</script>";
                exit;
            }
        }

        $ketQua = $this->phanLoaiModel->capNhatDanhMuc(
            $maNCC,
            $danhSachMaDM
        );

        if (!$ketQua) {
            echo "<script>alert('Cập nhật danh mục thất bại'); history.back();</script>";
            exit;
        }

        header("Location: /TiMiShop/index.php?url=NhaCungCapDanhMuc/index");
        exit;
    }
}
