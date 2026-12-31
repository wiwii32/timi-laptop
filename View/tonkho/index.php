<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <div class="page-title">
            Quản lý tồn kho
        </div>

        <div class="page-description">
            Theo dõi số lượng sản phẩm trong kho
        </div>
    </div>

    <div class="d-flex gap-2">

        <a
            href="/TiMiShop/index.php?url=TonKho/nhap"
            class="btn btn-success"
        >
            <i class="bi bi-box-arrow-in-down me-1"></i>
            Nhập kho
        </a>

        <a
            href="/TiMiShop/index.php?url=TonKho/xuat"
            class="btn btn-warning"
        >
            <i class="bi bi-box-arrow-up me-1"></i>
            Xuất kho
        </a>
<!-- Lịch sử nhập kho -->
        <a
            href="/TiMiShop/index.php?url=TonKho/lichSuNhap"
            class="btn btn-secondary"
        >
            <i class="bi bi-clock-history me-1"></i>
            Lịch sử nhập
        </a>
<!-- Lịch sử xuất kho -->
        <a
            href="/TiMiShop/index.php?url=TonKho/lichSuXuat"
            class="btn btn-secondary"
        >
            <i class="bi bi-clock-history me-1"></i>
            Lịch sử xuất
        </a>
        </div>

</div>


<div class="card">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>

                    <tr>
                        <th>Mã</th>
                        <th>Danh mục</th>
                        <th>Sản phẩm</th>
                        <th>Số lượng tồn</th>
                        <th>Tình trạng</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($danhSach)): ?>

                        <?php foreach ($danhSach as $sanPham): ?>

                            <tr>

                                <!-- Mã -->
                                <td>
                                    <?= htmlspecialchars($sanPham["maSP"]) ?>
                                </td>

                                <!-- Danh mục -->
                                <td>
                                    <?= htmlspecialchars($sanPham["tenDM"]) ?>
                                </td>

                                <!-- Sản phẩm -->
                                <td>
                                    <?= htmlspecialchars($sanPham["tenSP"]) ?>
                                </td>

                                <!-- Số lượng -->
                                <td>
                                    <?= htmlspecialchars($sanPham["soLuong"]) ?>
                                </td>

                                <!-- Tình trạng -->
                                <td>

                                    <?php if ($sanPham["soLuong"] == 0): ?>

                                        <span class="badge bg-danger">
                                            Hết hàng
                                        </span>

                                    <?php elseif ($sanPham["soLuong"] <= 5): ?>

                                        <span class="badge bg-warning text-dark">
                                            Sắp hết ⚠️
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-success">
                                            Bình thường
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="5"
                                class="text-center text-muted py-5"
                            >

                                <i class="bi bi-box-seam fs-1 d-block mb-2"></i>

                                Chưa có sản phẩm nào.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
