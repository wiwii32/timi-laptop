
<?php
$baiViet = $baiViet ?? [];
require_once __DIR__ . "/../layouts/header.php";
?>

<style>
    .baiviet-edit {
        padding-bottom: 30px;
    }

    .baiviet-edit .page-title {
        font-size: 25px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .baiviet-edit .page-description {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 0;
    }

    .baiviet-edit .form-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .baiviet-edit .form-card .card-body {
        padding: 28px;
    }

    .baiviet-edit .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 22px;
        padding-bottom: 13px;
        border-bottom: 1px solid #edf0f4;
    }

    .baiviet-edit .form-label {
        color: #334155;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .baiviet-edit .form-control,
    .baiviet-edit .form-select {
        border: 1px solid #dce3ec;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 14px;
    }

    .baiviet-edit .form-control:focus,
    .baiviet-edit .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13,110,253,.1);
    }

    .baiviet-edit textarea {
        resize: vertical;
    }

    .baiviet-edit .form-text {
        color: #94a3b8;
        font-size: 12px;
    }

    .baiviet-edit .image-preview {
        margin-bottom: 15px;
    }

    .baiviet-edit #preview {
        width: 190px;
        height: 125px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid #e2e8f0;
    }

    .baiviet-edit .form-actions {
        border-top: 1px solid #edf0f4;
        padding-top: 22px;
        margin-top: 25px;
    }

    .baiviet-edit .btn {
        border-radius: 8px;
        padding: 10px 19px;
        font-size: 14px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .baiviet-edit .form-card .card-body {
            padding: 18px;
        }
    }
</style>

<div class="container-fluid py-4 baiviet-edit">

    <div class="mb-4">
        <h1 class="page-title">Cập nhật bài viết</h1>
        <p class="page-description">
            Chỉnh sửa thông tin bài viết trên TiMi Shop
        </p>
    </div>

    <div class="form-card">
        <div class="card-body">

            <h5 class="section-title">
                <i class="bi bi-pencil-square me-2 text-primary"></i>
                Thông tin bài viết
            </h5>

            <form action="/TiMiShop/index.php?url=BaiViet/capNhat/<?= (int)$baiViet['maBV'] ?>"
                  method="POST"
                  enctype="multipart/form-data">

                <div class="mb-4">
                    <label class="form-label">
                        Tiêu đề bài viết <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="tieuDe"
                           class="form-control"
                           value="<?= htmlspecialchars($baiViet['tieuDe'] ?? '') ?>"
                           placeholder="Nhập tiêu đề bài viết..."
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Mô tả ngắn</label>

                    <textarea name="moTaNgan"
                              class="form-control"
                              rows="3"
                              placeholder="Nhập mô tả ngắn..."><?= htmlspecialchars($baiViet['moTaNgan'] ?? '') ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Nội dung bài viết <span class="text-danger">*</span>
                    </label>

                    <textarea name="noiDung"
                              class="form-control"
                              rows="10"
                              placeholder="Nhập nội dung bài viết..."
                              required><?= htmlspecialchars($baiViet['noiDung'] ?? '') ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Ảnh đại diện hiện tại</label>

                    <div class="image-preview">
                        <?php if (!empty($baiViet['hinhAnh'])): ?>
                            <img id="preview"
                                 src="/TiMiShop/<?= htmlspecialchars($baiViet['hinhAnh']) ?>">
                        <?php else: ?>
                            <img id="preview" src="" style="display:none;">
                            <span id="khongCoAnh" class="text-muted">
                                Chưa có ảnh đại diện
                            </span>
                        <?php endif; ?>
                    </div>

                    <label class="form-label">
                        Chọn ảnh mới (nếu muốn thay đổi)
                    </label>

                    <input type="file"
                           name="hinhAnh"
                           id="hinhAnh"
                           class="form-control"
                           accept="image/*">

                    <div class="form-text">
                        Nếu không chọn ảnh mới, ảnh hiện tại sẽ được giữ nguyên.
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Loại bài viết</label>

                        <select name="loai" class="form-select" required>
                            <option value="bai_viet"
                                <?= ($baiViet['loai'] ?? '') == 'bai_viet' ? 'selected' : '' ?>>
                                Bài viết
                            </option>

                            <option value="tin_tuc"
                                <?= ($baiViet['loai'] ?? '') == 'tin_tuc' ? 'selected' : '' ?>>
                                Tin tức
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái</label>

                        <select name="trangThai" class="form-select" required>
                            <option value="hien"
                                <?= ($baiViet['trangThai'] ?? '') == 'hien' ? 'selected' : '' ?>>
                                Hiển thị
                            </option>

                            <option value="an"
                                <?= ($baiViet['trangThai'] ?? '') == 'an' ? 'selected' : '' ?>>
                                Ẩn
                            </option>
                        </select>
                    </div>
                </div>

                <div class="form-actions d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Cập nhật bài viết
                    </button>

                    <a href="/TiMiShop/index.php?url=BaiViet/index"
                       class="btn btn-light border">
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
    const preview = document.getElementById("preview");
    const khongCoAnh = document.getElementById("khongCoAnh");

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";

        if (khongCoAnh) {
            khongCoAnh.style.display = "none";
        }
    }
});
</script>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
