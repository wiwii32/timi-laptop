
<?php
$thanhCong = $thanhCong ?? false;
$thongBao = $thongBao ?? "Không thể xác nhận đơn hàng.";
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận đơn hàng - TiMi Shop</title>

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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f7fa;
            font-family: Arial, sans-serif;
        }

        .xac-nhan {
            width: 450px;
            max-width: 92%;
            background: white;
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        }

        .icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .thanh-cong {
            color: #198754;
        }

        .that-bai {
            color: #dc3545;
        }
    </style>
</head>

<body>

    <div class="xac-nhan">

        <?php if ($thanhCong): ?>

            <div class="icon thanh-cong">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <h3 class="text-success">Xác nhận thành công!</h3>

        <?php else: ?>

            <div class="icon that-bai">
                <i class="bi bi-x-circle-fill"></i>
            </div>

            <h3 class="text-danger">Không thể xác nhận</h3>

        <?php endif; ?>

        <p class="text-secondary mt-3">
            <?= htmlspecialchars($thongBao, ENT_QUOTES, "UTF-8") ?>
        </p>

        <a
            href="/TiMiShop/index.php?url=SanPham/index"
            class="btn btn-primary mt-3"
        >
            <i class="bi bi-house-door"></i>
            Về trang chủ
        </a>

    </div>

</body>
</html>
