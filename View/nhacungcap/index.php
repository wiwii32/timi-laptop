<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="page-title">Quản lý nhà cung cấp</div>
            <div class="page-description">
                Quản lý thông tin và trạng thái hợp tác với nhà cung cấp
            </div>
        </div>

        <a href="/TiMiShop/index.php?url=NhaCungCap/them"
           class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Thêm nhà cung cấp
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Mã NCC</th>
                            <th>Tên nhà cung cấp</th>
                            <th>Người đại diện</th>
                            <th>Số điện thoại</th>
                            <th>Email</th>
                            <th>Địa chỉ</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($danhSach)): ?>
                            <?php foreach ($danhSach as $ncc): ?>
                                <tr>
                                    <td><?= $ncc["maNCC"] ?></td>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($ncc["tenNCC"]) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($ncc["nguoiDaiDien"] ?? "") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($ncc["soDienThoai"] ?? "") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($ncc["email"] ?? "") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($ncc["diaChi"] ?? "") ?>
                                    </td>

                                    <td>
                                        <?php if ($ncc["trangThai"] === "hoat_dong"): ?>
                                            <span class="badge bg-success">
                                                Đang hợp tác
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                Ngừng hợp tác
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <a href="/TiMiShop/index.php?url=NhaCungCap/sua&id=<?= $ncc["maNCC"] ?>"
                                           class="btn btn-sm btn-warning"
                                           title="Sửa">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="/TiMiShop/index.php?url=NhaCungCap/doiTrangThai"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Bạn có chắc chắn muốn thay đổi trạng thái hợp tác?')">

                                            <input type="hidden"
                                                   name="maNCC"
                                                   value="<?= $ncc["maNCC"] ?>">

                                            <input type="hidden"
                                                   name="trangThai"
                                                   value="<?= htmlspecialchars($ncc["trangThai"]) ?>">

                                            <?php if ($ncc["trangThai"] === "hoat_dong"): ?>
                                                <button type="submit"
                                                        class="btn btn-sm btn-secondary"
                                                        title="Ngừng hợp tác">
                                                    <i class="bi bi-pause-circle"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="submit"
                                                        class="btn btn-sm btn-success"
                                                        title="Kích hoạt lại">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            <?php endif; ?>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Chưa có nhà cung cấp nào.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . "/../layouts/footer.php"; ?>

