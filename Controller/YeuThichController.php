<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../APP/Controller.php";

class YeuThichController extends Controller
{
    private $yeuThichModel;

    public function __construct()
    {
        $this->yeuThichModel = $this->model("YeuThichModel");
    }

    // Hiển thị danh sách sản phẩm yêu thích
    public function index()
    {
        $this->checkRole("user");

        $maND = $_SESSION["maND"];

        $danhSach = $this->yeuThichModel
            ->getDanhSachYeuThich($maND);

        $this->view("YeuThich/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Thêm sản phẩm yêu thích
    public function them()
    {
        $this->checkRole("user");

        $maND = $_SESSION["maND"];
        $maSP = (int) ($_POST["maSP"] ?? 0);

        if ($maSP <= 0) {
            $this->thongBao("Sản phẩm không hợp lệ.");
        }

        // Kiểm tra sản phẩm đã được yêu thích chưa
        if ($this->yeuThichModel->kiemTraYeuThich($maND, $maSP)) {
            $this->thongBao("Sản phẩm đã có trong danh sách yêu thích.");
        }

        $ketQua = $this->yeuThichModel
            ->themYeuThich($maND, $maSP);

        if ($ketQua) {
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit;
        }

        $this->thongBao("Không thể thêm sản phẩm yêu thích.");
    }

    // Xóa sản phẩm yêu thích
    public function xoa()
    {
        $this->checkRole("user");

        $maND = $_SESSION["maND"];
        $maSP = (int) ($_POST["maSP"] ?? 0);

        if ($maSP <= 0) {
            $this->thongBao("Sản phẩm không hợp lệ.");
        }

        $ketQua = $this->yeuThichModel
            ->xoaYeuThich($maND, $maSP);

        if ($ketQua) {
            header("Location: /TiMiShop/index.php?url=YeuThich/index");
            exit;
        }

        $this->thongBao("Không thể xóa sản phẩm yêu thích.");
    }
}
