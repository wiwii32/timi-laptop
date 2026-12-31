<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="mb-4">

    <div class="page-title">
        Nhập kho
    </div>

    <div class="page-description">
        Thêm sản phẩm vào kho
    </div>

</div>

<div class="card">

    <div class="card-body">

        <form action="/TiMiShop/index.php?url=TonKho/luuNhap" method="POST">

            <!-- Sản phẩm -->
            <div class="mb-3">

                <label class="form-label">
                    Sản phẩm
                </label>

                <select name="maSP" class="form-select" required>

                    <option value="">
                        -- Chọn sản phẩm --
                    </option>

                    <?php foreach ($danhSachSanPham as $sanPham): ?>

                        <option value="<?= $sanPham["maSP"] ?>">
                            <?= htmlspecialchars($sanPham["tenSP"]) ?>
                            - Tồn: <?= $sanPham["soLuong"] ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- Nhà cung cấp -->
            <div class="mb-3">

                <label class="form-label">
                    Nhà cung cấp
                </label>

                <select name="maNCC" class="form-select" required>

                    <option value="">
                        -- Chọn nhà cung cấp --
                    </option>

                    <?php foreach ($danhSachNhaCungCap as $ncc): ?>

                        <option value="<?= $ncc["maNCC"] ?>">
                            <?= htmlspecialchars($ncc["tenNCC"]) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <?php if (empty($danhSachNhaCungCap)): ?>

                    <div class="text-danger small mt-1">
                        Chưa có nhà cung cấp đang hoạt động. Vui lòng thêm nhà cung cấp trước khi nhập kho.
                    </div>

                <?php endif; ?>

            </div>

            <!-- Số lượng -->
            <div class="mb-3">

                <label class="form-label">
                    Số lượng nhập
                </label>

                <input
                    type="number"
                    name="soLuongNhap"
                    class="form-control"
                    min="1"
                    required
                >

            </div>

            <!-- Đơn giá -->
            <div class="mb-3">

                <label class="form-label">
                    Đơn giá nhập
                </label>

                <input
                    type="number"
                    name="donGiaNhap"
                    class="form-control"
                    min="0"
                    step="0.01"
                    required
                >

            </div>

            <!-- Ghi chú -->
            <div class="mb-3">

                <label class="form-label">
                    Ghi chú
                </label>

                <textarea
                    name="ghiChu"
                    class="form-control"
                    rows="3"
                ></textarea>

            </div>

            <!-- Nút -->
            <div>

                <button
                    type="submit"
                    class="btn btn-success"
                    <?= empty($danhSachNhaCungCap) ? "disabled" : "" ?>
                >
                    <i class="bi bi-check-lg me-1"></i>
                    Lưu phiếu nhập
                </button>

                <a
                    href="/TiMiShop/index.php?url=TonKho/index"
                    class="btn btn-secondary"
                >
                    Hủy
                </a>

            </div>

        </form>

    </div>

</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
