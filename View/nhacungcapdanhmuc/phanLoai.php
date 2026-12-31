
<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="mb-4">
    <h1 class="page-title mb-1">Phân loại danh mục nhà cung cấp</h1>
    <p class="page-description mb-0">
        Lựa chọn các danh mục sản phẩm mà nhà cung cấp có thể cung cấp
    </p>
</div>

<div class="card">
    <div class="card-body p-4">

        <div class="mb-4">
            <label class="form-label fw-semibold">Nhà cung cấp</label>

            <input
                type="text"
                class="form-control"
                value="<?= htmlspecialchars($nhaCungCap["tenNCC"]) ?>"
                disabled
            >

            <input
                type="hidden"
                name="maNCC"
                value="<?= (int) $nhaCungCap["maNCC"] ?>"
                form="formPhanLoai"
            >
        </div>

        <form
            id="formPhanLoai"
            action="/TiMiShop/index.php?url=NhaCungCapDanhMuc/luu"
            method="POST"
        >

            <input
                type="hidden"
                name="maNCC"
                value="<?= (int) $nhaCungCap["maNCC"] ?>"
            >

            <div class="d-flex justify-content-between align-items-center mb-3">
                <label class="form-label fw-semibold mb-0">
                    Danh mục sản phẩm
                </label>

                <span class="text-muted small">
                    Có thể chọn nhiều danh mục
                </span>
            </div>

            <?php if (!empty($danhSachDanhMuc)): ?>

                <div class="row g-3">

                    <?php foreach ($danhSachDanhMuc as $danhMuc): ?>

                        <div class="col-md-6 col-lg-4">
                            <label
                                class="border rounded-3 p-3 d-flex align-items-center gap-2 h-100"
                                style="cursor: pointer;"
                            >
                                <input
                                    type="checkbox"
                                    class="form-check-input mt-0"
                                    name="maDM[]"
                                    value="<?= (int) $danhMuc["maDM"] ?>"
                                    <?= in_array(
                                        (string) $danhMuc["maDM"],
                                        array_map("strval", $danhSachDaChon)
                                    ) ? "checked" : "" ?>
                                >

                                <span class="fw-medium">
                                    <?= htmlspecialchars($danhMuc["tenDM"]) ?>
                                </span>
                            </label>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="alert alert-warning mb-0">
                    Chưa có danh mục sản phẩm nào. Vui lòng tạo danh mục sản phẩm trước.
                </div>

            <?php endif; ?>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button
                    type="submit"
                    class="btn btn-primary"
                    <?= empty($danhSachDanhMuc) ? "disabled" : "" ?>
                >
                    <i class="bi bi-check-lg me-1"></i>
                    Lưu phân loại
                </button>

                <a
                    href="/TiMiShop/index.php?url=NhaCungCapDanhMuc/index"
                    class="btn btn-light border"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Quay lại
                </a>
            </div>

        </form>

    </div>
</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
