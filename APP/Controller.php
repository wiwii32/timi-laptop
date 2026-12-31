<?php

class Controller
{
    public function model(string $modelName)
    {
        $modelFile = __DIR__ . "/../Models/" . $modelName . ".php";

        if (file_exists($modelFile)) {
            require_once $modelFile;

            return new $modelName();
        }

        return null;
    }

    public function view($view, $data = [])
    {
        $viewFile = __DIR__ . "/../View/" . $view . ".php";

        if (file_exists($viewFile)) {
            extract($data);

            require_once $viewFile;
        } else {
            echo "ERROR";
        }
    }

    // =========================
    // KIỂM TRA QUYỀN
    // =========================
//  Kiểm tra người dùng đã đăng nhập chưa và có đủ quyền thực hiện chức năng hay không
// Ở bài có 3 vai trò: admin, nhanvien và user
// admin	Quản lý toàn bộ hệ thống
// nhanvien	Quản lý một số chức năng
// user	Mua hàng, xem đơn hàng cá nhân

    public function checkRole($roles)
    {
        // 1. Kiểm tra và khởi động session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Chưa đăng nhập
        if (
            !isset($_SESSION["maND"]) ||
            (int) $_SESSION["maND"] <= 0
        ) {
            $this->thongBao("Bạn chưa đăng nhập. Vui lòng đăng nhập lại.");
        }

        // Chuyển quyền thành mảng nếu chỉ truyền một quyền
        if (!is_array($roles)) {
            $roles = [$roles];
        }

        // Lấy vai trò từ session
        $vaiTro = $_SESSION["vaiTro"] ?? "";

        // Chuẩn hóa dữ liệu
        // strtolower: chuyển về chữ thường
        $vaiTro = strtolower(trim((string) $vaiTro));

        // Kiểm tra quyền
        if (!in_array($vaiTro, $roles, true)) {
            $this->thongBao(
                "Tài khoản của bạn không có quyền thực hiện chức năng này."
            );
        }
    }
    
    // =========================
    // THÔNG BÁO
    // =========================

    public function thongBao($message)
    {
        echo '
        <!DOCTYPE html>
        <html lang="vi">

        <head>
            <meta charset="UTF-8">

            <meta
                name="viewport"
                content="width=device-width, initial-scale=1.0"
            >

            <title>Thông báo - TiMi Shop</title>

            <link
                href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
                rel="stylesheet"
            >

            <link
                href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
                rel="stylesheet"
            >

            <style>
                body {
                    margin: 0;
                    min-height: 100vh;
                    background: rgba(0, 0, 0, 0.35);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-family: Arial, sans-serif;
                }

                .thong-bao {
                    width: 400px;
                    background: white;
                    border-radius: 15px;
                    padding: 35px 30px;
                    text-align: center;
                    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
                    animation: hienLen 0.25s ease;
                }

                .icon-thong-bao {
                    width: 65px;
                    height: 65px;
                    margin: 0 auto 20px;
                    border-radius: 50%;
                    background: #fff3cd;
                    color: #ffc107;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 30px;
                }

                .thong-bao h4 {
                    margin-bottom: 10px;
                    font-weight: 600;
                }

                .thong-bao p {
                    color: #6c757d;
                    margin-bottom: 25px;
                }

                .thong-bao button {
                    min-width: 120px;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 8px;
                    background: #0d6efd;
                    color: white;
                    font-weight: 500;
                    cursor: pointer;
                    transition: 0.2s;
                }

                .thong-bao button:hover {
                    background: #0b5ed7;
                }

                @keyframes hienLen {
                    from {
                        opacity: 0;
                        transform: scale(0.9);
                    }

                    to {
                        opacity: 1;
                        transform: scale(1);
                    }
                }
            </style>
        </head>

        <body>

            <div class="thong-bao">

                <div class="icon-thong-bao">
                    <i class="bi bi-exclamation-lg"></i>
                </div>

                <h4>
                    Không có quyền
                </h4>

                <p>
                    ' . htmlspecialchars($message) . '
                </p>

                <button onclick="quayLai()">
                    Đã hiểu
                </button>

            </div>

            // <script>
            //     function quayLai()
            //     {
            //         const vaiTro = <?= json_encode($_SESSION["vaiTro"] ?? "") ?>;

            //         if (vaiTro === "admin") {
            //             window.location.href =
            //                 "/TiMiShop/index.php?url=DanhMuc/index";
            //         } else if (vaiTro === "nhanvien") {
            //             window.location.href =
            //                 "/TiMiShop/index.php?url=TonKho/index";
            //         } else if (vaiTro === "user") {
            //             window.location.href =
            //                 "/TiMiShop/index.php?url=KhachHang/index";
            //         } else {
            //             window.location.href =
            //                 "/TiMiShop/index.php?url=NguoiDung/login";
            //         }
            //     }
            // </script>

<script>
    function quayLai()
    {
        if (document.referrer &&
            new URL(document.referrer).origin === window.location.origin) {
            window.location.href = document.referrer;
        } else {
            window.location.href =
                "/TiMiShop/index.php?url=SanPham/index";
        }
    }
</script>

        </body>
        </html>
        ';

        exit;
    }
}

    

