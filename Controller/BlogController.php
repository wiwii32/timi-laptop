
<?php

require_once __DIR__ . "/../APP/Controller.php";

class BlogController extends Controller
{
    private $baiVietModel;

    public function __construct()
    {
        $this->baiVietModel = $this->model("BaiVietModel");
    }

    // Trang danh sách bài viết
    public function index()
    {
        $danhSach = $this->baiVietModel->getBaiVietHienThi();

        $this->view("blog/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Trang chi tiết bài viết
    public function chiTiet($id)
    {
        $baiViet = $this->baiVietModel->getById($id);

        if (!$baiViet || $baiViet["trangThai"] != "hien") {
            $this->thongBao("Bài viết không tồn tại hoặc đã bị ẩn.");
            return;
        }

        $this->view("blog/chiTiet", [
            "baiViet" => $baiViet
        ]);
    }
}
