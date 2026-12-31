
<?php
$danhMuc = $danhMuc ?? [];
require_once __DIR__ . "/../layouts/header.php";
?>

<style>
    .danhmuc-edit {
        padding-bottom: 30px;
    }

    .danhmuc-edit .page-title {
        color: #263445;
        font-size: 25px;
        font-weight: 700;
    }

    .danhmuc-edit .page-description {
        color: #7b8794;
        font-size: 14px;
    }

    .danhmuc-edit .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
    }

    .danhmuc-edit .card-body {
        padding: 25px;
    }

    .danhmuc-edit .form-label {
        color: #334155;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .danhmuc-edit .form-control,
    .danhmuc-edit .form-select {
        border: 1px solid #dce2ea;
        border-radius: 8px;
        padding: 10px 13px;
        font-size: 14px;
    }

    .danhmuc-edit .form-control:focus,
    .danhmuc-edit .form-select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .danhmuc-edit textarea {
        resize: vertical;
    }

    .danhmuc-edit .side-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        height: 100%;
    }

    .danhmuc-edit .side-title {
        color: #263445;
        font-size: 15px;
        font-weight: 700;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 18px;
    }

    .danhmuc-edit .btn-save {
        background: #2563eb;
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .danhmuc-edit .btn-save:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .danhmuc-edit .btn-back {
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 14px;
    }

    .danhmuc-edit .required {
        color: #dc2626;
    }

    @media (max-width: 768px) {
        .danhmuc-edit .card-body {
            padding: 18px;
        }

        .danhmuc-edit .page-title {
            font-size: 22px;
        }
    }
</style>

<div class="danhmuc-edit">

    <div class="mb-4">
        <h1 class="page-title mb-1">
            Sửa danh mục sản phẩm
        </h1>

        <p class="page-description mb-0">
            Cập nhật thông tin danh mục sản phẩm của cửa hàng
        </p>
    </div>

    <div class="card">
        <div class="card-body">

            <form
                action="/TiMiShop/index.php?url=DanhMuc/capNhat/<?= (int) $danhMuc["maDM"] ?>"
                method="POST"
            >

                <div class="row g-4">

                    <div class="col-lg-8">

                        <div class="mb-3">
                            <label class="form-label">
                                Mã danh mục
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="#<?= (int) $danhMuc["maDM"] ?>"
                                disabled
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Tên danh mục
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="tenDM"
                                class="form-control"
                                value="<?= htmlspecialchars($danhMuc["tenDM"] ?? "") ?>"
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
                                placeholder="Nhập mô tả danh mục sản phẩm..."
                            ><?= htmlspecialchars($danhMuc["moTa"] ?? "") ?></textarea>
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
                                    <option
                                        value="hoat_dong"
                                        <?= ($danhMuc["trangThai"] ?? "") === "hoat_dong" ? "selected" : "" ?>
                                    >
                                        Hoạt động
                                    </option>

                                    <option
                                        value="an"
                                        <?= ($danhMuc["trangThai"] ?? "") === "an" ? "selected" : "" ?>
                                    >
                                        Ẩn
                                    </option>
                                </select>
                            </div>

                            <div class="alert alert-info small mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                Danh mục bị ẩn sẽ không được hiển thị trong danh sách danh mục dành cho khách hàng.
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
                        Cập nhật danh mục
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
