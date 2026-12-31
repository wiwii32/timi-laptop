<?php

require_once __DIR__ . "/../APP/Controller.php";

class DanhMucController extends Controller
{
    private $danhMucModel;

    public function __construct()
    {
        $this->danhMucModel = $this->model("DanhMucModel");
    }

    // Hiển thị danh sách
    public function index()
    {
        $danhSach = $this->danhMucModel->getAll();

        $this->view("danhmuc/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Hiển thị form thêm
    public function them()
    {
        $this->checkRole("admin");

        $this->view("danhmuc/them");
    }

    // Xử lý thêm
    public function luu()
    {
        $this->checkRole("admin");

        $data = [
            "tenDM" => $_POST["tenDM"],
            "moTa" => $_POST["moTa"]
        ];

        $this->danhMucModel->insert($data);

        header("Location: /TiMiShop/DanhMuc/index");
        exit;
    }

    // Hiển thị form sửa
    public function sua($id)
    {
        $this->checkRole("admin");

        $danhMuc = $this->danhMucModel->getById($id);

        $this->view("danhmuc/sua", [
            "danhMuc" => $danhMuc
        ]);
    }

    // Xử lý sửa
    public function capNhat($id)
    {
        $this->checkRole("admin");

        $data = [
            "tenDM" => $_POST["tenDM"],
            "moTa" => $_POST["moTa"]
        ];

        $this->danhMucModel->update($id, $data);

        header("Location: /TiMiShop/DanhMuc/index");
        exit;
    }

    // Xóa danh mục
    public function xoa($id)
    {
        $this->checkRole("admin");

        // Kiểm tra danh mục có sản phẩm hay không
        if ($this->danhMucModel->coSanPham($id)) {
            $this->thongBao(
                "Không thể xóa danh mục vì vẫn còn sản phẩm thuộc danh mục này."
            );

            return;
        }

        // Chỉ xóa khi danh mục không có sản phẩm
        $this->danhMucModel->delete($id);

        header("Location: /TiMiShop/index.php?url=DanhMuc/index");
        exit;
    }

}
