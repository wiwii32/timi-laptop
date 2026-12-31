
<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="mb-4">
    <h1 class="page-title mb-1">
        Sửa thương hiệu
    </h1>

    <p class="page-description">
        Cập nhật thông tin thương hiệu
    </p>
</div>

<div class="card">
    <div class="card-body p-4">

        <form
            action="/TiMiShop/index.php?url=ThuongHieu/capNhat/<?= $thuongHieu['maTH'] ?>"
            method="POST"
        >

            <!-- Tên thương hiệu -->
            <div class="mb-3">
                <label class="form-label">
                    Tên thương hiệu
                </label>

                <input
                    type="text"
                    name="tenTH"
                    class="form-control"
                    value="<?= htmlspecialchars($thuongHieu['tenTH']) ?>"
                    required
                >
            </div>

            <!-- Mô tả -->
            <div class="mb-3">
                <label class="form-label">
                    Mô tả
                </label>

                <textarea
                    name="moTa"
                    class="form-control"
                    rows="4"
                ><?= htmlspecialchars($thuongHieu['moTa'] ?? '') ?></textarea>
            </div>

            <!-- Trạng thái -->
            <div class="mb-4">
                <label class="form-label">
                    Trạng thái
                </label>

                <select name="trangThai" class="form-select">

                    <option
                        value="dang_hoat_dong"
                        <?= $thuongHieu['trangThai'] == 'dang_hoat_dong' ? 'selected' : '' ?>
                    >
                        Đang hoạt động
                    </option>

                    <option
                        value="ngung_hoat_dong"
                        <?= $thuongHieu['trangThai'] == 'ngung_hoat_dong' ? 'selected' : '' ?>
                    >
                        Ngừng hoạt động
                    </option>

                </select>
            </div>

            <!-- Nút -->
            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    Lưu thay đổi
                </button>

                <a
                    href="/TiMiShop/index.php?url=ThuongHieu/index"
                    class="btn btn-outline-secondary"
                >
                    Quay lại
                </a>

            </div>

        </form>

    </div>
</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
