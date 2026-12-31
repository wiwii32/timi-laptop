<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../APP/Controller.php";

class KhachHangController extends Controller
{
    private $sanPhamModel;
    private $baiVietModel;
    private $yeuThichModel;
    private $bannerModel;

    public function __construct()
    {
        $this->sanPhamModel = $this->model("SanPhamModel");
        $this->baiVietModel = $this->model("BaiVietModel");
        $this->yeuThichModel = $this->model("YeuThichModel");
        $this->bannerModel = $this->model("BannerModel");
    }

    // Lấy danh sách bài viết hiển thị ở footer
    private function getDanhSachBlog()
    {
        return $this->baiVietModel->getBaiVietFooter();
    }

    // Trang chủ khách hàng
    public function index()
    {
        // $this->checkRole("user");

        $tuKhoa = $_GET["tuKhoa"] ?? "";
        $maDM = $_GET["maDM"] ?? "";
        $maTH = $_GET["maTH"] ?? "";
        $khoangGia = $_GET["khoangGia"] ?? "";
        $tinhTrang = $_GET["tinhTrang"] ?? "";
        $sapXep = $_GET["sapXep"] ?? "";

        // Tìm kiếm, lọc và sắp xếp sản phẩm
        $danhSach = $this->sanPhamModel->timKiemLoc(
            $tuKhoa,
            $maDM,
            $khoangGia,
            $maTH,
            $tinhTrang,
            $sapXep
        );

        // Lấy danh sách danh mục
        $danhMuc = $this->sanPhamModel->getDanhMuc();

        // Lấy danh sách thương hiệu
        $thuongHieu = $this->sanPhamModel->getThuongHieu();

        // Lấy danh sách bài viết hiển thị ở footer
        $danhSachBlog = $this->getDanhSachBlog();

        // Lấy danh sách slide đang hiển thị
        $danhSachSlide = $this->bannerModel->getDanhSachSlide();

        // Lấy danh sách banner thông thường đang hiển thị
        $danhSachBanner = $this->bannerModel->getDanhSachBanner();

        // Lấy danh sách mã sản phẩm đã yêu thích
        $maND = (int) ($_SESSION["maND"] ?? 0);
        $danhSachYeuThich = [];

        if ($maND > 0) {
            $danhSachYeuThich = $this->yeuThichModel->getMaSanPhamYeuThich($maND);
        }

        $this->view("khachhang/index", [
            "danhSach" => $danhSach,
            "danhMuc" => $danhMuc,
            "thuongHieu" => $thuongHieu,
            "tuKhoa" => $tuKhoa,
            "maDM" => $maDM,
            "maTH" => $maTH,
            "khoangGia" => $khoangGia,
            "tinhTrang" => $tinhTrang,
            "sapXep" => $sapXep,
            "danhSachBlog" => $danhSachBlog,
            "danhSachSlide" => $danhSachSlide,
            "danhSachYeuThich" => $danhSachYeuThich,
            "danhSachBanner" => $danhSachBanner

        ]);
    }

    // Chi tiết sản phẩm
    public function chiTiet($id, $maDH = 0)
    {
        $this->checkRole("user");

        $sanPham = $this->sanPhamModel->getById($id);

        if (!$sanPham) {
            $this->thongBao("Sản phẩm không tồn tại.");
            return;
        }

        if ($sanPham["trangThai"] != "dang_ban") {
            $this->thongBao("Sản phẩm hiện không còn bán.");
            return;
        }

        // Lấy tổng số lượng sản phẩm đã bán
        $soLuongDaBan = $this->sanPhamModel->getSoLuongDaBan($id);

        $danhGiaModel = $this->model("DanhGiaModel");

        $danhSachDanhGia = $danhGiaModel->getDanhGiaDaDuyet($id);
        $thongKeDanhGia = $danhGiaModel->getThongKeDanhGia($id);

        $maDH = (int) $maDH;
        $maND = (int) ($_SESSION["maND"] ?? 0);

        if (
            $maDH > 0 &&
            !$danhGiaModel->kiemTraDonHangDuDieuKien($maND, (int) $id, $maDH)
        ) {
            $maDH = 0;
        }

        $donHangDuDieuKien = [];

        if ($maND > 0) {
            $donHangDuDieuKien = $danhGiaModel->getDonHangDuDieuKien(
                $maND,
                (int) $id
            );
        }

        $danhSachBlog = $this->getDanhSachBlog();

        $this->view("khachhang/chiTiet", [
            "sanPham" => $sanPham,
            "soLuongDaBan" => $soLuongDaBan,
            "danhSachDanhGia" => $danhSachDanhGia,
            "thongKeDanhGia" => $thongKeDanhGia,
            "donHangDuDieuKien" => $donHangDuDieuKien,
            "maDH" => $maDH,
            "danhSachBlog" => $danhSachBlog
        ]);
    }
}
