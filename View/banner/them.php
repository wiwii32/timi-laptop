<?php require_once __DIR__ . "/../layouts/header.php"; ?>
<style>
    .banner-form-page {
        padding: 25px;
    }

    .banner-form-header {
        margin-bottom: 25px;
    }

    .banner-form-header h3 {
        color: #17365d;
        font-weight: 700;
    }

    .banner-form-card {
        background: #fff;
        border: none;
        border-radius: 14px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .banner-form-card .card-header {
        background: #fff;
        border-bottom: 1px solid #edf0f5;
        padding: 20px 25px;
        font-weight: 600;
        color: #17365d;
    }

    .banner-form-card .card-body {
        padding: 28px;
    }

    .banner-form-page .form-label {
        color: #344767;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .banner-form-page .form-control,
    .banner-form-page .form-select {
        border: 1px solid #dce2ea;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 14px;
    }

    .banner-form-page .form-control:focus,
    .banner-form-page .form-select:focus {
        border-color: #3978c5;
        box-shadow: 0 0 0 3px rgba(57, 120, 197, 0.12);
    }

    .banner-form-page textarea {
        resize: vertical;
    }

    .banner-image-preview {
        width: 100%;
        max-width: 500px;
        height: 190px;
        border: 2px dashed #cbd5e1;
        border-radius: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        background: #f8fafc;
        margin-top: 12px;
    }

    .banner-image-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: none;
    }

    .banner-image-placeholder {
        text-align: center;
        color: #94a3b8;
    }

    .banner-image-placeholder i {
        font-size: 38px;
        display: block;
        margin-bottom: 8px;
    }

    .banner-form-actions {
        border-top: 1px solid #edf0f5;
        padding-top: 22px;
        margin-top: 25px;
    }

    .btn-banner-save {
        background: #1769aa;
        color: white;
        border: none;
        padding: 10px 23px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-banner-save:hover {
        background: #10558d;
        color: white;
    }

    .btn-banner-back {
        background: #edf1f5;
        color: #344767;
        padding: 10px 23px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-banner-back:hover {
        background: #dfe5ec;
        color: #17365d;
    }

    .banner-form-note {
        font-size: 12px;
        color: #8392a5;
        margin-top: 6px;
    }

    @media (max-width: 768px) {
        .banner-form-page {
            padding: 15px;
        }

        .banner-form-card .card-body {
            padding: 18px;
        }
    }
</style>

<div class="container-fluid banner-form-page">

    <div class="banner-form-header">
        <h3>Thêm banner</h3>
        <p class="text-muted mb-0">
            Thêm hình ảnh quảng bá hiển thị trên trang chủ TiMi Shop
        </p>
    </div>

    <div class="card banner-form-card">

        <div class="card-header">
            <i class="bi bi-images me-2"></i>
            Thông tin banner
        </div>

        <div class="card-body">

            <form action="/TiMiShop/index.php?url=Banner/luu"
                  method="POST"
                  enctype="multipart/form-data">

                <div class="mb-4">
                    <label class="form-label">Tiêu đề banner</label>
                    <input type="text"
                           name="tieuDe"
                           class="form-control"
                           placeholder="Nhập tiêu đề banner">
                </div>

                <div class="mb-4">
                    <label class="form-label">Mô tả</label>
                    <textarea name="moTa"
                              class="form-control"
                              rows="3"
                              placeholder="Nhập nội dung mô tả banner"></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Hình ảnh banner <span class="text-danger">*</span></label>

                    <input type="file"
                           name="hinhAnh"
                           id="hinhAnh"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp"
                           required>

                    <div class="banner-form-note">
                        <i class="bi bi-info-circle me-1"></i>
                        Hỗ trợ JPG, JPEG, PNG, WEBP.
                    </div>

                    <div class="banner-image-preview">
                        <div class="banner-image-placeholder" id="placeholder">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <span>Ảnh xem trước sẽ hiển thị tại đây</span>
                        </div>

                        <img id="anhXemTruoc" src="" alt="Ảnh xem trước">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Liên kết khi nhấn vào banner</label>
                    <input type="text"
                           name="lienKet"
                           class="form-control"
                           placeholder="Ví dụ: /TiMiShop/index.php?url=SanPham/index">
                    <div class="banner-form-note">
                        Có thể bỏ trống nếu banner không cần liên kết.
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Loại banner</label>
                        <select name="loai" class="form-select">
                            <option value="slide">Slide trang chủ</option>
                            <option value="banner">Banner thông thường</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Thứ tự hiển thị</label>
                        <input type="number"
                               name="thuTu"
                               class="form-control"
                               value="0"
                               min="0">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="trangThai" class="form-select">
                            <option value="hien">Hiển thị</option>
                            <option value="an">Ẩn</option>
                        </select>
                    </div>
                </div>

                <div class="banner-form-actions d-flex gap-2">
                    <button type="submit" class="btn btn-banner-save">
                        <i class="bi bi-save me-1"></i>
                        Lưu banner
                    </button>

                    <a href="/TiMiShop/index.php?url=Banner/index"
                       class="btn btn-banner-back">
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
    const anh = document.getElementById("anhXemTruoc");
    const placeholder = document.getElementById("placeholder");

    if (file) {
        anh.src = URL.createObjectURL(file);
        anh.style.display = "block";
        placeholder.style.display = "none";
    } else {
        anh.src = "";
        anh.style.display = "none";
        placeholder.style.display = "block";
    }
});
</script>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>