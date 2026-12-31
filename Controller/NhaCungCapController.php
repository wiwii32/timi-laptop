<?php

require_once __DIR__ . "/../APP/Controller.php";

class NhaCungCapController extends Controller
{
    private $nhaCungCapModel;

    public function __construct()
    {
        $this->nhaCungCapModel = $this->model("NhaCungCapModel");
    }

    // Danh sách nhà cung cấp
    public function index()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $danhSach = $this->nhaCungCapModel->getAllNhaCungCap();

        $this->view("nhacungcap/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Hiển thị form thêm
    public function them()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $this->view("nhacungcap/them");
    }

    // Lưu nhà cung cấp mới
    public function luu()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $tenNCC = trim($_POST["tenNCC"] ?? "");

        if ($tenNCC === "") {
            echo "<script>
                    alert('Vui lòng nhập tên nhà cung cấp');
                    history.back();
                  </script>";
            exit;
        }

        $data = [
            "tenNCC" => $tenNCC,
            "nguoiDaiDien" => trim($_POST["nguoiDaiDien"] ?? ""),
            "soDienThoai" => trim($_POST["soDienThoai"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "diaChi" => trim($_POST["diaChi"] ?? ""),
            "maSoThue" => trim($_POST["maSoThue"] ?? ""),
            "trangThai" => $_POST["trangThai"] ?? "hoat_dong",
            "ghiChu" => trim($_POST["ghiChu"] ?? "")
        ];

        $this->nhaCungCapModel->themNhaCungCap($data);

        header("Location: /TiMiShop/index.php?url=NhaCungCap/index");
        exit;
    }

    // Hiển thị form sửa
    public function sua($maNCC = null)
    {
        $this->checkRole(["admin", "nhanvien"]);

        $maNCC = $maNCC ?? ($_GET["id"] ?? 0);

        $nhaCungCap = $this->nhaCungCapModel->getNhaCungCapById($maNCC);

        if (!$nhaCungCap) {
            echo "<script>
                    alert('Không tìm thấy nhà cung cấp');
                    window.location.href = '/TiMiShop/index.php?url=NhaCungCap/index';
                  </script>";
            exit;
        }

        $this->view("nhacungcap/sua", [
            "nhaCungCap" => $nhaCungCap
        ]);
    }

    // Cập nhật nhà cung cấp
    public function capNhat()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $maNCC = $_POST["maNCC"] ?? 0;
        $tenNCC = trim($_POST["tenNCC"] ?? "");

        if ($tenNCC === "") {
            echo "<script>
                    alert('Vui lòng nhập tên nhà cung cấp');
                    history.back();
                  </script>";
            exit;
        }

        $data = [
            "tenNCC" => $tenNCC,
            "nguoiDaiDien" => trim($_POST["nguoiDaiDien"] ?? ""),
            "soDienThoai" => trim($_POST["soDienThoai"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "diaChi" => trim($_POST["diaChi"] ?? ""),
            "maSoThue" => trim($_POST["maSoThue"] ?? ""),
            "ghiChu" => trim($_POST["ghiChu"] ?? "")
        ];

        $this->nhaCungCapModel->capNhatNhaCungCap($maNCC, $data);

        header("Location: /TiMiShop/index.php?url=NhaCungCap/index");
        exit;
    }

    // Ngừng hợp tác hoặc kích hoạt lại
    public function doiTrangThai()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $maNCC = $_POST["maNCC"] ?? 0;
        $trangThaiHienTai = $_POST["trangThai"] ?? "";

        if (!is_numeric($maNCC) || (int)$maNCC <= 0) {
            header("Location: /TiMiShop/index.php?url=NhaCungCap/index");
            exit;
        }

        $trangThaiMoi = ($trangThaiHienTai === "hoat_dong")
            ? "ngung_hop_tac"
            : "hoat_dong";

        $this->nhaCungCapModel->doiTrangThai($maNCC, $trangThaiMoi);

        header("Location: /TiMiShop/index.php?url=NhaCungCap/index");
        exit;
    }
}
