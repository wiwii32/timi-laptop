
<?php
require_once __DIR__ . "/../../layouts/header.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function escapeDG($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$soSaoHienTai = $soSao ?? '';
$trangThaiHienTai = $trangThai ?? '';

$tongDanhGia = (int)($thongKe['tongDanhGia'] ?? 0);
$choDuyet = (int)($thongKe['choDuyet'] ?? 0);
$daDuyet = (int)($thongKe['daDuyet'] ?? 0);
$daAn = (int)($thongKe['daAn'] ?? 0);
$diemTrungBinh = (float)($thongKe['diemTrungBinh'] ?? 0);
?>

<meta charset="UTF-8">

<div class="container-fluid py-4">

    <!-- Tiêu đề -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Quản lý đánh giá</h3>
            <p class="text-muted mb-0">
                Theo dõi đánh giá của khách hàng tại TiMi Shop.
            </p>
        </div>

        <span class="badge rounded-pill text-bg-primary px-3 py-2">
            <i class="bi bi-chat-square-text me-1"></i>
            <?= $tongDanhGia ?> đánh giá
        </span>
    </div>

    <!-- Thông báo -->
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= escapeDG($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= escapeDG($_SESSION['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Thống kê -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 review-stat-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Tổng đánh giá</p>
                        <h3 class="fw-bold mb-0"><?= $tongDanhGia ?></h3>
                    </div>
                    <div class="review-stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-chat-square-text"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 review-stat-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Chờ duyệt</p>
                        <h3 class="fw-bold mb-0 text-warning"><?= $choDuyet ?></h3>
                    </div>
                    <div class="review-stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 review-stat-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Điểm trung bình</p>
                        <h3 class="fw-bold mb-0">
                            <?= number_format($diemTrungBinh, 1) ?>
                            <span class="text-warning fs-5">★</span>
                        </h3>
                    </div>
                    <div class="review-stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-star-half"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 review-stat-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Đã ẩn</p>
                        <h3 class="fw-bold mb-0 text-secondary"><?= $daAn ?></h3>
                    </div>
                    <div class="review-stat-icon bg-secondary-subtle text-secondary">
                        <i class="bi bi-eye-slash"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bộ lọc -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="/TiMiShop/index.php" class="row g-3 align-items-end">

                <input type="hidden" name="url" value="QuanLyDanhGia/index">

                <div class="col-12 col-md-4">
                    <label for="trangThai" class="form-label fw-semibold">
                        Lọc theo trạng thái
                    </label>

                    <select name="trangThai" id="trangThai" class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        <option value="cho_duyet" <?= $trangThaiHienTai === 'cho_duyet' ? 'selected' : '' ?>>
                            Chờ duyệt
                        </option>
                        <option value="da_duyet" <?= $trangThaiHienTai === 'da_duyet' ? 'selected' : '' ?>>
                            Đã duyệt
                        </option>
                        <option value="an" <?= $trangThaiHienTai === 'an' ? 'selected' : '' ?>>
                            Đã ẩn
                        </option>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label for="soSao" class="form-label fw-semibold">
                        Lọc theo số sao
                    </label>

                    <select name="soSao" id="soSao" class="form-select">
                        <option value="">Tất cả số sao</option>

                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?= $i ?>" <?= (string)$soSaoHienTai === (string)$i ? 'selected' : '' ?>>
                                <?= $i ?> sao
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="col-12 col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>
                        Lọc
                    </button>

                    <a href="/TiMiShop/index.php?url=QuanLyDanhGia/index" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>
                        Làm mới
                    </a>
                </div>

            </form>
        </div>
    </div>

    <!-- Danh sách đánh giá -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="fw-bold mb-0">Danh sách đánh giá</h5>
                <span class="text-muted small">
                    Có <?= count($danhSach ?? []) ?> kết quả
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Mã</th>
                            <th>Khách hàng</th>
                            <th>Sản phẩm</th>
                            <th>Đánh giá</th>
                            <th>Nội dung</th>
                            <th>Ngày tạo</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($danhSach)): ?>

                        <?php foreach ($danhSach as $dg): ?>
                            <?php
                            $maDG = (int)($dg['maDG'] ?? 0);
                            $status = $dg['trangThai'] ?? '';
                            ?>

                            <tr>
                                <!-- Mã đánh giá -->
                                <td class="ps-3 fw-semibold">
                                    #<?= $maDG ?>
                                </td>

                                <!-- Khách hàng -->
                                <td>
                                    <div class="fw-semibold">
                                        <?= escapeDG($dg['hoTen'] ?? 'Khách hàng') ?>
                                    </div>
                                    <small class="text-muted">
                                        Mã người dùng: <?= (int)($dg['maND'] ?? 0) ?>
                                    </small>
                                </td>

                                <!-- Sản phẩm -->
                                <td style="min-width: 180px;">
                                    <?= escapeDG($dg['tenSP'] ?? 'Sản phẩm đã xóa') ?>
                                </td>

                                <!-- Số sao -->
                                <td>
                                    <div class="text-warning text-nowrap">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="bi <?= $i <= (int)($dg['soSao'] ?? 0) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                                        <?php endfor; ?>
                                    </div>

                                    <small class="text-muted">
                                        <?= (int)($dg['soSao'] ?? 0) ?>/5 sao
                                    </small>
                                </td>

                                <!-- Nội dung -->
                                <td style="min-width: 200px; max-width: 300px;">
                                    <?php if (!empty($dg['noiDung'])): ?>
                                        <div class="review-content">
                                            <?= nl2br(escapeDG($dg['noiDung'])) ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">
                                            Không có nội dung
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Ngày tạo -->
                                <td class="text-nowrap">
                                    <?= !empty($dg['ngayTao'])
                                        ? date('d/m/Y H:i', strtotime($dg['ngayTao']))
                                        : '—' ?>
                                </td>

                                <!-- Trạng thái -->
                                <td>
                                    <?php if ($status === 'cho_duyet'): ?>
                                        <span class="badge text-bg-warning">
                                            <i class="bi bi-hourglass-split me-1"></i>
                                            Chờ duyệt
                                        </span>

                                    <?php elseif ($status === 'da_duyet'): ?>
                                        <span class="badge text-bg-success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Đã duyệt
                                        </span>

                                    <?php elseif ($status === 'an'): ?>
                                        <span class="badge text-bg-secondary">
                                            <i class="bi bi-eye-slash me-1"></i>
                                            Đã ẩn
                                        </span>

                                    <?php else: ?>
                                        <span class="badge text-bg-dark">
                                            Không xác định
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Thao tác -->
                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2">

                                        <?php if ($status === 'cho_duyet'): ?>

                                            <!-- Duyệt đánh giá -->
                                            <form method="POST"
                                                  action="/TiMiShop/index.php?url=QuanLyDanhGia/duyet"
                                                  class="m-0 p-0"
                                                  onsubmit="return confirm('Bạn muốn duyệt đánh giá này?');">

                                                <input type="hidden" name="maDG" value="<?= $maDG ?>">

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-success review-action-btn"
                                                        title="Duyệt đánh giá">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>

                                            <!-- Ẩn đánh giá -->
                                            <form method="POST"
                                                  action="/TiMiShop/index.php?url=QuanLyDanhGia/an"
                                                  class="m-0 p-0"
                                                  onsubmit="return confirm('Bạn muốn ẩn đánh giá này?');">

                                                <input type="hidden" name="maDG" value="<?= $maDG ?>">

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-warning review-action-btn"
                                                        title="Ẩn đánh giá">
                                                    <i class="bi bi-eye-slash"></i>
                                                </button>
                                            </form>

                                        <?php elseif ($status === 'da_duyet'): ?>

                                            <!-- Ẩn đánh giá -->
                                            <form method="POST"
                                                  action="/TiMiShop/index.php?url=QuanLyDanhGia/an"
                                                  class="m-0 p-0"
                                                  onsubmit="return confirm('Bạn muốn ẩn đánh giá này?');">

                                                <input type="hidden" name="maDG" value="<?= $maDG ?>">

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-warning review-action-btn"
                                                        title="Ẩn đánh giá">
                                                    <i class="bi bi-eye-slash"></i>
                                                </button>
                                            </form>

                                        <?php elseif ($status === 'an'): ?>

                                            <!-- Hiện lại đánh giá -->
                                            <form method="POST"
                                                  action="/TiMiShop/index.php?url=QuanLyDanhGia/hienLai"
                                                  class="m-0 p-0"
                                                  onsubmit="return confirm('Bạn muốn hiện lại đánh giá này?');">

                                                <input type="hidden" name="maDG" value="<?= $maDG ?>">

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-primary review-action-btn"
                                                        title="Hiện lại đánh giá">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </form>

                                        <?php endif; ?>

                                        <!-- Xóa đánh giá -->
                                        <form method="POST"
                                              action="/TiMiShop/index.php?url=QuanLyDanhGia/xoa"
                                              class="m-0 p-0"
                                              onsubmit="return confirm('Bạn chắc chắn muốn xóa đánh giá này?');">

                                            <input type="hidden" name="maDG" value="<?= $maDG ?>">

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger review-action-btn"
                                                    title="Xóa đánh giá">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-chat-square-text text-muted review-empty-icon"></i>

                                <p class="fw-semibold mt-3 mb-1">
                                    Chưa có đánh giá nào
                                </p>

                                <p class="text-muted small mb-0">
                                    Đánh giá của khách hàng sẽ hiển thị tại đây.
                                </p>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<style>
    .review-stat-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .review-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08) !important;
    }

    .review-stat-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 23px;
        flex-shrink: 0;
    }

    .review-content {
        overflow-wrap: anywhere;
        line-height: 1.6;
    }

    .review-action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    .review-empty-icon {
        display: inline-block;
        font-size: 42px;
    }

    .table > thead > tr > th {
        white-space: nowrap;
        padding-top: 14px;
        padding-bottom: 14px;
        font-size: 13px;
        color: #475569;
    }

    .table > tbody > tr > td {
        padding-top: 14px;
        padding-bottom: 14px;
    }

    @media (max-width: 768px) {
        .review-stat-icon {
            width: 44px;
            height: 44px;
            font-size: 20px;
        }
    }
</style>

<?php require_once __DIR__ . "/../../layouts/footer.php"; ?>
