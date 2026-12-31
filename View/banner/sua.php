<?php
$banner = $banner ?? [];
?>
<?php require_once __DIR__ . "/../layouts/header.php"; ?>
<style>
    .banner-edit-page {
        padding: 25px;
    }

    .banner-edit-header h3 {
        color: #17365d;
        font-weight: 700;
    }

    .banner-edit-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 3px 15px rgba(0,0,0,.06);
        overflow: hidden;
    }

    .banner-edit-card .card-body {
        padding: 28px;
    }

    .banner-edit-card .form-label {
        color: #344b65;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .banner-edit-card .form-control,
    .banner-edit-card .form-select {
        border: 1px solid #dce3ec;
        border-radius: 8px;
        padding: 10px 13px;
        font-size: 14px;
    }

    .banner-edit-card .form-control:focus,
    .banner-edit-card .form-select:focus {
        border-color: #5b9bd5;
        box-shadow: 0 0 0 3px rgba(23,105,170,.1);
    }

    .banner-image-box {
        display: inline-block;
        padding: 8px;
        border: 1px solid #e5eaf0;
        border-radius: 12px;
        background: #f8fafc;
    }

    .banner-image-preview {
        display: block;
        width: 100%;
        max-width: 420px;
        height: 170px;
        object-fit: cover;
        border-radius: 8px;
    }

    .banner-image-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .banner-image-section {
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #edf0f5;
        border-radius: 10px;
    }

    .banner-help-text {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 8px;
    }

    .banner-edit-actions {
        border-top: 1px solid #edf0f5;
        padding-top: 22px;
        margin-top: 25px;
    }

    .btn-update-banner {
        background: #1769aa;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn-update-banner:hover {
        background: #10558d;
        color: white;
    }

    .btn-back-banner {
        background: #eef2f7;
        color: #475569;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        text-decoration: none;
    }

    .btn-back-banner:hover {
        background: #e2e8f0;
        color: #334155;
    }

    @media (max-width: 768px) {
        .banner-edit-page {
            padding: 15px;
        }

        .banner-edit-card .card-body {
            padding: 18px;
        }

        .banner-image-preview {
            height: 140px;
        }
    }
</style>

<div class="container-fluid banner-edit-page">

    <div class="banner-edit-header mb-4">
        <h3 class="mb-1">Cập nhật banner</h3>
        <p class="text-muted mb-0">
            Chỉnh sửa hình ảnh và thông tin banner trên TiMi Shop
        </p>
    </div>

    <div class="card banner-edit-card">
        <div class="card-body">

            <form action="/TiMiShop/index.php?url=Banner/capNhat/<?= (int) $banner["maBanner"] ?>"
                  method="POST"
                  enctype="multipart/form-data">

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-type me-1"></i>
                        Tiêu đề
                    </label>

                    <input type="text"
                           name="tieuDe"
                           class="form-control"
                           placeholder="Nhập tiêu đề banner..."
                           value="<?= htmlspecialchars($banner["tieuDe"] ?? "") ?>">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-card-text me-1"></i>
                        Mô tả
                    </label>

                    <textarea name="moTa"
                              class="form-control"
                              rows="3"
                              placeholder="Nhập mô tả banner..."><?= htmlspecialchars($banner["moTa"] ?? "") ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-image me-1"></i>
                        Hình ảnh banner
                    </label>

                    <div class="banner-image-section">

                        <p class="banner-image-label fw-semibold">
                            Ảnh hiện tại / ảnh xem trước
                        </p>

                        <div class="banner-image-box">
                            <img id="anhXemTruoc"
                                 src="/TiMiShop/<?= htmlspecialchars($banner["hinhAnh"] ?? "") ?>"
                                 alt="Banner hiện tại"
                                 class="banner-image-preview">
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-semibold">
                                Chọn ảnh mới
                            </label>

                            <input type="file"
                                   name="hinhAnh"
                                   id="hinhAnh"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">

                            <p class="banner-help-text mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                Không chọn ảnh mới thì hệ thống sẽ giữ ảnh hiện tại.
                                Hỗ trợ JPG, JPEG, PNG và WEBP.
                            </p>
                        </div>

                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-link-45deg me-1"></i>
                        Liên kết
                    </label>

                    <input type="text"
                           name="lienKet"
                           class="form-control"
                           placeholder="Ví dụ: /TiMiShop/index.php?url=SanPham/index"
                           value="<?= htmlspecialchars($banner["lienKet"] ?? "") ?>">
                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Loại banner
                        </label>

                        <select name="loai" class="form-select">
                            <option value="slide"
                                <?= ($banner["loai"] ?? "") === "slide" ? "selected" : "" ?>>
                                Slide trang chủ
                            </option>

                            <option value="banner"
                                <?= ($banner["loai"] ?? "") === "banner" ? "selected" : "" ?>>
                                Banner thông thường
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Thứ tự hiển thị
                        </label>

                        <input type="number"
                               name="thuTu"
                               class="form-control"
                               value="<?= (int) ($banner["thuTu"] ?? 0) ?>"
                               min="0">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Trạng thái
                        </label>

                        <select name="trangThai" class="form-select">
                            <option value="hien"
                                <?= ($banner["trangThai"] ?? "") === "hien" ? "selected" : "" ?>>
                                Hiển thị
                            </option>

                            <option value="an"
                                <?= ($banner["trangThai"] ?? "") === "an" ? "selected" : "" ?>>
                                Ẩn
                            </option>
                        </select>
                    </div>

                </div>

                <div class="d-flex gap-2 banner-edit-actions">

                    <button type="submit" class="btn-update-banner">
                        <i class="bi bi-save me-1"></i>
                        Cập nhật
                    </button>

                    <a href="/TiMiShop/index.php?url=Banner/index"
                       class="btn-back-banner">
                        <i class="bi bi-arrow-left me-1"></i>
                        Quay lại
                    </a>

                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.getElementById("hinhAnh").addEventListener("change", function () {
    const file = this.files[0];

    if (file) {
        const anhXemTruoc = document.getElementById("anhXemTruoc");
        anhXemTruoc.src = URL.createObjectURL(file);
    }
});
</script>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>