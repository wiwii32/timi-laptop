<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="mb-4">

    <h1 class="page-title mb-1">
        Sửa sản phẩm
    </h1>

    <p class="page-description">
        Cập nhật thông tin sản phẩm
    </p>

</div>

<div class="card">

    <div class="card-body p-4">

        <form
            action="/TiMiShop/index.php?url=SanPham/capNhat/<?= $sanPham["maSP"] ?>"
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
                        value="<?= htmlspecialchars($sanPham["tenSP"]) ?>"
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

                        <?php foreach ($danhMuc as $dm): ?>

                            <option
                                value="<?= $dm["maDM"] ?>"
                                <?= $sanPham["maDM"] == $dm["maDM"] ? "selected" : "" ?>
                            >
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

                            <option
                                value="<?= $th["maTH"] ?>"
                                <?= ($sanPham["maTH"] ?? "") == $th["maTH"] ? "selected" : "" ?>
                            >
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

                <?php if (!empty($sanPham["hinhAnh"])): ?>

                    <div class="mb-2">

                        <img
                            src="/TiMiShop/<?= htmlspecialchars($sanPham["hinhAnh"]) ?>"
                            alt="<?= htmlspecialchars($sanPham["tenSP"]) ?>"
                            width="100"
                            height="100"
                            style="
                                object-fit: cover;
                                border-radius: 8px;
                            "
                        >

                    </div>

                <?php endif; ?>

                <input
                    type="file"
                    name="hinhAnh"
                    class="form-control"
                    accept="image/*"
                >

                <small class="text-muted">
                    Không chọn ảnh mới nếu muốn giữ ảnh hiện tại.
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
                        value="<?= $sanPham["gia"] ?>"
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
                        value="<?= $sanPham["giaGiam"] ?>"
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
                        value="<?= $sanPham["soLuong"] ?>"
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

                    <option
                        value="dang_ban"
                        <?= $sanPham["trangThai"] == "dang_ban" ? "selected" : "" ?>
                    >
                        Đang bán
                    </option>

                    <option
                        value="ngung_ban"
                        <?= $sanPham["trangThai"] == "ngung_ban" ? "selected" : "" ?>
                    >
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
                ><?= htmlspecialchars($sanPham["moTa"]) ?></textarea>

            </div>

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    <i class="bi bi-check-lg me-1"></i>
                    Cập nhật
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
