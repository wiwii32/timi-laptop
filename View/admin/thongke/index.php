
<?php
require_once __DIR__ . "/../../layouts/header.php";

// =====================================================
// 1. NHẬN DỮ LIỆU TỪ CONTROLLER
// =====================================================

$tongDoanhThu = $tongDoanhThu ?? 0;
$soDonHoanThanh = $soDonHoanThanh ?? 0;
$tongSanPhamDaBan = $tongSanPhamDaBan ?? 0;
$tongSoSanPham = $tongSoSanPham ?? 0;

$tuNgay = $tuNgay ?? date("Y-m-d");
$denNgay = $denNgay ?? date("Y-m-d");

$doanhThuTheoNgay = $doanhThuTheoNgay ?? [];
$doanhThuTheoThang = $doanhThuTheoThang ?? [];
$doanhThuTheoNam = $doanhThuTheoNam ?? [];

$topSanPhamBanChay = $topSanPhamBanChay ?? [];
$topSanPhamBanCham = $topSanPhamBanCham ?? [];

$doanhThuTheoSanPham = $doanhThuTheoSanPham ?? [];
$doanhThuTheoDanhMuc = $doanhThuTheoDanhMuc ?? [];

$thongKeTonKho = $thongKeTonKho ?? [];
$danhSachTonKho = $danhSachTonKho ?? [];

$tangTruongDoanhThu = $tangTruongDoanhThu ?? [];

// =====================================================
// 2. CHUẨN BỊ DỮ LIỆU BIỂU ĐỒ
// =====================================================

// Biểu đồ theo ngày
$nhanNgay = [];
$duLieuNgay = [];

foreach ($doanhThuTheoNgay as $item) {
    $nhanNgay[] = date("d/m", strtotime($item["ngay"]));
    $duLieuNgay[] = (float) $item["doanhThu"];
}

// Biểu đồ theo tháng
$nhanThang = [];
$duLieuThang = [];

for ($i = 1; $i <= 12; $i++) {
    $nhanThang[] = "Tháng " . $i;
    $duLieuThang[$i] = 0;
}

foreach ($doanhThuTheoThang as $item) {
    $duLieuThang[(int) $item["thang"]] = (float) $item["doanhThu"];
}

$duLieuThang = array_values($duLieuThang);

// Biểu đồ theo năm
$nhanNam = [];
$duLieuNam = [];

foreach ($doanhThuTheoNam as $item) {
    $nhanNam[] = $item["nam"];
    $duLieuNam[] = (float) $item["doanhThu"];
}

// =====================================================
// 3. DỮ LIỆU TĂNG TRƯỞNG
// =====================================================

$doanhThuTruoc = $tangTruongDoanhThu["doanhThuTruoc"] ?? 0;
$chenhLech = $tangTruongDoanhThu["chenhLech"] ?? 0;
$tangTruong = $tangTruongDoanhThu["tangTruong"] ?? null;

$tonKho = $thongKeTonKho["tongSoLuongTon"] ?? 0;
$conHang = $thongKeTonKho["conHang"] ?? 0;
$sapHetHang = $thongKeTonKho["sapHetHang"] ?? 0;
$hetHang = $thongKeTonKho["hetHang"] ?? 0;

function dinhDangTien($tien)
{
    return number_format((float) $tien, 0, ',', '.') . "đ";
}
?>

<style>
.thongke-page {
    background: #f5f6fc;
    min-height: 100vh;
    color: #30334d;
}

.thongke-page .page-title,
.thongke-page .section-title {
    color: #0e045e;
    font-weight: 800;
}

.thongke-page .card {
    border: 1px solid #e9e8f5 !important;
    border-radius: 16px;
    box-shadow: 0 5px 20px rgba(14, 4, 94, .05) !important;
}

.thongke-page .stat-label {
    color: #747990;
    font-size: 14px;
    font-weight: 600;
}

.thongke-page .stat-value {
    font-size: clamp(22px, 2vw, 29px);
    font-weight: 800;
    overflow-wrap: anywhere;
}

.thongke-page .stat-icon {
    width: 46px;
    height: 46px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 13px;
    font-size: 21px;
}

.thongke-page .icon-green {
    background: #e6f8ee;
    color: #159957;
}

.thongke-page .icon-blue {
    background: #e9efff;
    color: #3459d9;
}

.thongke-page .icon-orange {
    background: #fff2df;
    color: #d88916;
}

.thongke-page .icon-purple {
    background: #eeecff;
    color: #6d5dfc;
}

.thongke-page .form-control {
    min-height: 44px;
    border-radius: 10px;
    border-color: #dedff0;
}

.thongke-page .form-control:focus {
    border-color: #6d5dfc;
    box-shadow: 0 0 0 .2rem rgba(109, 93, 252, .13);
}

.thongke-page .btn {
    min-height: 42px;
    border-radius: 10px;
    font-weight: 600;
}

.thongke-page .btn-primary {
    background: #0e045e;
    border-color: #0e045e;
}

.thongke-page .btn-primary:hover {
    background: #24168b;
}

.thongke-page .range-summary {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    color: #0e045e;
    background: #f0eeff;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
}

.thongke-page .table thead th {
    color: #4b4d69;
    background: #f1efff;
    white-space: nowrap;
    font-size: 13px;
}

.thongke-page .table > :not(caption) > * > * {
    padding: 13px 12px;
    vertical-align: middle;
    border-color: #eeedf6;
}

.thongke-page .chart-box {
    height: 330px;
    position: relative;
}

.thongke-page .chart-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.thongke-page .chart-tabs button {
    border: 1px solid #dedff0;
    color: #555873;
    background: white;
    padding: 8px 15px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
}

.thongke-page .chart-tabs button.active {
    background: #0e045e;
    color: white;
    border-color: #0e045e;
}

.thongke-page .growth-number {
    font-size: 27px;
    font-weight: 800;
}

.thongke-page .status-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.thongke-page .status-green {
    color: #16834b;
    background: #e6f8ee;
}

.thongke-page .status-orange {
    color: #b8730d;
    background: #fff2df;
}

.thongke-page .status-red {
    color: #d43b48;
    background: #ffeaec;
}

.thongke-page .empty-data {
    text-align: center;
    color: #8b8da2;
    padding: 30px 10px !important;
}

.thongke-page .empty-data i {
    font-size: 28px;
    display: block;
    margin-bottom: 8px;
}

@media (max-width: 767px) {
    .thongke-page {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }
}
</style>

<div class="container-fluid px-4 py-4 thongke-page">

    <!-- TIÊU ĐỀ -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">Thống kê cửa hàng</h3>
            <p class="text-muted mb-0">
                Theo dõi doanh thu và tình hình kinh doanh TiMi Shop
            </p>
        </div>

        <span class="badge rounded-pill px-3 py-2"
              style="background:#eeecff;color:#0e045e;font-size:13px;">
            <i class="bi bi-bar-chart-line me-1"></i>
            Báo cáo kinh doanh
        </span>
    </div>

    <!-- BỘ LỌC NGÀY -->
    <div class="card mb-4">
        <div class="card-body p-4">
            <h5 class="section-title mb-3">
                <i class="bi bi-calendar3 me-2"></i>
                Bộ lọc thống kê
            </h5>

            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="ThongKe/index">

                <div class="col-12 col-md-4">
                    <label for="tuNgay" class="form-label fw-semibold">
                        Từ ngày
                    </label>
                    <input type="date"
                           name="tuNgay"
                           id="tuNgay"
                           class="form-control"
                           value="<?= htmlspecialchars($tuNgay) ?>"
                           max="<?= htmlspecialchars($denNgay) ?>"
                           required>
                </div>

                <div class="col-12 col-md-4">
                    <label for="denNgay" class="form-label fw-semibold">
                        Đến ngày
                    </label>
                    <input type="date"
                           name="denNgay"
                           id="denNgay"
                           class="form-control"
                           value="<?= htmlspecialchars($denNgay) ?>"
                           min="<?= htmlspecialchars($tuNgay) ?>"
                           required>
                </div>

                <div class="col-12 col-md-4 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Thống kê
                    </button>

                    <a href="index.php?url=ThongKe/index"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Hôm nay
                    </a>
                </div>
            </form>

            <div class="mt-3">
                <span class="range-summary">
                    <i class="bi bi-calendar-check"></i>
                    <?= date("d/m/Y", strtotime($tuNgay)) ?>
                    -
                    <?= date("d/m/Y", strtotime($denNgay)) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- TỔNG QUAN -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="stat-label">Tổng doanh thu</span>
                        <span class="stat-icon icon-green">
                            <i class="bi bi-currency-dollar"></i>
                        </span>
                    </div>

                    <div class="stat-value text-success">
                        <?= dinhDangTien($tongDoanhThu) ?>
                    </div>

                    <small class="text-muted">Không bao gồm phí vận chuyển</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="stat-label">Đơn hàng hoàn thành</span>
                        <span class="stat-icon icon-blue">
                            <i class="bi bi-receipt"></i>
                        </span>
                    </div>

                    <div class="stat-value" style="color:#3459d9;">
                        <?= number_format($soDonHoanThanh) ?>
                    </div>

                    <small class="text-muted">Đơn đã giao hoặc đã nhận hàng</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="stat-label">Sản phẩm đã bán</span>
                        <span class="stat-icon icon-orange">
                            <i class="bi bi-box-seam"></i>
                        </span>
                    </div>

                    <div class="stat-value" style="color:#d88916;">
                        <?= number_format($tongSanPhamDaBan) ?>
                    </div>

                    <small class="text-muted">Tổng số lượng sản phẩm bán ra</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="stat-label">Sản phẩm quản lý</span>
                        <span class="stat-icon icon-purple">
                            <i class="bi bi-phone"></i>
                        </span>
                    </div>

                    <div class="stat-value" style="color:#6d5dfc;">
                        <?= number_format($tongSoSanPham) ?>
                    </div>

                    <small class="text-muted">Tổng mặt hàng trong cửa hàng</small>
                </div>
            </div>
        </div>

    </div>

    <!-- TĂNG TRƯỞNG DOANH THU -->
    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h5 class="section-title mb-1">
                        <i class="bi bi-graph-up-arrow me-2"></i>
                        Tăng trưởng doanh thu
                    </h5>
                    <p class="text-muted small mb-0">
                        So sánh với khoảng thời gian liền trước có cùng số ngày
                    </p>
                </div>

                <?php if ($tangTruong !== null): ?>
                    <?php if ($tangTruong > 0): ?>
                        <span class="status-badge status-green">
                            <i class="bi bi-arrow-up-right me-1"></i>
                            Tăng trưởng
                        </span>
                    <?php elseif ($tangTruong < 0): ?>
                        <span class="status-badge status-red">
                            <i class="bi bi-arrow-down-right me-1"></i>
                            Sụt giảm
                        </span>
                    <?php else: ?>
                        <span class="status-badge status-orange">
                            Không thay đổi
                        </span>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="status-badge status-orange">
                        Chưa có dữ liệu kỳ trước
                    </span>
                <?php endif; ?>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <div class="p-3 rounded-3" style="background:#f5f4ff;">
                        <div class="stat-label mb-2">Doanh thu kỳ hiện tại</div>
                        <div class="fw-bold fs-5" style="color:#0e045e;">
                            <?= dinhDangTien($tongDoanhThu) ?>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="p-3 rounded-3" style="background:#f5f4ff;">
                        <div class="stat-label mb-2">Doanh thu kỳ trước</div>
                        <div class="fw-bold fs-5" style="color:#0e045e;">
                            <?= dinhDangTien($doanhThuTruoc) ?>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="p-3 rounded-3" style="background:#f5f4ff;">
                        <div class="stat-label mb-2">Mức tăng / giảm</div>

                        <?php if ($tangTruong !== null): ?>
                            <div class="growth-number <?= $tangTruong >= 0 ? 'text-success' : 'text-danger' ?>">
                                <?= $tangTruong > 0 ? '+' : '' ?>
                                <?= number_format($tangTruong, 2, ',', '.') ?>%
                            </div>
                            <small class="text-muted">
                                Chênh lệch: <?= dinhDangTien($chenhLech) ?>
                            </small>
                        <?php else: ?>
                            <div class="growth-number text-muted">--</div>
                            <small class="text-muted">
                                Chưa đủ dữ liệu để tính tỷ lệ tăng trưởng
                            </small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BIỂU ĐỒ DOANH THU -->
    <div class="card mb-4">
        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h5 class="section-title mb-1">Biểu đồ doanh thu</h5>
                    <p class="text-muted small mb-0">
                        Theo dõi doanh thu theo từng mốc thời gian
                    </p>
                </div>

                <div class="chart-tabs">
                    <button type="button" class="active" data-chart="ngay">
                        Theo ngày
                    </button>
                    <button type="button" data-chart="thang">
                        Theo tháng
                    </button>
                    <button type="button" data-chart="nam">
                        Theo năm
                    </button>
                </div>
            </div>

            <div class="chart-box">
                <canvas id="bieudoDoanhThu"></canvas>
            </div>
        </div>
    </div>

    <!-- SẢN PHẨM BÁN CHẠY VÀ BÁN CHẬM -->
    <div class="row g-4 mb-4">

        <!-- BÁN CHẠY -->
        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h5 class="section-title mb-1">
                        <i class="bi bi-trophy me-2" style="color:#d88916;"></i>
                        Top 5 sản phẩm bán chạy
                    </h5>

                    <p class="text-muted small mb-3">
                        Xếp hạng theo số lượng sản phẩm đã bán
                    </p>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Sản phẩm</th>
                                    <th class="text-end">Đã bán</th>
                                    <th class="text-end">Doanh thu</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($topSanPhamBanChay)): ?>
                                    <?php foreach ($topSanPhamBanChay as $i => $sp): ?>
                                        <tr>
                                            <td>
                                                <?php if ($i === 0): ?>
                                                    <i class="bi bi-trophy-fill text-warning"></i>
                                                <?php else: ?>
                                                    <?= $i + 1 ?>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <div class="fw-semibold">
                                                    <?= htmlspecialchars($sp["tenSP"] ?? "") ?>
                                                </div>
                                                <small class="text-muted">
                                                    Mã: <?= htmlspecialchars((string) $sp["maSP"]) ?>
                                                </small>
                                            </td>

                                            <td class="text-end fw-semibold">
                                                <?= number_format((int) $sp["soLuongBan"]) ?>
                                            </td>

                                            <td class="text-end fw-bold" style="color:#0e045e;">
                                                <?= dinhDangTien($sp["doanhThu"]) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="empty-data">
                                            <i class="bi bi-inbox"></i>
                                            Chưa có dữ liệu sản phẩm bán chạy
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- BÁN CHẬM -->
        <div class="col-12 col-xl-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h5 class="section-title mb-1">
                        <i class="bi bi-graph-down-arrow me-2 text-danger"></i>
                        Top 5 sản phẩm bán chậm
                    </h5>

                    <p class="text-muted small mb-3">
                        Bao gồm cả sản phẩm chưa phát sinh đơn hàng
                    </p>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Sản phẩm</th>
                                    <th class="text-end">Đã bán</th>
                                    <th class="text-end">Tồn kho</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($topSanPhamBanCham)): ?>
                                    <?php foreach ($topSanPhamBanCham as $i => $sp): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>

                                            <td>
                                                <div class="fw-semibold">
                                                    <?= htmlspecialchars($sp["tenSP"] ?? "") ?>
                                                </div>
                                                <small class="text-muted">
                                                    Mã: <?= htmlspecialchars((string) $sp["maSP"]) ?>
                                                </small>
                                            </td>

                                            <td class="text-end fw-semibold">
                                                <?= number_format((int) $sp["soLuongBan"]) ?>
                                            </td>

                                            <td class="text-end">
                                                <?= number_format((int) $sp["tonKho"]) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="empty-data">
                                            <i class="bi bi-inbox"></i>
                                            Chưa có dữ liệu sản phẩm
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- DOANH THU THEO DANH MỤC -->
    <div class="card mb-4">
        <div class="card-body p-4">
            <h5 class="section-title mb-1">
                <i class="bi bi-grid me-2"></i>
                Doanh thu theo danh mục
            </h5>

            <p class="text-muted small mb-3">
                Tổng hợp doanh thu và số lượng bán của từng danh mục
            </p>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã danh mục</th>
                            <th>Tên danh mục</th>
                            <th class="text-end">Số lượng bán</th>
                            <th class="text-end">Doanh thu</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($doanhThuTheoDanhMuc)): ?>
                            <?php foreach ($doanhThuTheoDanhMuc as $i => $dm): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars((string) $dm["maDM"]) ?></td>

                                    <td class="fw-semibold">
                                        <?= htmlspecialchars($dm["tenDM"] ?? "") ?>
                                    </td>

                                    <td class="text-end">
                                        <?= number_format((int) $dm["soLuongBan"]) ?>
                                    </td>

                                    <td class="text-end fw-bold" style="color:#0e045e;">
                                        <?= dinhDangTien($dm["doanhThu"]) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-data">
                                    <i class="bi bi-inbox"></i>
                                    Chưa có dữ liệu danh mục
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TỔNG QUAN TỒN KHO -->
    <div class="mb-3">
        <h5 class="section-title">
            <i class="bi bi-boxes me-2"></i>
            Thống kê tồn kho
        </h5>
        <p class="text-muted small">
            Theo dõi số lượng hàng hóa hiện có trong cửa hàng
        </p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-3">
                    <div class="stat-label mb-2">Tổng số lượng tồn</div>
                    <div class="stat-value" style="color:#0e045e;">
                        <?= number_format((int) $tonKho) ?>
                    </div>
                    <small class="text-muted">Đơn vị: sản phẩm</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-3">
                    <div class="stat-label mb-2">Còn hàng</div>
                    <div class="stat-value text-success">
                        <?= number_format((int) $conHang) ?>
                    </div>
                    <small class="text-muted">Sản phẩm tồn trên 5</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-3">
                    <div class="stat-label mb-2">Sắp hết hàng</div>
                    <div class="stat-value" style="color:#d88916;">
                        <?= number_format((int) $sapHetHang) ?>
                    </div>
                    <small class="text-muted">Sản phẩm tồn từ 1 đến 5</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-3">
                    <div class="stat-label mb-2">Hết hàng</div>
                    <div class="stat-value text-danger">
                        <?= number_format((int) $hetHang) ?>
                    </div>
                    <small class="text-muted">Sản phẩm có tồn kho bằng 0</small>
                </div>
            </div>
        </div>

    </div>

    <!-- DANH SÁCH TỒN KHO -->
    <div class="card mb-4">
        <div class="card-body p-4">
            <h5 class="section-title mb-1">
                <i class="bi bi-clipboard-data me-2"></i>
                Chi tiết tồn kho sản phẩm
            </h5>

            <p class="text-muted small mb-3">
                Danh sách số lượng tồn hiện tại của từng sản phẩm
            </p>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã sản phẩm</th>
                            <th>Tên sản phẩm</th>
                            <th>Danh mục</th>
                            <th class="text-end">Số lượng tồn</th>
                            <th class="text-end">Giá bán</th>
                            <th class="text-center">Tình trạng</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($danhSachTonKho)): ?>
                            <?php foreach ($danhSachTonKho as $i => $sp): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>

                                    <td>
                                        <?= htmlspecialchars((string) $sp["maSP"]) ?>
                                    </td>

                                    <td class="fw-semibold">
                                        <?= htmlspecialchars($sp["tenSP"] ?? "") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($sp["tenDM"] ?? "") ?>
                                    </td>

                                    <td class="text-end fw-bold">
                                        <?= number_format((int) $sp["soLuong"]) ?>
                                    </td>

                                    <td class="text-end">
                                        <?php
                                        $gia = (float) ($sp["giaGiam"] ?? 0) > 0
                                            ? $sp["giaGiam"]
                                            : $sp["gia"];
                                        ?>
                                        <?= dinhDangTien($gia) ?>
                                    </td>

                                    <td class="text-center">
                                        <?php if ($sp["trangThaiTon"] === "het_hang"): ?>
                                            <span class="status-badge status-red">
                                                Hết hàng
                                            </span>
                                        <?php elseif ($sp["trangThaiTon"] === "sap_het"): ?>
                                            <span class="status-badge status-orange">
                                                Sắp hết
                                            </span>
                                        <?php else: ?>
                                            <span class="status-badge status-green">
                                                Còn hàng
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="empty-data">
                                    <i class="bi bi-inbox"></i>
                                    Chưa có dữ liệu tồn kho
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const inputTuNgay = document.getElementById("tuNgay");
const inputDenNgay = document.getElementById("denNgay");

inputTuNgay.addEventListener("change", function () {
    inputDenNgay.min = this.value;

    if (inputDenNgay.value && inputDenNgay.value < this.value) {
        inputDenNgay.value = this.value;
    }
});

inputDenNgay.addEventListener("change", function () {
    inputTuNgay.max = this.value;

    if (inputTuNgay.value && inputTuNgay.value > this.value) {
        inputTuNgay.value = this.value;
    }
});

// Dữ liệu lấy từ PHP
const duLieuBieuDo = {
    ngay: {
        labels: <?= json_encode($nhanNgay, JSON_UNESCAPED_UNICODE) ?>,
        values: <?= json_encode($duLieuNgay) ?>
    },

    thang: {
        labels: <?= json_encode($nhanThang, JSON_UNESCAPED_UNICODE) ?>,
        values: <?= json_encode($duLieuThang) ?>
    },

    nam: {
        labels: <?= json_encode($nhanNam, JSON_UNESCAPED_UNICODE) ?>,
        values: <?= json_encode($duLieuNam) ?>
    }
};

const ctx = document.getElementById("bieudoDoanhThu");

const bieuDo = new Chart(ctx, {
    type: "bar",

    data: {
        labels: duLieuBieuDo.ngay.labels,
        datasets: [{
            label: "Doanh thu",
            data: duLieuBieuDo.ngay.values,
            backgroundColor: "#6d5dfc",
            hoverBackgroundColor: "#0e045e",
            borderRadius: 7,
            maxBarThickness: 42
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        scales: {
            x: {
                grid: {
                    display: false
                }
            },

            y: {
                beginAtZero: true,

                ticks: {
                    callback: function(value) {
                        return new Intl.NumberFormat("vi-VN").format(value) + "đ";
                    }
                }
            }
        },

        plugins: {
            legend: {
                display: false
            },

            tooltip: {
                callbacks: {
                    label: function(context) {
                        return "Doanh thu: " +
                            new Intl.NumberFormat("vi-VN").format(context.raw) + "đ";
                    }
                }
            }
        }
    }
});

// Chuyển đổi biểu đồ ngày / tháng / năm
document.querySelectorAll(".chart-tabs button").forEach(button => {
    button.addEventListener("click", function() {

        document.querySelectorAll(".chart-tabs button").forEach(btn => {
            btn.classList.remove("active");
        });

        this.classList.add("active");

        const loai = this.dataset.chart;
        const duLieu = duLieuBieuDo[loai];

        bieuDo.data.labels = duLieu.labels;
        bieuDo.data.datasets[0].data = duLieu.values;

        bieuDo.update();
    });
});
</script>

<?php require_once __DIR__ . "/../../layouts/footer.php"; ?>
