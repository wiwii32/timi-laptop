<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="container-fluid">
    <div class="mb-4">
        <div class="page-title">Cập nhật nhà cung cấp</div>
        <div class="page-description">
            Chỉnh sửa thông tin nhà cung cấp
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="/TiMiShop/index.php?url=NhaCungCap/capNhat"
                  method="POST">

                <input type="hidden"
                       name="maNCC"
                       value="<?= $nhaCungCap["maNCC"] ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Tên nhà cung cấp <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="tenNCC"
                               class="form-control"
                               value="<?= htmlspecialchars($nhaCungCap["tenNCC"]) ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Người đại diện</label>
                        <input type="text"
                               name="nguoiDaiDien"
                               class="form-control"
                               value="<?= htmlspecialchars($nhaCungCap["nguoiDaiDien"] ?? "") ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text"
                               name="soDienThoai"
                               class="form-control"
                               value="<?= htmlspecialchars($nhaCungCap["soDienThoai"] ?? "") ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= htmlspecialchars($nhaCungCap["email"] ?? "") ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mã số thuế</label>
                        <input type="text"
                               name="maSoThue"
                               class="form-control"
                               value="<?= htmlspecialchars($nhaCungCap["maSoThue"] ?? "") ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái hiện tại</label>
                        <input type="text"
                               class="form-control"
                               value="<?= $nhaCungCap["trangThai"] === "hoat_dong" ? "Đang hợp tác" : "Ngừng hợp tác" ?>"
                               disabled>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <input type="text"
                               name="diaChi"
                               class="form-control"
                               value="<?= htmlspecialchars($nhaCungCap["diaChi"] ?? "") ?>">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea name="ghiChu"
                                  class="form-control"
                                  rows="3"><?= htmlspecialchars($nhaCungCap["ghiChu"] ?? "") ?></textarea>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Cập nhật
                    </button>

                    <a href="/TiMiShop/index.php?url=NhaCungCap/index"
                       class="btn btn-secondary">
                        Quay lại
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
