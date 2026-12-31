<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-2">

    <div>
        <h1 class="page-title mb-1">
            Quản lý danh mục
        </h1>

        <p class="page-description mb-0">
            Quản lý các danh mục sản phẩm của cửa hàng
        </p>
    </div>

    <a
        href="/TiMiShop/DanhMuc/them"
        class="btn btn-primary"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Thêm danh mục
    </a>

</div>

<div class="card mt-4">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>

                    <tr>
                        <th class="ps-4">Mã</th>
                        <th>Tên danh mục</th>
                        <th>Mô tả</th>
                        <th class="text-center">Thao tác</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($danhSach as $danhMuc): ?>

                        <tr>

                            <td class="ps-4 fw-semibold">
                                #<?= $danhMuc["maDM"] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($danhMuc["tenDM"]) ?>
                            </td>

                            <td class="text-muted">
                                <?= htmlspecialchars($danhMuc["moTa"]) ?>
                            </td>

                            <td class="text-center">

                                <a
                                    href="/TiMiShop/DanhMuc/sua/<?= $danhMuc["maDM"] ?>"
                                    class="btn btn-sm btn-outline-primary action-btn"
                                    title="Sửa"
                                >
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <a
                                    href="/TiMiShop/DanhMuc/xoa/<?= $danhMuc["maDM"] ?>"
                                    class="btn btn-sm btn-outline-danger action-btn"
                                    title="Xóa"
                                    onclick="return confirm('Bạn có chắc muốn xóa danh mục này không?')"
                                >
                                    <i class="bi bi-trash"></i>
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>