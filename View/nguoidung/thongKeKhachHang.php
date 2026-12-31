
<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-title">Thống kê khách hàng</div>
        <div class="page-description">
            Tìm kiếm và theo dõi tình hình mua hàng của khách hàng
        </div>
    </div>

    <a href="/TiMiShop/index.php?url=NguoiDung/index"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Quản lý người dùng
    </a>
</div>

<!-- Tìm kiếm khách hàng -->
<div class="card mb-4">
    <div class="card-body">
        <form action="/TiMiShop/index.php" method="GET"
              class="row g-3 align-items-center">

            <input type="hidden" name="url"
                   value="NguoiDung/thongKeKhachHang">

            <div class="col-md-9">
                <input type="text"
                       name="tuKhoa"
                       class="form-control"
                       placeholder="Nhập mã, họ tên, email hoặc số điện thoại..."
                       value="<?= htmlspecialchars($tuKhoa ?? '') ?>">
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-search me-1"></i>
                    Tìm kiếm
                </button>

                <a href="/TiMiShop/index.php?url=NguoiDung/thongKeKhachHang"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Danh sách thống kê -->
<div class="card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Danh sách khách hàng</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Mã khách hàng</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Trạng thái</th>
                        <th class="text-center">Số lượt mua</th>
                        <th class="text-end">Tổng chi tiêu</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($danhSach)): ?>

                        <?php foreach ($danhSach as $khachHang): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($khachHang["maND"]) ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($khachHang["hoTen"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($khachHang["email"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($khachHang["sdt"] ?? '') ?>
                                </td>

                                <td>
                                    <?php if ($khachHang["trangThai"] === "hoat_dong"): ?>
                                        <span class="badge bg-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Bị khóa</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <span class="fw-semibold">
                                        <?= number_format($khachHang["soLuotMua"]) ?>
                                    </span>
                                </td>

                                <td class="text-end fw-semibold text-primary">
                                    <?= number_format($khachHang["tongChiTieu"], 0, ',', '.') ?> đ
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-5">
                                Không tìm thấy khách hàng nào.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
