<?php

require_once __DIR__ . "/../APP/Controller.php";

class SanPhamController extends Controller
{
    private $sanPhamModel;

    public function __construct()
    {
        $this->sanPhamModel = $this->model("SanPhamModel");
    }

    // Hiển thị danh sách sản phẩm
    public function index()
    {
        $danhSach = $this->sanPhamModel->getAllSanPham();

        $this->view("sanpham/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Hiển thị form thêm
    public function them()
    {
        $this->checkRole("admin");

        $danhMuc = $this->sanPhamModel->getDanhMuc();
        $thuongHieu = $this->sanPhamModel->getThuongHieu();

        $this->view("sanpham/them", [
            "danhMuc" => $danhMuc,
            "thuongHieu" => $thuongHieu
        ]);
    }

    // Xử lý thêm
    public function luu()
    {
        $this->checkRole("admin");

        $hinhAnh = null;

        if (
            isset($_FILES["hinhAnh"]) &&
            $_FILES["hinhAnh"]["error"] == 0
        ) {
            $tenHinh = $_FILES["hinhAnh"]["name"];

            move_uploaded_file(
                $_FILES["hinhAnh"]["tmp_name"],
                __DIR__ . "/../uploads/" . $tenHinh
            );

            $hinhAnh = "uploads/" . $tenHinh;
        }

        $data = [
            "maDM" => $_POST["maDM"],
            "maTH" => !empty($_POST["maTH"]) ? $_POST["maTH"] : null,
            "hinhAnh" => $hinhAnh,
            "tenSP" => $_POST["tenSP"],
            "moTa" => $_POST["moTa"],
            "gia" => $_POST["gia"],
            "giaGiam" => $_POST["giaGiam"],
            "soLuong" => 0,
            "trangThai" => $_POST["trangThai"]
        ];

        $this->sanPhamModel->insert($data);

        header("Location: /TiMiShop/index.php?url=SanPham/index");
        exit;
    }

    // Hiển thị form sửa
    public function sua($id)
    {
        $this->checkRole("admin");

        $sanPham = $this->sanPhamModel->getById($id);
        $danhMuc = $this->sanPhamModel->getDanhMuc();
        $thuongHieu = $this->sanPhamModel->getThuongHieu();

        $this->view("sanpham/sua", [
            "sanPham" => $sanPham,
            "danhMuc" => $danhMuc,
            "thuongHieu" => $thuongHieu
        ]);
    }

    // Xử lý sửa
    public function capNhat($id)
    {
        $this->checkRole("admin");

        // Lấy sản phẩm hiện tại
        $sanPham = $this->sanPhamModel->getById($id);

        // Mặc định giữ ảnh cũ
        $hinhAnh = $sanPham["hinhAnh"];

        // Nếu có chọn ảnh mới
        if (
            isset($_FILES["hinhAnh"]) &&
            $_FILES["hinhAnh"]["error"] == 0
        ) {
            $tenHinh = $_FILES["hinhAnh"]["name"];

            $duongDan = __DIR__ . "/../uploads/" . $tenHinh;

            move_uploaded_file(
                $_FILES["hinhAnh"]["tmp_name"],
                $duongDan
            );

            $hinhAnh = "uploads/" . $tenHinh;
        }

        $data = [
            "maDM" => $_POST["maDM"],
            "maTH" => !empty($_POST["maTH"]) ? $_POST["maTH"] : null,
            "hinhAnh" => $hinhAnh,
            "tenSP" => $_POST["tenSP"],
            "moTa" => $_POST["moTa"],
            "gia" => $_POST["gia"],
            "giaGiam" => $_POST["giaGiam"],
            "trangThai" => $_POST["trangThai"]
        ];

        // Cập nhật sản phẩm
        $this->sanPhamModel->update($id, $data);

        header("Location: /TiMiShop/index.php?url=SanPham/index");
        exit;
    }

    // Xóa sản phẩm
    public function xoa($id)
    {
        $this->checkRole("admin");

        // Kiểm tra sản phẩm đã có đơn hàng chưa
        if ($this->sanPhamModel->coDonHang($id)) {
            $this->thongBao(
                "Không thể xóa sản phẩm vì sản phẩm đang có trong đơn hàng."
            );

            return;
        }

        $this->sanPhamModel->delete($id);

        header("Location: /TiMiShop/index.php?url=SanPham/index");
        exit;
    }
}
