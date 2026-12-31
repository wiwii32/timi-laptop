
<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<style>
    .baiviet-create {
        padding-bottom: 30px;
    }

    .baiviet-create .page-title {
        font-size: 25px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .baiviet-create .page-description {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 0;
    }

    .baiviet-create .form-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .baiviet-create .form-card .card-body {
        padding: 28px;
    }

    .baiviet-create .form-label {
        color: #334155;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .baiviet-create .form-control,
    .baiviet-create .form-select {
        border: 1px solid #dce3ec;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 14px;
    }

    .baiviet-create .form-control:focus,
    .baiviet-create .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13,110,253,.1);
    }

    .baiviet-create textarea {
        resize: vertical;
    }

    .baiviet-create .form-text {
        color: #94a3b8;
        font-size: 12px;
    }

    .baiviet-create .preview-box {
        margin-top: 12px;
    }

    .baiviet-create #preview {
        width: 190px;
        height: 125px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid #e2e8f0;
    }

    .baiviet-create .form-actions {
        border-top: 1px solid #edf0f4;
        padding-top: 22px;
        margin-top: 25px;
    }

    .baiviet-create .btn {
        border-radius: 8px;
        padding: 10px 19px;
        font-size: 14px;
        font-weight: 600;
    }

    .baiviet-create .btn-primary {
        background: #0d6efd;
        border-color: #0d6efd;
    }

    .baiviet-create .btn-primary:hover {
        background: #0b5ed7;
    }

    .baiviet-create .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 22px;
        padding-bottom: 13px;
        border-bottom: 1px solid #edf0f4;
    }

    @media (max-width: 768px) {
        .baiviet-create .form-card .card-body {
            padding: 18px;
        }
    }
</style>

<div class="container-fluid py-4 baiviet-create">

    <div class="mb-4">
        <h1 class="page-title">Thêm bài viết</h1>
        <p class="page-description">
            Tạo bài viết hoặc tin tức mới cho TiMi Shop
        </p>
    </div>

    <div class="form-card">
        <div class="card-body">

            <h5 class="section-title">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                Thông tin bài viết
            </h5>

            <form action="/TiMiShop/index.php?url=BaiViet/luu"
                  method="POST"
                  enctype="multipart/form-data">

                <div class="mb-4">
                    <label class="form-label">Tiêu đề bài viết <span class="text-danger">*</span></label>
                    <input type="text"
                           name="tieuDe"
                           class="form-control"
                           placeholder="Nhập tiêu đề bài viết..."
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Mô tả ngắn</label>
                    <textarea name="moTaNgan"
                              class="form-control"
                              rows="3"
                              placeholder="Nhập mô tả ngắn cho bài viết..."></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Nội dung bài viết <span class="text-danger">*</span></label>
                    <textarea name="noiDung"
                              class="form-control"
                              rows="10"
                              placeholder="Nhập nội dung bài viết..."
                              required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Ảnh đại diện</label>
                    <input type="file"
                           name="hinhAnh"
                           class="form-control"
                           accept="image/*"
                           id="hinhAnh">

                    <div class="form-text">
                        Chọn hình ảnh đại diện cho bài viết.
                    </div>

                    <div class="preview-box">
                        <img id="preview" src="" style="display:none;">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Loại bài viết</label>
                        <select name="loai" class="form-select" required>
                            <option value="bai_viet">Bài viết</option>
                            <option value="tin_tuc">Tin tức</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="trangThai" class="form-select">
                            <option value="hien">Hiển thị</option>
                            <option value="an">Ẩn</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Lưu bài viết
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

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";
    } else {
        preview.src = "";
        preview.style.display = "none";
    }
});
</script>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
