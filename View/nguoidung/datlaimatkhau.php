<?php
$thongBao = $_SESSION["thongBaoDatLaiMatKhau"] ?? "";
unset($_SESSION["thongBaoDatLaiMatKhau"]);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - TiMi Shop</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        body {
            background: #f5f7fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .password-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border: none;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.07);
            padding: 35px;
        }

        .password-icon {
            width: 65px;
            height: 65px;
            background: #eaf1ff;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
        }

        .password-card h3 {
            font-size: 23px;
            font-weight: 700;
            color: #1e293b;
        }

        .password-card p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 45px;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #6c757d;
            cursor: pointer;
            padding: 5px;
            font-size: 18px;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 7px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
            padding: 11px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #174fc4;
            border-color: #174fc4;
            transform: translateY(-1px);
        }

        .back-login {
            color: #64748b;
            font-size: 14px;
        }

        .back-login:hover {
            color: #2563eb;
        }
    </style>
</head>

<body>

    <div class="password-card">

        <div class="password-icon">
            <i class="bi bi-shield-lock"></i>
        </div>

        <h3 class="text-center mb-2">
            Đặt lại mật khẩu
        </h3>

        <p class="text-center mb-4">
            Vui lòng nhập mật khẩu mới để tiếp tục sử dụng tài khoản TiMi Shop.
        </p>

        <?php if (!empty($thongBao)): ?>
            <div class="alert alert-danger py-2 small">
                <?= htmlspecialchars($thongBao) ?>
            </div>
        <?php endif; ?>

        <form
            action="/TiMiShop/index.php?url=NguoiDung/xuLyDatLaiMatKhau"
            method="POST"
        >

            <div class="mb-3">

                <label class="form-label">
                    Mật khẩu mới
                </label>

                <div class="password-box">

                    <input
                        type="password"
                        name="matKhauMoi"
                        id="matKhauMoi"
                        class="form-control"
                        placeholder="Nhập mật khẩu mới"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="hienMatKhau('matKhauMoi', 'iconMoi')"
                    >
                        <i class="bi bi-eye" id="iconMoi"></i>
                    </button>

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Xác nhận mật khẩu mới
                </label>

                <div class="password-box">

                    <input
                        type="password"
                        name="xacNhanMatKhau"
                        id="xacNhanMatKhau"
                        class="form-control"
                        placeholder="Nhập lại mật khẩu mới"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="hienMatKhau('xacNhanMatKhau', 'iconXacNhan')"
                    >
                        <i class="bi bi-eye" id="iconXacNhan"></i>
                    </button>

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-primary w-100"
            >
                Xác nhận đổi mật khẩu
            </button>

        </form>

        <div class="text-center mt-4">

            <a
                href="/TiMiShop/index.php?url=NguoiDung/login"
                class="back-login text-decoration-none"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Quay lại đăng nhập
            </a>

        </div>

    </div>

    <script>
        function hienMatKhau(idInput, idIcon)
        {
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

</body>
</html>
