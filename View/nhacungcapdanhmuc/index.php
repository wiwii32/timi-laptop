
<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title mb-1">Quản lý danh mục nhà cung cấp</h1>
        <p class="page-description mb-0">
            Theo dõi các danh mục sản phẩm mà từng nhà cung cấp có thể cung cấp
        </p>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Mã nhà cung cấp</th>
                        <th>Nhà cung cấp</th>
                        <th>Danh mục sản phẩm</th>
                        <th class="text-center">Số danh mục</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($danhSachNhaCungCap)): ?>

                        <?php foreach ($danhSachNhaCungCap as $ncc): ?>

                            <?php
                            $danhMucCuaNCC = [];

                            foreach ($danhSachPhanLoai as $phanLoai) {
                                if ((int) $phanLoai["maNCC"] === (int) $ncc["maNCC"]) {
                                    $danhMucCuaNCC[] = $phanLoai["tenDM"];
                                }
                            }
                            ?>

                            <tr>
                                <td class="ps-4 fw-semibold">
                                    #<?= (int) $ncc["maNCC"] ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($ncc["tenNCC"]) ?>
                                </td>

                                <td>
                                    <?php if (!empty($danhMucCuaNCC)): ?>
                                        <div class="d-flex flex-wrap gap-2">
                                            <?php foreach ($danhMucCuaNCC as $tenDM): ?>
                                                <span class="badge bg-primary-subtle text-primary px-2 py-2">
                                                    <?= htmlspecialchars($tenDM) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">
                                            Chưa được phân loại
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        <?= count($danhMucCuaNCC) ?> danh mục
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a
                                        href="/TiMiShop/index.php?url=NhaCungCapDanhMuc/phanLoai/<?= (int) $ncc["maNCC"] ?>"
                                        class="btn btn-sm btn-outline-primary action-btn"
                                        title="Phân loại danh mục"
                                    >
                                        <i class="bi bi-tags me-1"></i>
                                        Phân loại
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Chưa có nhà cung cấp nào.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
