<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$danhSach = $danhSach ?? [];
?>
<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<style>
    .banner-list-page {
        padding: 25px;
    }

    .banner-list-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .banner-list-header h3 {
        color: #17365d;
        font-weight: 700;
    }

    .banner-list-header p {
        font-size: 14px;
    }

    .btn-add-banner {
        background: #1769aa;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-add-banner:hover {
        background: #10558d;
        color: white;
        transform: translateY(-2px);
    }

    .banner-list-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 3px 15px rgba(0,0,0,.06);
        overflow: hidden;
        background: white;
    }

    .banner-list-card .card-header {
        background: white;
        padding: 18px 22px;
        border-bottom: 1px solid #edf0f5;
        color: #17365d;
        font-weight: 600;
    }

    .banner-list-card .card-body {
        padding: 20px;
    }

    .banner-table {
        margin-bottom: 0;
        font-size: 14px;
    }

    .banner-table thead th {
        background: #f4f7fb;
        color: #52647a;
        font-weight: 600;
        padding: 15px 12px;
        white-space: nowrap;
        border-bottom: 1px solid #e5eaf0;
    }

    .banner-table tbody td {
        padding: 15px 12px;
        color: #475569;
        vertical-align: middle;
        border-bottom: 1px solid #edf0f5;
    }

    .banner-table tbody tr:hover {
        background: #f8fbff;
    }

    .banner-thumbnail {
        width: 145px;
        height: 70px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid #e5eaf0;
        background: #f8fafc;
    }

    .banner-title {
        color: #263b56;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .banner-description {
        color: #94a3b8;
        font-size: 12px;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .banner-type {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        background: #eaf2ff;
        color: #2563a6;
    }

    .banner-type.normal {
        background: #f1f5f9;
        color: #64748b;
    }

    .banner-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .banner-status.show {
        background: #dcfce7;
        color: #15803d;
    }

    .banner-status.hide {
        background: #f1f5f9;
        color: #64748b;
    }

    .banner-order {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #edf4ff;
        color: #1769aa;
        font-weight: 700;
    }

    .banner-actions {
        display: flex;
        justify-content: center;
        gap: 7px;
    }

    .banner-actions .btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
    }

    .btn-edit-banner {
        background: #fff4d6;
        color: #b77900;
        border: none;
    }

    .btn-edit-banner:hover {
        background: #ffe8a3;
        color: #946200;
    }

    .btn-toggle-banner {
        background: #e0f2fe;
        color: #0369a1;
        border: none;
    }

    .btn-toggle-banner:hover {
        background: #bae6fd;
        color: #075985;
    }

    .btn-delete-banner {
        background: #fee2e2;
        color: #dc2626;
        border: none;
    }

    .btn-delete-banner:hover {
        background: #fecaca;
        color: #b91c1c;
    }

    .banner-empty {
        padding: 55px 20px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .banner-empty i {
        font-size: 45px;
        display: block;
        margin-bottom: 12px;
        color: #cbd5e1;
    }

    @media (max-width: 768px) {
        .banner-list-page {
            padding: 15px;
        }

        .banner-list-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .banner-thumbnail {
            width: 110px;
            height: 60px;
        }
    }
</style>

<div class="container-fluid banner-list-page">

    <div class="banner-list-header">
        <div>
            <h3 class="mb-1">Quản lý banner</h3>
            <p class="text-muted mb-0">
                Quản lý hình ảnh hiển thị trên trang chủ TiMi Shop
            </p>
        </div>

        <a href="/TiMiShop/index.php?url=Banner/them"
           class="btn-add-banner">
            <i class="bi bi-plus-lg me-1"></i>
            Thêm banner
        </a>
    </div>

    <div class="card banner-list-card">

        <div class="card-header">
            <i class="bi bi-images me-2"></i>
            Danh sách banner
            <span class="text-muted fw-normal ms-1">
                (<?= count($danhSach) ?> banner)
            </span>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table banner-table align-middle">

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Hình ảnh</th>
                            <th>Thông tin banner</th>
                            <th>Loại</th>
                            <th class="text-center">Thứ tự</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($danhSach)): ?>

                            <?php foreach ($danhSach as $index => $banner): ?>

                                <tr>
                                    <td>
                                        <?= $index + 1 ?>
                                    </td>

                                    <td>
                                        <img
                                            src="/TiMiShop/<?= htmlspecialchars($banner["hinhAnh"]) ?>"
                                            alt="Banner"
                                            class="banner-thumbnail"
                                        >
                                    </td>

                                    <td>
                                        <div class="banner-title">
                                            <?= htmlspecialchars($banner["tieuDe"] ?? "") ?>
                                        </div>

                                        <div class="banner-description"
                                             title="<?= htmlspecialchars($banner["moTa"] ?? "") ?>">
                                            <?= htmlspecialchars($banner["moTa"] ?? "") ?>
                                        </div>
                                    </td>

                                    <td>
                                        <?php if ($banner["loai"] === "slide"): ?>
                                            <span class="banner-type">
                                                <i class="bi bi-images me-1"></i>
                                                Slide
                                            </span>
                                        <?php else: ?>
                                            <span class="banner-type normal">
                                                Banner
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <span class="banner-order">
                                            <?= (int) $banner["thuTu"] ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <?php if ($banner["trangThai"] === "hien"): ?>
                                            <span class="banner-status show">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Đang hiện
                                            </span>
                                        <?php else: ?>
                                            <span class="banner-status hide">
                                                <i class="bi bi-eye-slash me-1"></i>
                                                Đang ẩn
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="banner-actions">

                                            <a href="/TiMiShop/index.php?url=Banner/sua/<?= (int) $banner["maBanner"] ?>"
                                               class="btn btn-edit-banner"
                                               title="Sửa banner">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <a href="/TiMiShop/index.php?url=Banner/doiTrangThai/<?= (int) $banner["maBanner"] ?>"
                                               class="btn btn-toggle-banner"
                                               title="<?= $banner["trangThai"] === "hien" ? "Ẩn banner" : "Hiện banner" ?>">
                                                <i class="bi <?= $banner["trangThai"] === "hien" ? "bi-eye-slash" : "bi-eye" ?>"></i>
                                            </a>

                                            <a href="/TiMiShop/index.php?url=Banner/xoa/<?= (int) $banner["maBanner"] ?>"
                                               class="btn btn-delete-banner"
                                               title="Xóa banner"
                                               onclick="return confirm('Bạn có chắc chắn muốn xóa banner này không?')">
                                                <i class="bi bi-trash"></i>
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="banner-empty">
                                    <i class="bi bi-images"></i>
                                    <h6 class="fw-semibold text-secondary">
                                        Chưa có banner nào
                                    </h6>
                                    <p class="mb-3">
                                        Hãy thêm banner để quảng bá sản phẩm trên trang chủ.
                                    </p>

                                    <a href="/TiMiShop/index.php?url=Banner/them"
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-lg me-1"></i>
                                        Thêm banner ngay
                                    </a>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
