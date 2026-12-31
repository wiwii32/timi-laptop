<?php
$thongBao = $_SESSION["thongBaoQuenMatKhau"] ?? "";
unset($_SESSION["thongBaoQuenMatKhau"]);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - TiMi Shop</title>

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

        .forgot-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border: none;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.07);
            padding: 35px;
        }

        .forgot-icon {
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

        .forgot-card h3 {
            font-size: 23px;
            font-weight: 700;
            color: #1e293b;
        }

        .forgot-card p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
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
            transition: 0.2s;
        }

        .back-login:hover {
            color: #2563eb;
        }
    </style>
</head>

<body>

    <div class="forgot-card">

        <div class="forgot-icon">
            <i class="bi bi-lock"></i>
        </div>

        <h3 class="text-center mb-2">
            Quên mật khẩu?
        </h3>

        <p class="text-center mb-4">
            Nhập địa chỉ email đã đăng ký tài khoản để tiếp tục đặt lại mật khẩu.
        </p>

        <?php if (!empty($thongBao)): ?>
            <div class="alert alert-danger py-2 small">
                <?= htmlspecialchars($thongBao) ?>
            </div>
        <?php endif; ?>

        <form
            action="/TiMiShop/index.php?url=NguoiDung/xuLyQuenMatKhau"
            method="POST"
        >

            <div class="mb-4">

                <label class="form-label">
                    Địa chỉ email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Nhập email của bạn"
                    required
                >

            </div>

            <button
                type="submit"
                class="btn btn-primary w-100"
            >
                Tiếp tục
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

</body>
</html>
