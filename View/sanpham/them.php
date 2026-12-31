<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="mb-4">

    <h1 class="page-title mb-1">
        Thêm sản phẩm
    </h1>

    <p class="page-description">
        Nhập thông tin sản phẩm mới
    </p>

</div>

<div class="card">

    <div class="card-body p-4">

        <form
            action="/TiMiShop/index.php?url=SanPham/luu"
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Tên sản phẩm
                    </label>

                    <input
                        type="text"
                        name="tenSP"
                        class="form-control"
                        placeholder="Nhập tên sản phẩm"
                        required
                    >

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Danh mục
                    </label>

                    <select
                        name="maDM"
                        class="form-select"
                        required
                    >

                        <option value="">
                            -- Chọn danh mục --
                        </option>

                        <?php foreach ($danhMuc as $dm): ?>

                            <option value="<?= $dm["maDM"] ?>">
                                <?= htmlspecialchars($dm["tenDM"]) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- Thương hiệu -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Thương hiệu
                    </label>

                    <select
                        name="maTH"
                        class="form-select"
                    >

                        <option value="">
                            -- Chọn thương hiệu --
                        </option>

                        <?php foreach ($thuongHieu as $th): ?>

                            <option value="<?= $th["maTH"] ?>">
                                <?= htmlspecialchars($th["tenTH"]) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>

            <!-- Hình ảnh -->

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Hình ảnh
                </label>

                <input
                    type="file"
                    name="hinhAnh"
                    class="form-control"
                    accept="image/*"
                >

                <small class="text-muted">
                    Chọn hình ảnh sản phẩm.
                </small>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label fw-semibold">
                        Giá
                    </label>

                    <input
                        type="number"
                        name="gia"
                        class="form-control"
                        min="0"
                        placeholder="Nhập giá sản phẩm"
                        required
                    >

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label fw-semibold">
                        Giá khuyến mãi
                    </label>

                    <input
                        type="number"
                        name="giaGiam"
                        class="form-control"
                        min="0"
                        value="0"
                    >

                </div>

                <!-- <div class="col-md-4 mb-3">

                    <label class="form-label fw-semibold">
                        Số lượng
                    </label>

                    <input
                        type="number"
                        name="soLuong"
                        class="form-control"
                        min="0"
                        value="0"
                        required
                    >

                </div> -->

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Trạng thái
                </label>

                <select
                    name="trangThai"
                    class="form-select"
                >

                    <option value="dang_ban">
                        Đang bán
                    </option>

                    <option value="ngung_ban">
                        Ngừng bán
                    </option>

                </select>

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Mô tả
                </label>

                <textarea
                    name="moTa"
                    class="form-control"
                    rows="5"
                    placeholder="Nhập mô tả sản phẩm"
                ></textarea>

            </div>

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    <i class="bi bi-check-lg me-1"></i>
                    Lưu sản phẩm
                </button>

                <a
                    href="/TiMiShop/index.php?url=SanPham/index"
                    class="btn btn-light border"
                >
                    Hủy
                </a>

            </div>

        </form>

    </div>

</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
