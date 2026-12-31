<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="container-fluid">
    <div class="mb-4">
        <div class="page-title">Cập nhật hợp đồng</div>
        <div class="page-description">
            Chỉnh sửa thông tin hợp đồng
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="index.php?url=HopDong/capNhat" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="maHD" value="<?= $hopDong["maHD"] ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nhà cung cấp</label>
                        <select name="maNCC" class="form-select" required>
                            <?php foreach ($danhSachNCC as $ncc): ?>
                                <option value="<?= $ncc["maNCC"] ?>"
                                    <?= $ncc["maNCC"] == $hopDong["maNCC"] ? "selected" : "" ?>>
                                    <?= htmlspecialchars($ncc["tenNCC"]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Số hợp đồng</label>
                        <input type="text" name="soHopDong" class="form-control"
                               value="<?= htmlspecialchars($hopDong["soHopDong"]) ?>" required>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Tên hợp đồng</label>
                        <input type="text" name="tenHopDong" class="form-control"
                               value="<?= htmlspecialchars($hopDong["tenHopDong"]) ?>" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ngày ký</label>
                        <input type="date" name="ngayKy" class="form-control"
                               value="<?= $hopDong["ngayKy"] ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ngày bắt đầu</label>
                        <input type="date" name="ngayBatDau" class="form-control"
                               value="<?= $hopDong["ngayBatDau"] ?>" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ngày kết thúc</label>
                        <input type="date" name="ngayKetThuc" class="form-control"
                               value="<?= $hopDong["ngayKetThuc"] ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Giá trị hợp đồng (VNĐ)</label>
                        <input type="number" name="giaTri" class="form-control"
                               min="0" value="<?= $hopDong["giaTri"] ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="trangThai" class="form-select">
                            <?php
                            $trangThai = [
                                "cho_hieu_luc" => "Chờ hiệu lực",
                                "dang_hieu_luc" => "Đang hiệu lực",
                                "het_han" => "Hết hạn",
                                "da_thanh_ly" => "Đã thanh lý"
                            ];
                            foreach ($trangThai as $key => $value):
                            ?>
                                <option value="<?= $key ?>"
                                    <?= $hopDong["trangThai"] === $key ? "selected" : "" ?>>
                                    <?= $value ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- File hợp đồng -->
                    <div class="col-12 mb-3">
                        <label class="form-label">File hợp đồng</label>

                        <?php if (!empty($hopDong["fileHopDong"])): ?>
                            <div class="mb-2">
                                <a href="/TiMiShop/<?= htmlspecialchars($hopDong["fileHopDong"]) ?>"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Xem file hợp đồng hiện tại
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="text-muted mb-2">
                                Chưa có file hợp đồng.
                            </div>
                        <?php endif; ?>

                        <input type="file" name="fileHopDong" class="form-control"
                               accept=".pdf,.doc,.docx">

                        <small class="text-muted">
                            Chọn file mới nếu muốn thay thế file hiện tại.
                            Chấp nhận PDF, DOC, DOCX. Tối đa 10MB.
                        </small>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea name="ghiChu" class="form-control" rows="3"><?= htmlspecialchars($hopDong["ghiChu"] ?? "") ?></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Cập nhật
                </button>

                <a href="index.php?url=HopDong/index" class="btn btn-secondary">
                    Quay lại
                </a>
            </form>
        </div>
    </div>
</div>
