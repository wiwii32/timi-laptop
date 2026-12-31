<?php
require_once __DIR__ . "/../layouts/header.php";

$duLieu = $_SESSION["duLieuKhuyenMai"] ?? [];

unset($_SESSION["duLieuKhuyenMai"]);
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Thêm mã khuyến mãi</h3>
            <p class="text-muted mb-0">Nhập thông tin mã giảm giá mới.</p>
        </div>
        <a href="/TiMiShop/index.php?url=QuanLyKhuyenMai/index"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    <form method="POST" action="/TiMiShop/index.php?url=QuanLyKhuyenMai/them">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Mã khuyến mãi *</label>
                        <input type="text" name="maCode" class="form-control"
                               value="<?= htmlspecialchars($duLieu['maCode'] ?? '') ?>"
                               placeholder="Nhập vào mã khuyến mãi" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tên chương trình</label>
                        <input type="text" name="tenMa" class="form-control"
                               value="<?= htmlspecialchars($duLieu['tenMa'] ?? '') ?>"
                               placeholder="Nhập tên chương trình ưu đãi">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Loại giảm giá *</label>
                        <select name="loaiGiam" class="form-select" required>
                            <option value="phan_tram"
                                <?= ($duLieu['loaiGiam'] ?? '') === 'phan_tram' ? 'selected' : '' ?>>
                                Giảm theo phần trăm
                            </option>
                            <option value="so_tien"
                                <?= ($duLieu['loaiGiam'] ?? '') === 'so_tien' ? 'selected' : '' ?>>
                                Giảm số tiền cố định
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Giá trị giảm *</label>
                        <input type="number" name="giaTriGiam" class="form-control"
                               min="0.01" step="0.01"
                               value="<?= htmlspecialchars($duLieu['giaTriGiam'] ?? '') ?>"
                               required>
                        <small class="text-muted">Nếu chọn phần trăm, nhập từ 0 đến 100.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Đơn hàng tối thiểu (VNĐ)</label>
                        <input type="number" name="donToiThieu" class="form-control"
                               min="0" step="1000"
                               value="<?= htmlspecialchars($duLieu['donToiThieu'] ?? '0') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Giảm tối đa (VNĐ)</label>
                        <input type="number" name="giamToiDa" class="form-control"
                               min="0" step="1000"
                               value="<?= htmlspecialchars($duLieu['giamToiDa'] ?? '') ?>"
                               placeholder="Để trống nếu không giới hạn">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Số lượng mã</label>
                        <input type="number" name="soLuong" class="form-control"
                               min="1" step="1"
                               value="<?= htmlspecialchars($duLieu['soLuong'] ?? '') ?>"
                               placeholder="Để trống nếu không giới hạn">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Trạng thái *</label>
                        <select name="trangThai" class="form-select" required>
                            <option value="hoat_dong"
                                <?= ($duLieu['trangThai'] ?? 'hoat_dong') === 'hoat_dong' ? 'selected' : '' ?>>
                                Hoạt động
                            </option>
                            <option value="ngung"
                                <?= ($duLieu['trangThai'] ?? '') === 'ngung' ? 'selected' : '' ?>>
                                Ngừng
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Ngày bắt đầu *</label>
                        <input type="datetime-local" name="ngayBatDau"
                               class="form-control"
                               value="<?= htmlspecialchars($duLieu['ngayBatDau'] ?? '') ?>"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Ngày kết thúc *</label>
                        <input type="datetime-local" name="ngayKetThuc"
                               class="form-control"
                               value="<?= htmlspecialchars($duLieu['ngayKetThuc'] ?? '') ?>"
                               required>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white text-end p-3">
                <a href="/TiMiShop/index.php?url=QuanLyKhuyenMai/index"
                   class="btn btn-light me-2">Hủy</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Thêm mã khuyến mãi
                </button>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
