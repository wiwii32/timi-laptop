<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="mb-4">

    <div class="page-title">
        Xuất kho
    </div>

    <div class="page-description">
        Xuất sản phẩm khỏi kho
    </div>

</div>

<div class="card">

    <div class="card-body">

        <form
            action="/TiMiShop/index.php?url=TonKho/luuXuat"
            method="POST"
        >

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
                            - Tồn:
                            <?= $sanPham["soLuong"] ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- Số lượng -->
            <div class="mb-3">

                <label class="form-label">
                    Số lượng xuất
                </label>

                <input
                    type="number"
                    name="soLuongXuat"
                    class="form-control"
                    min="1"
                    required
                >

            </div>


            <!-- Lý do -->
            <div class="mb-3">

                <label class="form-label">
                    Lý do xuất
                </label>

                <input
                    type="text"
                    name="lyDoXuat"
                    class="form-control"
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


            <button type="submit" class="btn btn-warning">
                <i class="bi bi-box-arrow-up me-1"></i>
                Lưu phiếu xuất
            </button>

            <a
                href="/TiMiShop/index.php?url=TonKho/index"
                class="btn btn-secondary"
            >
                Hủy
            </a>

        </form>

    </div>

</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
