<?php
$thongBao = $_SESSION["thongBaoDangNhap"] ?? "";
unset($_SESSION["thongBaoDangNhap"]);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - TiMi Shop</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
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
            transition: 0.2s;
        }

        .password-toggle:hover {
            color: #0d6efd;
        }

        .forgot-password {
            color: #0d6efd;
            font-size: 13px;
            transition: 0.2s;
        }

        .forgot-password:hover {
            color: #084298;
            text-decoration: underline !important;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h3 class="text-center mb-4">
                        Đăng nhập
                    </h3>
<!-- Thông báo đăng nhập thành công -->
                    <?php if (!empty($thongBao)): ?>
                        <div class="alert alert-success text-center py-2 small">
                            <?= htmlspecialchars($thongBao) ?>
                        </div>
                    <?php endif; ?>

                    <form
                        action="/TiMiShop/index.php?url=NguoiDung/xuLyLogin"
                        method="POST"
                    >

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Nhập email của bạn"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Mật khẩu
                            </label>

                            <div class="password-box">

                                <input
                                    type="password"
                                    name="matKhau"
                                    id="matKhau"
                                    class="form-control"
                                    placeholder="Nhập mật khẩu"
                                    required
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    onclick="hienMatKhau()"
                                >
                                    <i
                                        class="bi bi-eye"
                                        id="iconMatKhau"
                                    ></i>
                                </button>

                            </div>

                            <div class="text-end mt-2">

                                <a
                                    href="/TiMiShop/index.php?url=NguoiDung/quenMatKhau"
                                    class="forgot-password text-decoration-none"
                                >
                                    Quên mật khẩu?
                                </a>

                            </div>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Đăng nhập
                        </button>

                        <div class="text-center mt-3">

                            <span class="text-muted">
                                Chưa có tài khoản?
                            </span>

                            <a
                                href="/TiMiShop/index.php?url=NguoiDung/dangKy"
                                class="text-decoration-none"
                            >
                                Đăng ký
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    function hienMatKhau()
    {
        const matKhau = document.getElementById("matKhau");
        const icon = document.getElementById("iconMatKhau");

        if (matKhau.type === "password") {

            matKhau.type = "text";

            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");

        } else {

            matKhau.type = "password";

            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");

        }
    }
</script>

</body>
</html>
