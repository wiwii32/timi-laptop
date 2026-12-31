
<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-2">

    <div>
        <h1 class="page-title mb-1">
            Quản lý thương hiệu
        </h1>

        <p class="page-description mb-0">
            Quản lý các thương hiệu sản phẩm của cửa hàng
        </p>
    </div>

    <a
        href="/TiMiShop/ThuongHieu/them"
        class="btn btn-primary"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Thêm thương hiệu
    </a>

</div>

<div class="card mt-4">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>
                    <tr>
                        <th class="ps-4">Mã</th>
                        <th>Tên thương hiệu</th>
                        <th>Mô tả</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($danhSach)): ?>

                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Chưa có thương hiệu nào.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($danhSach as $thuongHieu): ?>

                            <tr>

                                <td class="ps-4 fw-semibold">
                                    #<?= $thuongHieu["maTH"] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($thuongHieu["tenTH"]) ?>
                                </td>

                                <td class="text-muted">
                                    <?= htmlspecialchars($thuongHieu["moTa"] ?? "") ?>
                                </td>

                                <td class="text-center">

                                    <?php if ($thuongHieu["trangThai"] == "dang_hoat_dong"): ?>

                                        <span class="badge bg-success">
                                            Đang hoạt động
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary">
                                            Ngừng hoạt động
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td class="text-center">

                                    <a
                                        href="/TiMiShop/ThuongHieu/sua/<?= $thuongHieu["maTH"] ?>"
                                        class="btn btn-sm btn-outline-primary action-btn"
                                        title="Sửa"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a
                                        href="/TiMiShop/ThuongHieu/xoa/<?= $thuongHieu["maTH"] ?>"
                                        class="btn btn-sm btn-outline-danger action-btn"
                                        title="Xóa"
                                        onclick="return confirm('Bạn có chắc muốn xóa thương hiệu này không?')"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
