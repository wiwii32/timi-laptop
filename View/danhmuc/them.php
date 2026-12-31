
<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<style>
    .danhmuc-create {
        padding-bottom: 30px;
    }

    .danhmuc-create .page-title {
        color: #263445;
        font-size: 25px;
        font-weight: 700;
    }

    .danhmuc-create .page-description {
        color: #7b8794;
        font-size: 14px;
    }

    .danhmuc-create .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
    }

    .danhmuc-create .card-body {
        padding: 25px;
    }

    .danhmuc-create .form-label {
        color: #334155;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .danhmuc-create .form-control,
    .danhmuc-create .form-select {
        border: 1px solid #dce2ea;
        border-radius: 8px;
        padding: 10px 13px;
        font-size: 14px;
    }

    .danhmuc-create .form-control:focus,
    .danhmuc-create .form-select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .danhmuc-create textarea {
        resize: vertical;
    }

    .danhmuc-create .side-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        height: 100%;
    }

    .danhmuc-create .side-title {
        color: #263445;
        font-size: 15px;
        font-weight: 700;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 18px;
    }

    .danhmuc-create .btn-save {
        background: #2563eb;
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .danhmuc-create .btn-save:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .danhmuc-create .btn-back {
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 14px;
    }

    .danhmuc-create .required {
        color: #dc2626;
    }

    @media (max-width: 768px) {
        .danhmuc-create .card-body {
            padding: 18px;
        }

        .danhmuc-create .page-title {
            font-size: 22px;
        }
    }
</style>

<div class="danhmuc-create">

    <div class="mb-4">
        <h1 class="page-title mb-1">
            Thêm danh mục sản phẩm
        </h1>

        <p class="page-description mb-0">
            Tạo danh mục mới để phân loại sản phẩm của cửa hàng
        </p>
    </div>

    <div class="card">
        <div class="card-body">

            <form
                action="/TiMiShop/index.php?url=DanhMuc/luu"
                method="POST"
            >

                <div class="row g-4">

                    <div class="col-lg-8">

                        <div class="mb-3">
                            <label class="form-label">
                                Tên danh mục
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="tenDM"
                                class="form-control"
                                placeholder="Nhập tên danh mục"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Mô tả danh mục
                            </label>

                            <textarea
                                name="moTa"
                                class="form-control"
                                rows="7"
                                placeholder="Nhập mô tả cho danh mục sản phẩm..."
                            ></textarea>
                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="side-box">

                            <h6 class="side-title">
                                <i class="bi bi-gear me-2"></i>
                                Thông tin hiển thị
                            </h6>

                            <div class="mb-3">
                                <label class="form-label">
                                    Trạng thái
                                </label>

                                <select
                                    name="trangThai"
                                    class="form-select"
                                    required
                                >
                                    <option value="hoat_dong">
                                        Hoạt động
                                    </option>

                                    <option value="an">
                                        Ẩn
                                    </option>
                                </select>
                            </div>

                            <div class="alert alert-info small mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                Danh mục hoạt động có thể được sử dụng để phân loại sản phẩm trong cửa hàng.
                            </div>

                        </div>

                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex gap-2 flex-wrap">

                    <button
                        type="submit"
                        class="btn btn-save"
                    >
                        <i class="bi bi-check-lg me-1"></i>
                        Lưu danh mục
                    </button>

                    <a
                        href="/TiMiShop/index.php?url=DanhMuc/index"
                        class="btn btn-light border btn-back"
                    >
                        <i class="bi bi-arrow-left me-1"></i>
                        Quay lại
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
