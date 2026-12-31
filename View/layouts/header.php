<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$hoTen = $_SESSION["hoTen"] ?? "Người dùng";
$vaiTro = $_SESSION["vaiTro"] ?? "";

// Layout này chỉ dành cho admin và nhân viên
if (!in_array($vaiTro, ["admin", "nhanvien"], true)) {
    if ($vaiTro === "user") {
        header("Location: /TiMiShop/index.php?url=KhachHang/index");
    } else {
        header("Location: /TiMiShop/index.php?url=NguoiDung/login");
    }
    exit;
}

$tenVaiTro = ($vaiTro === "admin")
    ? "Quản trị viên"
    : "Nhân viên";

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TiMi Shop - Quản trị</title>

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
            background-color: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #0d6efd;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
        }

        .logo {
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 25px;
            color: white;
            font-size: 23px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .menu {
            padding: 20px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,.85);
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 5px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,.18);
            color: white;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            min-height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 30px;
        }

        .content {
            padding: 30px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 600;
        }

        .page-description {
            color: #6c757d;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        .table thead th {
            background: #f8f9fa;
        }

        .btn,
        .form-control {
            border-radius: 7px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
            }

            .content {
                padding: 15px;
            }

            .topbar {
                padding: 12px 15px;
            }
        }
    </style>
</head>

<body>

<?php require_once __DIR__ . "/sidebar.php"; ?>

<div class="main">

    <div class="topbar">

        <span class="text-muted">
            <?= $vaiTro === "admin" ? "Trang quản trị" : "Trang nhân viên" ?>
        </span>

        <div class="d-flex align-items-center gap-2">

            <i class="bi bi-bell fs-5 text-secondary"></i>

            <div
                class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                style="width: 38px; height: 38px; flex-shrink: 0;"
            >
                <?= htmlspecialchars(mb_strtoupper(mb_substr($hoTen, 0, 1, "UTF-8"), "UTF-8")) ?>
            </div>

            <div>
                <div class="fw-semibold">
                    <?= htmlspecialchars($hoTen) ?>
                </div>

                <small class="text-muted">
                    <?= htmlspecialchars($tenVaiTro) ?>
                </small>
            </div>

            <a
                href="/TiMiShop/index.php?url=NguoiDung/dangXuat"
                class="btn btn-outline-danger btn-sm ms-2"
                onclick="return confirm('Bạn có chắc muốn đăng xuất không?');"
            >
                <i class="bi bi-box-arrow-right"></i>
                Đăng xuất
            </a>

        </div>
    </div>

    <div class="content">

