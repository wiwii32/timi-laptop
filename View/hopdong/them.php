<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="container-fluid">
    <div class="mb-4">
        <div class="page-title">Thêm hợp đồng</div>
        <div class="page-description">
            Tạo hợp đồng với nhà cung cấp
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($danhSachNCC)): ?>
                <div class="alert alert-warning">
                    Chưa có nhà cung cấp đang hợp tác.
                    Vui lòng thêm nhà cung cấp trước.
                </div>
                <a href="index.php?url=NhaCungCap/index" class="btn btn-secondary">
                    Quay lại nhà cung cấp
                </a>
            <?php else: ?>
                <form action="index.php?url=HopDong/luu" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Nhà cung cấp <span class="text-danger">*</span>
                            </label>
                            <select name="maNCC" class="form-select" required>
                                <option value="">-- Chọn nhà cung cấp --</option>
                                <?php foreach ($danhSachNCC as $ncc): ?>
                                    <option value="<?= $ncc["maNCC"] ?>">
                                        <?= htmlspecialchars($ncc["tenNCC"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Số hợp đồng <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="soHopDong" class="form-control" required>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">
                                Tên hợp đồng <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="tenHopDong" class="form-control" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ngày ký</label>
                            <input type="date" name="ngayKy" class="form-control">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                Ngày bắt đầu <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="ngayBatDau" class="form-control" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ngày kết thúc</label>
                            <input type="date" name="ngayKetThuc" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giá trị hợp đồng (VNĐ)</label>
                            <input type="number" name="giaTri" class="form-control" min="0" value="0">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">File hợp đồng</label>
                            <input type="file" name="fileHopDong" class="form-control" accept=".pdf,.doc,.docx">
                            <small class="text-muted">Chấp nhận PDF, DOC, DOCX. Tối đa 10MB.</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Trạng thái</label>
                            <select name="trangThai" class="form-select">
                                <option value="cho_hieu_luc">Chờ hiệu lực</option>
                                <option value="dang_hieu_luc">Đang hiệu lực</option>
                                <option value="het_han">Hết hạn</option>
                                <option value="da_thanh_ly">Đã thanh lý</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Ghi chú</label>
                            <textarea name="ghiChu" class="form-control" rows="3"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Lưu hợp đồng
                    </button>

                    <a href="index.php?url=HopDong/index" class="btn btn-secondary">
                        Quay lại
                    </a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
