<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$danhSach = $danhSach ?? [];
?>

<style>
    body {
        background: #f5f7fc;
    }

    .wishlist-container {
        padding-top: 35px;
        padding-bottom: 50px;
        min-height: 600px;
    }

    /* Tiêu đề */
    .wishlist-title {
        font-size: 25px;
        font-weight: 700;
        color: #202124;
        margin-bottom: 5px;
    }

    .wishlist-description {
        color: #777;
        font-size: 14px;
    }

    .wishlist-count {
        color: #0e045e;
        font-weight: 600;
        font-size: 14px;
    }

    /* Danh sách */
    .wishlist-list {
        background: white;
        border-radius: 12px;
        padding: 5px 22px;
        box-shadow: 0 2px 10px rgba(0,0,0,.05);
    }

    .wishlist-item {
        display: flex;
        align-items: center;
        gap: 22px;
        padding: 22px 5px;
        border-bottom: 1px solid #edf0f4;
    }

    .wishlist-item:last-child {
        border-bottom: none;
    }

    /* Ảnh */
    .wishlist-image-wrapper {
        width: 115px;
        height: 115px;
        min-width: 115px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 1px solid #f0f0f0;
        border-radius: 10px;
        padding: 8px;
    }

    .wishlist-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    /* Thông tin */
    .wishlist-info {
        flex: 1;
        min-width: 0;
    }

    .wishlist-product-name {
        color: #222;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .wishlist-status {
        color: #888;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .wishlist-status i {
        color: #dc3545;
    }

    .wishlist-price {
        color: #dc3545;
        font-size: 19px;
        font-weight: 700;
    }

    .wishlist-old-price {
        color: #999;
        font-size: 13px;
        text-decoration: line-through;
        margin-left: 7px;
    }

    /* Nút thao tác */
    .wishlist-actions {
        display: flex;
        flex-direction: column;
        gap: 9px;
        width: 145px;
        min-width: 145px;
    }

    .btn-wishlist-detail {
        background: #0e045e;
        color: white;
        border: 1px solid #0e045e;
        border-radius: 7px;
        padding: 9px 12px;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        transition: .2s;
    }

    .btn-wishlist-detail:hover {
        background: #21158a;
        border-color: #21158a;
        color: white;
    }

    .btn-wishlist-remove {
        background: white;
        color: #dc3545;
        border: 1px solid #dc3545;
        border-radius: 7px;
        padding: 9px 12px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-wishlist-remove:hover {
        background: #dc3545;
        color: white;
    }

    /* Danh sách trống */
    .wishlist-empty {
        background: white;
        border-radius: 12px;
        padding: 65px 20px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,.05);
    }

    .wishlist-empty-icon {
        font-size: 65px;
        color: #c5c9d2;
    }

    .wishlist-empty h4 {
        font-size: 20px;
        font-weight: 700;
        margin-top: 15px;
    }

    .btn-wishlist-shopping {
        display: inline-block;
        background: #0e045e;
        color: white;
        border-radius: 7px;
        padding: 10px 22px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        margin-top: 12px;
    }

    .btn-wishlist-shopping:hover {
        background: #21158a;
        color: white;
    }

    /* Responsive điện thoại */
    @media (max-width: 768px) {
        .wishlist-list {
            padding: 5px 13px;
        }

        .wishlist-item {
            flex-wrap: wrap;
            gap: 13px;
            padding: 18px 0;
        }

        .wishlist-image-wrapper {
            width: 90px;
            height: 90px;
            min-width: 90px;
        }

        .wishlist-info {
            flex: 1;
        }

        .wishlist-product-name {
            font-size: 14px;
        }

        .wishlist-price {
            font-size: 16px;
        }

        .wishlist-actions {
            width: 100%;
            min-width: 100%;
            flex-direction: row;
        }

        .wishlist-actions > * {
            flex: 1;
        }

        .btn-wishlist-detail,
        .btn-wishlist-remove {
            font-size: 12px;
            padding: 9px 5px;
        }
    }
</style>

<div class="container wishlist-container">

    <!-- Tiêu đề -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h2 class="wishlist-title">
                <i class="bi bi-heart-fill text-danger me-2"></i>
                Sản phẩm yêu thích
            </h2>

            <div class="wishlist-description">
                Những sản phẩm bạn đã lưu vào danh sách yêu thích
            </div>
        </div>

        <div class="wishlist-count">
            <i class="bi bi-heart me-1"></i>
            <?= count($danhSach) ?> sản phẩm
        </div>

    </div>

    <?php if (empty($danhSach)): ?>

        <!-- Danh sách trống -->
        <div class="wishlist-empty">

            <div class="wishlist-empty-icon">
                <i class="bi bi-heart"></i>
            </div>

            <h4>Danh sách yêu thích đang trống</h4>

            <p class="text-muted mb-2">
                Bạn chưa thêm sản phẩm nào vào danh sách yêu thích.
            </p>

            <a href="/TiMiShop/index.php?url=KhachHang/index"
               class="btn-wishlist-shopping">
                <i class="bi bi-bag me-1"></i>
                Khám phá sản phẩm
            </a>

        </div>

    <?php else: ?>

        <!-- Danh sách sản phẩm -->
        <div class="wishlist-list">

            <?php foreach ($danhSach as $sp): ?>

                <?php
                $gia = (float) ($sp["gia"] ?? 0);
                $giaGiam = (float) ($sp["giaGiam"] ?? 0);

                $giaHienThi = ($giaGiam > 0 && $giaGiam < $gia)
                    ? $giaGiam
                    : $gia;
                ?>

                <div class="wishlist-item">

                    <!-- Ảnh sản phẩm -->
                    <div class="wishlist-image-wrapper">

                        <?php if (!empty($sp["hinhAnh"])): ?>

                            <img
                                src="/TiMiShop/<?= htmlspecialchars($sp["hinhAnh"]) ?>"
                                class="wishlist-image"
                                alt="<?= htmlspecialchars($sp["tenSP"] ?? "Sản phẩm") ?>"
                            >

                        <?php else: ?>

                            <i class="bi bi-image fs-2 text-muted"></i>

                        <?php endif; ?>

                    </div>

                    <!-- Thông tin sản phẩm -->
                    <div class="wishlist-info">

                        <div class="wishlist-product-name">
                            <?= htmlspecialchars($sp["tenSP"] ?? "") ?>
                        </div>

                        <div class="wishlist-status">
                            <i class="bi bi-heart-fill me-1"></i>
                            Đã thêm vào danh sách yêu thích
                        </div>

                        <div>
                            <span class="wishlist-price">
                                <?= number_format($giaHienThi, 0, ",", ".") ?>đ
                            </span>

                            <?php if ($giaGiam > 0 && $giaGiam < $gia): ?>

                                <span class="wishlist-old-price">
                                    <?= number_format($gia, 0, ",", ".") ?>đ
                                </span>

                            <?php endif; ?>
                        </div>

                    </div>

                    <!-- Nút thao tác -->
                    <div class="wishlist-actions">

                        <a href="/TiMiShop/index.php?url=KhachHang/chiTiet/<?= (int)$sp["maSP"] ?>"
                           class="btn-wishlist-detail">

                            <i class="bi bi-eye me-1"></i>
                            Xem chi tiết

                        </a>

                        <form action="/TiMiShop/index.php?url=YeuThich/xoa"
                              method="POST"
                              onsubmit="return confirm('Bạn có chắc muốn bỏ yêu thích sản phẩm này?');">

                            <input type="hidden"
                                   name="maSP"
                                   value="<?= (int)$sp["maSP"] ?>">

                            <button type="submit"
                                    class="btn-wishlist-remove w-100">

                                <i class="bi bi-heartbreak me-1"></i>
                                Bỏ yêu thích

                            </button>

                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

