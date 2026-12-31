
<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <div class="page-title">
            Lịch sử nhập kho
        </div>

        <div class="page-description">
            Danh sách các phiếu nhập kho
        </div>
    </div>

    <a
        href="/TiMiShop/index.php?url=TonKho/nhap"
        class="btn btn-success"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Nhập kho
    </a>

</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>Mã phiếu</th>
                        <th>Sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Đơn giá nhập</th>
                        <th>Nhà cung cấp</th>
                        <th>Ngày nhập</th>
                        <th>Người nhập</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($danhSach)): ?>

                        <?php foreach ($danhSach as $phieu): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($phieu["maPN"]) ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($phieu["tenSP"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($phieu["soLuongNhap"]) ?>
                                </td>

                                <td>
                                    <?= number_format($phieu["donGiaNhap"]) ?> đ
                                </td>

                                <td>
                                    <?php if (!empty($phieu["tenNCC"])): ?>
                                        <?= htmlspecialchars($phieu["tenNCC"]) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Chưa xác định</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($phieu["ngayNhap"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($phieu["hoTen"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($phieu["ghiChu"] ?? "") ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-clock-history fs-1 d-block mb-2"></i>
                                Chưa có phiếu nhập nào.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>
</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
