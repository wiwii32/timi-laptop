<?php

$baiViet = $baiViet ?? [];
?>

<style>
    .blog-detail-page {
        background: #f5f7fb;
        min-height: 600px;
        padding: 45px 15px 65px;
    }

    .blog-detail-container {
        max-width: 900px;
        margin: auto;
    }

    .blog-breadcrumb {
        margin-bottom: 25px;
        font-size: 14px;
        color: #64748b;
    }

    .blog-breadcrumb a {
        color: #2563eb;
        text-decoration: none;
    }

    .blog-detail-card {
        background: white;
        padding: 35px;
        border-radius: 14px;
        box-shadow: 0 5px 20px rgba(0,0,0,.04);
    }

    .blog-detail-type {
        display: inline-block;
        background: #e8f1ff;
        color: #2563eb;
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .blog-detail-title {
        color: #172554;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.4;
        margin-bottom: 15px;
    }

    .blog-detail-date {
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .blog-detail-image {
        width: 100%;
        max-height: 480px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .blog-detail-description {
        color: #475569;
        font-size: 17px;
        font-weight: 500;
        line-height: 1.8;
        padding: 15px 20px;
        background: #f8fafc;
        border-left: 4px solid #2563eb;
        border-radius: 5px;
        margin-bottom: 25px;
    }

    .blog-detail-content {
        color: #334155;
        font-size: 16px;
        line-height: 1.9;
        overflow-wrap: anywhere;
    }

    .blog-detail-content img {
        max-width: 100%;
        height: auto;
    }

    .blog-back {
        display: inline-block;
        margin-top: 30px;
        text-decoration: none;
        color: #2563eb;
        font-weight: 600;
    }

    .blog-back:hover {
        color: #1d4ed8;
    }

    @media (max-width: 576px) {
        .blog-detail-card {
            padding: 22px 18px;
        }

        .blog-detail-title {
            font-size: 23px;
        }
    }
</style>

<div class="blog-detail-page">

    <div class="blog-detail-container">

        <div class="blog-breadcrumb">
            <a href="/TiMiShop/index.php?url=KhachHang/index">
                Trang chủ
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <a href="/TiMiShop/index.php?url=Blog/index">
                Blog & Tin tức
            </a>

            <i class="bi bi-chevron-right mx-2"></i>

            <span>Chi tiết bài viết</span>
        </div>

        <div class="blog-detail-card">

            <span class="blog-detail-type">
                <?= $baiViet["loai"] == "tin_tuc" ? "Tin tức" : "Bài viết" ?>
            </span>

            <h1 class="blog-detail-title">
                <?= htmlspecialchars($baiViet["tieuDe"]) ?>
            </h1>

            <div class="blog-detail-date">
                <i class="bi bi-calendar3"></i>
                Ngày đăng:
                <?= date("d/m/Y", strtotime($baiViet["ngayTao"])) ?>
            </div>

            <?php if (!empty($baiViet["hinhAnh"])): ?>

                <img
                    src="/TiMiShop/<?= htmlspecialchars($baiViet["hinhAnh"]) ?>"
                    class="blog-detail-image"
                    alt="<?= htmlspecialchars($baiViet["tieuDe"]) ?>"
                >

            <?php endif; ?>

            <?php if (!empty($baiViet["moTaNgan"])): ?>

                <div class="blog-detail-description">
                    <?= htmlspecialchars($baiViet["moTaNgan"]) ?>
                </div>

            <?php endif; ?>

            <div class="blog-detail-content">
                <?= nl2br(htmlspecialchars($baiViet["noiDung"])) ?>
            </div>

            <a
                href="/TiMiShop/index.php?url=Blog/index"
                class="blog-back"
            >
                <i class="bi bi-arrow-left"></i>
                Quay lại Blog & Tin tức
            </a>

        </div>

    </div>

</div>

