<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <div class="page-title">
            Quản lý người dùng
        </div>

        <div class="page-description">
            Danh sách tài khoản người dùng
        </div>
    </div>
<!-- Thêm người dùng và tìm kiếm khách, thống kê lượt mua -->
    <div class="d-flex gap-2">
    <a
        href="/TiMiShop/index.php?url=NguoiDung/thongKeKhachHang"
        class="btn btn-outline-primary"
    >
        <i class="bi bi-bar-chart-line me-1"></i>
        Tìm kiếm thông tin khách
    </a>

    <a
        href="/TiMiShop/index.php?url=NguoiDung/them"
        class="btn btn-primary"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Thêm người dùng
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
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($danhSach)): ?>

                        <?php foreach ($danhSach as $nguoiDung): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($nguoiDung["maND"]) ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($nguoiDung["hoTen"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($nguoiDung["email"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($nguoiDung["sdt"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($nguoiDung["diaChi"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($nguoiDung["vaiTro"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($nguoiDung["trangThai"]) ?>
                                </td>

                                <td>

                                    <a
                                        href="/TiMiShop/index.php?url=NguoiDung/sua/<?= $nguoiDung["maND"] ?>"
                                        class="btn btn-sm btn-primary"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a
                                        href="/TiMiShop/index.php?url=NguoiDung/xoa/<?= $nguoiDung["maND"] ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Bạn có chắc muốn xóa người dùng này không?')"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td
                                colspan="8"
                                class="text-center text-muted py-5"
                            >
                                Chưa có người dùng nào.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
