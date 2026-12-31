<?php

$danhSach = $danhSach ?? [];
?>

<style>
    .blog-page {
        background: #f5f7fb;
        min-height: 600px;
        padding: 45px 0 65px;
    }

    .blog-container {
        max-width: 1200px;
        margin: auto;
        padding: 0 15px;
    }

    .blog-heading {
        text-align: center;
        margin-bottom: 38px;
    }

    .blog-heading h1 {
        font-size: 32px;
        font-weight: 700;
        color: #172554;
        margin-bottom: 10px;
    }

    .blog-heading p {
        color: #64748b;
        margin: 0;
    }

    .blog-card {
        height: 100%;
        background: #fff;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #e8edf5;
        transition: .25s;
    }

    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,.08);
    }

    .blog-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
        background: #eef2f7;
    }

    .blog-image-placeholder {
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf0f8;
        color: #94a3b8;
        font-size: 45px;
    }

    .blog-content {
        padding: 22px;
    }

    .blog-type {
        display: inline-block;
        background: #e8f1ff;
        color: #2563eb;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .blog-title {
        font-size: 19px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 12px;
        line-height: 1.5;
    }

    .blog-description {
        color: #64748b;
        font-size: 14px;
        line-height: 1.7;
        min-height: 48px;
        margin-bottom: 18px;
    }

    .blog-date {
        font-size: 13px;
        color: #94a3b8;
        margin-bottom: 16px;
    }

    .blog-button {
        display: inline-block;
        text-decoration: none;
        background: #2563eb;
        color: white;
        padding: 9px 18px;
        border-radius: 7px;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .blog-button:hover {
        background: #1d4ed8;
        color: white;
    }

    .blog-empty {
        text-align: center;
        padding: 65px 20px;
        background: white;
        border-radius: 14px;
        color: #64748b;
    }

    .blog-empty i {
        font-size: 45px;
        color: #94a3b8;
        display: block;
        margin-bottom: 15px;
    }
</style>

<div class="blog-page">
    <div class="blog-container">

        <div class="blog-heading">
            <h1>Blog & Tin tức</h1>
            <p>Cập nhật những bài viết và thông tin mới nhất từ TiMi Shop</p>
        </div>

        <?php if (!empty($danhSach)): ?>

            <div class="row g-4">

                <?php foreach ($danhSach as $baiViet): ?>

                    <div class="col-md-6 col-lg-4">

                        <div class="blog-card">

                            <?php if (!empty($baiViet["hinhAnh"])): ?>

                                <img
                                    src="/TiMiShop/<?= htmlspecialchars($baiViet["hinhAnh"]) ?>"
                                    class="blog-image"
                                    alt="<?= htmlspecialchars($baiViet["tieuDe"]) ?>"
                                >

                            <?php else: ?>

                                <div class="blog-image-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>

                            <?php endif; ?>

                            <div class="blog-content">

                                <span class="blog-type">
                                    <?= $baiViet["loai"] == "tin_tuc" ? "Tin tức" : "Bài viết" ?>
                                </span>

                                <h5 class="blog-title">
                                    <?= htmlspecialchars($baiViet["tieuDe"]) ?>
                                </h5>

                                <p class="blog-description">
                                    <?= htmlspecialchars($baiViet["moTaNgan"] ?? "") ?>
                                </p>

                                <div class="blog-date">
                                    <i class="bi bi-calendar3"></i>
                                    <?= date("d/m/Y", strtotime($baiViet["ngayTao"])) ?>
                                </div>

                                <a
                                    href="/TiMiShop/index.php?url=Blog/chiTiet/<?= (int)$baiViet["maBV"] ?>"
                                    class="blog-button"
                                >
                                    Đọc tiếp
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="blog-empty">
                <i class="bi bi-journal-text"></i>
                <h5>Chưa có bài viết nào</h5>
                <p>Hiện tại TiMi Shop chưa có bài viết hoặc tin tức được đăng.</p>
            </div>

        <?php endif; ?>

    </div>
</div>

