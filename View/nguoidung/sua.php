<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="mb-4">

    <div class="page-title">
        Sửa người dùng
    </div>

    <div class="page-description">
        Cập nhật thông tin người dùng
    </div>

</div>


<div class="card">

    <div class="card-body">

        <form
            action="/TiMiShop/index.php?url=NguoiDung/capNhat/<?= $nguoiDung["maND"] ?>"
            method="POST"
        >

            <div class="mb-3">

                <label class="form-label">
                    Họ tên
                </label>

                <input
                    type="text"
                    name="hoTen"
                    class="form-control"
                    value="<?= htmlspecialchars($nguoiDung["hoTen"]) ?>"
                    required
                >

            </div>


            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?= htmlspecialchars($nguoiDung["email"]) ?>"
                    required
                    readonly
                >

            </div>


            <div class="mb-3">

                <label class="form-label">
                    Mật khẩu
                </label>

                <input
                    type="text"
                    name="matKhau"
                    class="form-control"
                    value="<?= htmlspecialchars($nguoiDung["matKhau"]) ?>"
                    required
                    readonly
                >

            </div>


            <div class="mb-3">

                <label class="form-label">
                    Số điện thoại
                </label>

                <input
                    type="text"
                    name="sdt"
                    class="form-control"
                    value="<?= htmlspecialchars($nguoiDung["sdt"]) ?>"
                >

            </div>


            <div class="mb-3">

                <label class="form-label">
                    Địa chỉ
                </label>

                <textarea
                    name="diaChi"
                    class="form-control"
                    rows="3"
                ><?= htmlspecialchars($nguoiDung["diaChi"]) ?></textarea>

            </div>


            <div class="mb-3">

                <label class="form-label">
                    Vai trò
                </label>

                <select
                    name="vaiTro"
                    class="form-select"
                    required
                >

                    <option
                        value="admin"
                        <?= $nguoiDung["vaiTro"] == "admin" ? "selected" : "" ?>
                    >
                        Admin
                    </option>
                    
                    <option value="nhanvien">Nhân viên</option>

                    <option
                        value="user"
                        <?= $nguoiDung["vaiTro"] == "user" ? "selected" : "" ?>
                    >
                        User
                    </option>

                </select>

            </div>


            <div class="mb-3">

                <label class="form-label">
                    Trạng thái
                </label>

                <select
                    name="trangThai"
                    class="form-select"
                    required
                >

                    <option
                        value="hoat_dong"
                        <?= $nguoiDung["trangThai"] == "hoat_dong" ? "selected" : "" ?>
                    >
                        Hoạt động
                    </option>

                    <option
                        value="bi_khoa"
                        <?= $nguoiDung["trangThai"] == "bi_khoa" ? "selected" : "" ?>
                    >
                        Khóa
                    </option>

                </select>

            </div>


            <button
                type="submit"
                class="btn btn-primary"
            >
                <i class="bi bi-check-lg me-1"></i>
                Cập nhật
            </button>


            <a
                href="/TiMiShop/index.php?url=NguoiDung/index"
                class="btn btn-secondary"
            >
                Hủy
            </a>

        </form>

    </div>

</div>


<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
