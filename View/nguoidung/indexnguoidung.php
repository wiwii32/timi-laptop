
<?php
$nguoiDung = $nguoiDung ?? [];

$thongBaoMatKhau = $_SESSION["thongBaoMatKhau"] ?? null;
unset($_SESSION["thongBaoMatKhau"]);
?>

<style>
    .account-page {
        background: #f5f7fb;
        min-height: 650px;
        padding: 45px 20px;
    }

    .account-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .account-title {
        margin-bottom: 25px;
    }

    .account-title h3 {
        font-size: 25px;
        font-weight: 650;
        color: #263449;
        margin-bottom: 6px;
    }

    .account-title p {
        color: #7b8798;
        font-size: 14px;
        margin: 0;
    }

    .account-layout {
        display: grid;
        grid-template-columns: 1.25fr 0.85fr;
        gap: 22px;
        align-items: stretch;
    }

    .account-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 13px;
        box-shadow: 0 3px 14px rgba(30, 50, 80, 0.04);
        overflow: hidden;
    }

    .account-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .account-card-header .header-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #edf4ff;
        color: #1769d2;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .account-card-header h5 {
        font-size: 17px;
        font-weight: 650;
        color: #263449;
        margin: 0;
    }

    .account-card-header p {
        font-size: 12px;
        color: #8993a2;
        margin: 3px 0 0;
    }

    .account-card-body {
        padding: 25px;
    }

    .profile-summary {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 0 0 22px;
        margin-bottom: 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .profile-avatar {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #eaf2ff;
        color: #1769d2;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .profile-summary h6 {
        font-size: 16px;
        font-weight: 650;
        color: #263449;
        margin: 0 0 5px;
    }

    .profile-summary span {
        color: #8993a2;
        font-size: 13px;
    }

    .account-form .form-label,
    .password-form .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #465367;
        margin-bottom: 7px;
    }

    .account-form .form-control,
    .password-form .form-control {
        height: 42px;
        border: 1px solid #dfe5ed;
        border-radius: 7px;
        font-size: 13px;
        padding: 9px 12px;
        color: #344054;
    }

    .account-form .form-control:focus,
    .password-form .form-control:focus {
        border-color: #80b2f5;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.08);
    }

    .account-form .form-control::placeholder,
    .password-form .form-control::placeholder {
        color: #aab2bf;
    }

    .account-form .form-group {
        margin-bottom: 18px;
    }

    .account-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 10px;
        padding-top: 18px;
        border-top: 1px solid #edf0f5;
    }

    .account-actions .btn,
    .password-form .btn {
        font-size: 13px;
        font-weight: 600;
        border-radius: 7px;
        padding: 10px 16px;
    }

    .password-description {
        font-size: 13px;
        color: #8993a2;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .password-form .form-group {
        margin-bottom: 20px;
    }

    .password-form .input-group {
        flex-wrap: nowrap;
    }

    .password-form .input-group .form-control {
        border-radius: 7px 0 0 7px;
    }

    .password-form .input-group-text {
        background: #fff;
        border: 1px solid #dfe5ed;
        border-left: 0;
        border-radius: 0 7px 7px 0;
        color: #8491a3;
        cursor: pointer;
        width: 43px;
        justify-content: center;
    }

    .password-form .input-group-text:hover {
        color: #1769d2;
    }

    .password-form .input-group-text i {
        font-size: 16px;
    }

    .password-form .btn {
        width: 100%;
        margin-top: 8px;
        height: 42px;
    }

    .password-note {
        display: flex;
        gap: 8px;
        align-items: flex-start;
        background: #f5f8fd;
        border-radius: 8px;
        padding: 12px;
        margin-top: 22px;
        font-size: 12px;
        line-height: 1.5;
        color: #78869a;
    }

    .password-note i {
        color: #1769d2;
        font-size: 15px;
    }

    .password-alert {
        font-size: 13px;
        border-radius: 7px;
    }

    @media (max-width: 768px) {
        .account-layout {
            grid-template-columns: 1fr;
        }

        .account-page {
            padding: 30px 15px;
        }
    }

    @media (max-width: 480px) {
        .account-card-body {
            padding: 18px;
        }

        .account-actions {
            flex-direction: column-reverse;
        }

        .account-actions .btn {
            width: 100%;
        }
    }
    /* Nút lưu thay đổi và đổi mật khẩu */
.account-actions .btn,
.password-form .btn {
    border-radius: 7px;
    padding: 10px 18px;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.25s ease;
}

/* Nút chính */
.account-actions .btn-primary,
.password-form .btn-primary {
    background: #2563eb;
    border: 1px solid #2563eb;
    color: #fff;
}

.account-actions .btn-primary:hover,
.password-form .btn-primary:hover {
    background: #174fc4;
    border-color: #174fc4;
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
    transform: translateY(-2px);
}

/* Nút quay lại */
.account-actions .btn-outline-secondary {
    background: #fff;
    border: 1px solid #d9e0e9;
    color: #64748b;
}

.account-actions .btn-outline-secondary:hover {
    background: #f1f5f9;
    border-color: #aebccc;
    color: #334155;
}

/* Hiệu ứng khi nhấn */
.account-actions .btn:active,
.password-form .btn:active {
    transform: scale(0.97);
    box-shadow: none;
}
</style>

<div class="account-page">
    <div class="account-container">

        <div class="account-title">
            <h3>Tài khoản của tôi</h3>
            <p>Quản lý thông tin cá nhân và bảo mật tài khoản của bạn.</p>
        </div>

        <div class="account-layout">

            <!-- CỘT TRÁI: THÔNG TIN CÁ NHÂN -->
            <div class="account-card">

                <div class="account-card-header">
                    <!-- <div class="header-icon">
                        <i class="bi bi-person"></i>
                    </div> -->

                    <div>
                        <h5>Thông tin cá nhân</h5>
                        <p>Cập nhật thông tin tài khoản của bạn</p>
                    </div>
                </div>

                <div class="account-card-body">

                    <div class="profile-summary">
                        <!-- <div class="profile-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div> -->

                        <div>
                            <h6><?= htmlspecialchars($nguoiDung["hoTen"] ?? "") ?></h6>
                            <span><?= htmlspecialchars($nguoiDung["email"] ?? "") ?></span>
                        </div>
                    </div>

                    <form class="account-form"
                          action="/TiMiShop/index.php?url=NguoiDung/capNhatTaiKhoan"
                          method="POST">

                        <div class="row">

                            <div class="col-md-6 form-group">
                                <label class="form-label">Họ và tên</label>
                                <input type="text"
                                       name="hoTen"
                                       class="form-control"
                                       value="<?= htmlspecialchars($nguoiDung["hoTen"] ?? "") ?>"
                                       placeholder="Nhập họ tên"
                                       required>
                            </div>

                            <div class="col-md-6 form-group">
                                <label class="form-label">Email</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="<?= htmlspecialchars($nguoiDung["email"] ?? "") ?>"
                                       placeholder="Nhập email"
                                       required
                                       readonly
                                       >
                            </div>

                            <div class="col-md-6 form-group">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text"
                                       name="sdt"
                                       class="form-control"
                                       value="<?= htmlspecialchars($nguoiDung["sdt"] ?? "") ?>"
                                       placeholder="Nhập số điện thoại"
                                       required>
                            </div>

                            <div class="col-md-6 form-group">
                                <label class="form-label">Địa chỉ</label>
                                <input type="text"
                                       name="diaChi"
                                       class="form-control"
                                       value="<?= htmlspecialchars($nguoiDung["diaChi"] ?? "") ?>"
                                       placeholder="Nhập địa chỉ"
                                       required>
                            </div>

                        </div>

                        <div class="account-actions">
                            <a href="/TiMiShop/index.php?url=KhachHang/index"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Quay lại
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check2 me-1"></i>
                                Lưu thay đổi
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- CỘT PHẢI: ĐỔI MẬT KHẨU -->
            <div class="account-card">

                <div class="account-card-header">
                    <!-- <div class="header-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div> -->

                    <div>
                        <h5>Bảo mật tài khoản</h5>
                        <p>Thay đổi mật khẩu đăng nhập</p>
                    </div>
                </div>

                <div class="account-card-body">

                    <p class="password-description">
                        Tạo mật khẩu mới để bảo vệ tài khoản của bạn.
                        Mật khẩu cần có ít nhất 8 ký tự.
                    </p>

                    <?php if ($thongBaoMatKhau): ?>
                        <div class="alert alert-<?= htmlspecialchars($thongBaoMatKhau["loai"] ?? "info") ?> alert-dismissible fade show password-alert"
                             role="alert">

                            <?= htmlspecialchars($thongBaoMatKhau["noiDung"] ?? "") ?>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert">
                            </button>
                        </div>
                    <?php endif; ?>

                    <form class="password-form"
                          action="/TiMiShop/index.php?url=NguoiDung/doiMatKhau"
                          method="POST">

                        <div class="form-group">
                            <label class="form-label">Mật khẩu mới</label>

                            <div class="input-group">
                                <input type="password"
                                       name="matKhauMoi"
                                       id="matKhauMoi"
                                       class="form-control"
                                       minlength="8"
                                       placeholder="Nhập mật khẩu mới"
                                       required>

                                <span class="input-group-text"
                                      onclick="anHienMatKhau('matKhauMoi', 'matMoiIcon')">
                                    <i class="bi bi-eye" id="matMoiIcon"></i>
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Xác nhận mật khẩu mới</label>

                            <div class="input-group">
                                <input type="password"
                                       name="xacNhanMatKhau"
                                       id="xacNhanMatKhau"
                                       class="form-control"
                                       minlength="8"
                                       placeholder="Nhập lại mật khẩu mới"
                                       required>

                                <span class="input-group-text"
                                      onclick="anHienMatKhau('xacNhanMatKhau', 'xacNhanIcon')">
                                    <i class="bi bi-eye" id="xacNhanIcon"></i>
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-key me-1"></i>
                            Đổi mật khẩu
                        </button>

                    </form>

                    <div class="password-note">
                        <i class="bi bi-info-circle"></i>
                        <span>Hãy sử dụng mật khẩu dễ nhớ với bạn nhưng khó đoán đối với người khác.</span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function anHienMatKhau(idInput, idIcon) {
        const input = document.getElementById(idInput);
        const icon = document.getElementById(idIcon);

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    }
</script>

