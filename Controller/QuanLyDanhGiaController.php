<?php
require_once __DIR__ . "/../Models/QuanLyDanhGiaModel.php";
require_once __DIR__ . '/../APP/Controller.php';

class QuanLyDanhGiaController extends Controller
{
    private $danhGiaModel;

    public function __construct()
    {
        $this->danhGiaModel = new QuanLyDanhGiaModel();
    }

    // Trang danh sách đánh giá
    public function index()
    {
        $this->checkRole('admin');

        $trangThai = $_GET['trangThai'] ?? '';
        $soSao = $_GET['soSao'] ?? '';

        if (!in_array(
            $trangThai,
            ['', 'cho_duyet', 'da_duyet', 'an'],
            true
        )) {
            $trangThai = '';
        }

        if (
            $soSao !== '' &&
            (!ctype_digit((string) $soSao) ||
             (int) $soSao < 1 ||
             (int) $soSao > 5)
        ) {
            $soSao = '';
        }

        $danhSach = $this->danhGiaModel->getDanhSachDanhGia(
            $trangThai,
            $soSao
        );

        $thongKe = $this->danhGiaModel->getThongKeDanhGia();

        require_once __DIR__ .
            "/../View/admin/quanLyDanhGia/index.php";
    }

    // Duyệt đánh giá
    public function duyet()
    {
        $this->checkRole('admin');
        $this->xuLyTrangThai('da_duyet');
    }

    // Ẩn đánh giá
    public function an()
    {
        $this->checkRole('admin');
        $this->xuLyTrangThai('an');
    }

    // Hiện lại đánh giá
    public function hienLai()
    {
        $this->checkRole('admin');
        $this->xuLyTrangThai('da_duyet');
    }

    // Xử lý cập nhật trạng thái dùng chung
    private function xuLyTrangThai($trangThai)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=QuanLyDanhGia/index');
            exit;
        }

        $maDG = filter_input(
            INPUT_POST,
            'maDG',
            FILTER_VALIDATE_INT
        );

        if ($maDG && $maDG > 0) {
            $this->danhGiaModel->capNhatTrangThai(
                $maDG,
                $trangThai
            );
        }

        header('Location: index.php?url=QuanLyDanhGia/index');
        exit;
    }

    // Xóa đánh giá
    public function xoa()
    {
        $this->checkRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=QuanLyDanhGia/index');
            exit;
        }

        $maDG = filter_input(
            INPUT_POST,
            'maDG',
            FILTER_VALIDATE_INT
        );

        if ($maDG && $maDG > 0) {
            $this->danhGiaModel->xoaDanhGiaAdmin($maDG);
        }

        header('Location: index.php?url=QuanLyDanhGia/index');
        exit;
    }
}
