<?php

require_once __DIR__ . "/../APP/Controller.php";

class ThongKeController extends Controller
{
    public function index()
    {
        $model = $this->model("ThongKeModel");

        // 1. Lấy khoảng ngày được chọn
        $tuNgay = $_GET["tuNgay"] ?? date("Y-m-d");
        $denNgay = $_GET["denNgay"] ?? date("Y-m-d");

        // 2. Kiểm tra định dạng ngày
        $kiemTraNgay = function ($ngay) {
            $ngayHopLe = DateTime::createFromFormat("!Y-m-d", $ngay);

            return $ngayHopLe
                && $ngayHopLe->format("Y-m-d") === $ngay;
        };

        if (!$kiemTraNgay($tuNgay)) {
            $tuNgay = date("Y-m-d");
        }

        if (!$kiemTraNgay($denNgay)) {
            $denNgay = date("Y-m-d");
        }

        // Nếu ngày bắt đầu lớn hơn ngày kết thúc
        if ($tuNgay > $denNgay) {
            $tuNgay = date("Y-m-d");
            $denNgay = date("Y-m-d");
        }

        // 3. Xác định khoảng thời gian trước đó để so sánh tăng trưởng
        $soNgay = (new DateTime($tuNgay))
            ->diff(new DateTime($denNgay))->days + 1;

        $denNgayTruoc = (new DateTime($tuNgay))
            ->modify("-1 day")
            ->format("Y-m-d");

        $tuNgayTruoc = (new DateTime($tuNgay))
            ->modify("-" . $soNgay . " days")
            ->format("Y-m-d");

        // 4. Thống kê tổng quan
        $tongDoanhThu = $model->getTongDoanhThu($tuNgay, $denNgay);

        $soDonHoanThanh = $model->getSoDonHoanThanh(
            $tuNgay,
            $denNgay
        );

        $tongSanPhamDaBan = $model->getTongSanPhamDaBan(
            $tuNgay,
            $denNgay
        );

        $tongSoSanPham = $model->getTongSoSanPham();

        // 5. Thống kê doanh thu theo ngày
        $doanhThuTheoNgay = $model->getDoanhThuTheoNgay(
            $tuNgay,
            $denNgay
        );

        // 6. Thống kê doanh thu theo tháng trong năm
        $nam = (int) date("Y", strtotime($tuNgay));

        $doanhThuTheoThang = $model->getDoanhThuTheoThang($nam);

        // 7. Thống kê doanh thu theo năm
        $doanhThuTheoNam = $model->getDoanhThuTheoNam();

        // 8. Thống kê sản phẩm bán chạy
        $topSanPhamBanChay = $model->getTopSanPhamBanChay(
            $tuNgay,
            $denNgay
        );

        // 9. Thống kê sản phẩm bán chậm
        $topSanPhamBanCham = $model->getTopSanPhamBanCham(
            $tuNgay,
            $denNgay
        );

        // 10. Doanh thu theo từng sản phẩm
        $doanhThuTheoSanPham = $model->getDoanhThuTheoSanPham(
            $tuNgay,
            $denNgay
        );

        // 11. Doanh thu theo danh mục
        $doanhThuTheoDanhMuc = $model->getDoanhThuTheoDanhMuc(
            $tuNgay,
            $denNgay
        );

        // 12. Thống kê tồn kho
        $thongKeTonKho = $model->getThongKeTonKho();

        $danhSachTonKho = $model->getDanhSachTonKho();

        // 13. Thống kê tăng trưởng doanh thu
        $tangTruongDoanhThu = $model->getTangTruongDoanhThu(
            $tuNgay,
            $denNgay,
            $tuNgayTruoc,
            $denNgayTruoc
        );

        // 14. Truyền dữ liệu sang View
        $this->view("admin/thongKe/index", [
            "tuNgay" => $tuNgay,
            "denNgay" => $denNgay,

            // Tổng quan
            "tongDoanhThu" => $tongDoanhThu,
            "soDonHoanThanh" => $soDonHoanThanh,
            "tongSanPhamDaBan" => $tongSanPhamDaBan,
            "tongSoSanPham" => $tongSoSanPham,

            // Doanh thu
            "doanhThuTheoNgay" => $doanhThuTheoNgay,
            "doanhThuTheoThang" => $doanhThuTheoThang,
            "doanhThuTheoNam" => $doanhThuTheoNam,

            // Sản phẩm và danh mục
            "topSanPhamBanChay" => $topSanPhamBanChay,
            "topSanPhamBanCham" => $topSanPhamBanCham,
            "doanhThuTheoSanPham" => $doanhThuTheoSanPham,
            "doanhThuTheoDanhMuc" => $doanhThuTheoDanhMuc,

            // Tồn kho
            "thongKeTonKho" => $thongKeTonKho,
            "danhSachTonKho" => $danhSachTonKho,

            // Tăng trưởng
            "tangTruongDoanhThu" => $tangTruongDoanhThu
        ]);
    }
}
