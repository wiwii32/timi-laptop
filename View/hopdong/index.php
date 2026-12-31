<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="page-title">Quản lý hợp đồng</div>
            <div class="page-description">
                Theo dõi hợp đồng với các nhà cung cấp
            </div>
        </div>

        <a href="index.php?url=HopDong/them" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Thêm hợp đồng
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Mã HĐ</th>
                            <th>Số hợp đồng</th>
                            <th>Tên hợp đồng</th>
                            <th>Nhà cung cấp</th>
                            <th>Ngày bắt đầu</th>
                            <th>Ngày kết thúc</th>
                            <th>Giá trị</th>
                            <th>Trạng thái</th>
                            <th>File hợp đồng</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($danhSach)): ?>
                            <?php foreach ($danhSach as $hd): ?>
                                <tr>
                                    <td><?= $hd["maHD"] ?></td>

                                    <td>
                                        <?= htmlspecialchars($hd["soHopDong"]) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($hd["tenHopDong"]) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($hd["tenNCC"]) ?>
                                    </td>

                                    <td>
                                        <?= !empty($hd["ngayBatDau"])
                                            ? date("d/m/Y", strtotime($hd["ngayBatDau"]))
                                            : "" ?>
                                    </td>

                                    <td>
                                        <?= !empty($hd["ngayKetThuc"])
                                            ? date("d/m/Y", strtotime($hd["ngayKetThuc"]))
                                            : "Không thời hạn" ?>
                                    </td>

                                    <td>
                                        <?= number_format($hd["giaTri"], 0, ",", ".") ?> đ
                                    </td>

                                    <td>
                                        <?php
                                        $trangThai = [
                                            "cho_hieu_luc" => ["Chờ hiệu lực", "warning"],
                                            "dang_hieu_luc" => ["Đang hiệu lực", "success"],
                                            "het_han" => ["Hết hạn", "secondary"],
                                            "da_thanh_ly" => ["Đã thanh lý", "danger"]
                                        ];

                                        $tt = $trangThai[$hd["trangThai"]] ?? ["Không xác định", "secondary"];
                                        ?>

                                        <span class="badge bg-<?= $tt[1] ?>">
                                            <?= $tt[0] ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if (!empty($hd["fileHopDong"])): ?>
                                            <div class="d-flex gap-1">
                                                <a href="/TiMiShop/<?= htmlspecialchars($hd["fileHopDong"]) ?>"
                                                   target="_blank"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Xem hợp đồng">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <a href="/TiMiShop/<?= htmlspecialchars($hd["fileHopDong"]) ?>"
                                                   download
                                                   class="btn btn-sm btn-outline-success"
                                                   title="Tải hợp đồng">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">
                                                Chưa có file
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a href="index.php?url=HopDong/sua&id=<?= $hd["maHD"] ?>"
                                           class="btn btn-sm btn-warning"
                                           title="Sửa hợp đồng">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Chưa có hợp đồng nào.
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

