<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <div class="page-title">
            Quản lý sản phẩm
        </div>

        <div class="page-description">
            Quản lý danh sách sản phẩm của TiMi Shop
        </div>
    </div>

    <a
        href="/TiMiShop/index.php?url=SanPham/them"
        class="btn btn-primary"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Thêm sản phẩm
    </a>

</div>

<div class="card">

    <div class="card-body">

        <div class="table-responsive">

            <table
                class="table table-hover align-middle mb-0"
                style="min-width: 1300px;"
            >

                <thead>

                    <tr>
                        <th>Mã</th>
                        <th>Danh mục</th>
                        <th>Thương hiệu</th>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Mô tả</th>
                        <th>Giá</th>
                        <th>Giá khuyến mãi</th>
                        <th>Số lượng</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($danhSach)): ?>

                        <?php foreach ($danhSach as $sanPham): ?>

                            <tr>

                                <!-- Mã sản phẩm -->
                                <td>
                                    <?= htmlspecialchars($sanPham["maSP"]) ?>
                                </td>

                                <!-- Mã danh mục -->
                                <td>
                                    <?= htmlspecialchars($sanPham["maDM"]) ?>
                                </td>

                                <!-- Thương hiệu -->
                                <td>
                                    <?php if (!empty($sanPham["tenTH"])): ?>

                                        <?= htmlspecialchars($sanPham["tenTH"]) ?>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            Chưa có
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <!-- Hình ảnh -->
                                <td>

                                    <?php if (!empty($sanPham["hinhAnh"])): ?>

                                        <img
                                            src="/TiMiShop/<?= htmlspecialchars($sanPham["hinhAnh"]) ?>"
                                            alt="<?= htmlspecialchars($sanPham["tenSP"]) ?>"
                                            width="70"
                                            height="70"
                                            style="
                                                object-fit: cover;
                                                border-radius: 8px;
                                            "
                                        >

                                    <?php else: ?>

                                        <div
                                            class="bg-light text-muted d-flex align-items-center justify-content-center"
                                            style="
                                                width: 70px;
                                                height: 70px;
                                                border-radius: 8px;
                                            "
                                        >
                                            <i class="bi bi-image fs-4"></i>
                                        </div>

                                    <?php endif; ?>

                                </td>

                                <!-- Tên sản phẩm -->
                                <td>

                                    <div class="fw-semibold">
                                        <?= htmlspecialchars($sanPham["tenSP"]) ?>
                                    </div>

                                </td>

                                <!-- Mô tả -->
                                <td>

                                    <?php if (!empty($sanPham["moTa"])): ?>

                                        <div style="width: 300px;">
                                            <?= htmlspecialchars($sanPham["moTa"]) ?>
                                        </div>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            Chưa có mô tả
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- Giá -->
                                <td>

                                    <?= number_format(
                                        $sanPham["gia"],
                                        0,
                                        ",",
                                        "."
                                    ) ?> đ

                                </td>

                                <!-- Giá khuyến mãi -->
                                <td>

                                    <?php if (
                                        $sanPham["giaGiam"] !== null &&
                                        $sanPham["giaGiam"] > 0
                                    ): ?>

                                        <span class="text-danger fw-semibold">

                                            <?= number_format(
                                                $sanPham["giaGiam"],
                                                0,
                                                ",",
                                                "."
                                            ) ?> đ

                                        </span>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            Không có
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- Số lượng -->
                                <td>

                                    <?= htmlspecialchars($sanPham["soLuong"]) ?>

                                </td>

                                <!-- Trạng thái -->
                                <td>

                                    <?php if ($sanPham["trangThai"] == "dang_ban"): ?>

                                        <span class="badge bg-success">
                                            Đang bán
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary">
                                            Ngừng bán
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- Thao tác -->
                                <td>

                                    <div class="d-flex gap-2">

                                        <!-- Sửa -->
                                        <a
                                            href="/TiMiShop/index.php?url=SanPham/sua/<?= $sanPham["maSP"] ?>"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Sửa"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <!-- Xóa -->
                                        <?php if ($sanPham["trangThai"] == "dang_ban"): ?>

                                            <a
                                                href="/TiMiShop/index.php?url=SanPham/xoa/<?= $sanPham["maSP"] ?>"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Xóa"
                                                onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </a>

                                        <?php else: ?>

                                            <span class="text-muted small">
                                                Đã ngừng bán
                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="11"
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
