<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <div class="page-title">
            Lịch sử xuất kho
        </div>

        <div class="page-description">
            Danh sách các phiếu xuất kho
        </div>
    </div>

    <a
        href="/TiMiShop/index.php?url=TonKho/xuat"
        class="btn btn-warning"
    >
        <i class="bi bi-box-arrow-up me-1"></i>
        Xuất kho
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
                        <th>Lý do xuất</th>
                        <th>Ngày xuất</th>
                        <th>Người xuất</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($danhSach)): ?>

                        <?php foreach ($danhSach as $phieu): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($phieu["maPX"]) ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($phieu["tenSP"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($phieu["soLuongXuat"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($phieu["lyDoXuat"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($phieu["ngayXuat"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($phieu["hoTen"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($phieu["ghiChu"]) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td
                                colspan="7"
                                class="text-center text-muted py-5"
                            >
                                <i class="bi bi-clock-history fs-1 d-block mb-2"></i>
                                Chưa có phiếu xuất nào.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
