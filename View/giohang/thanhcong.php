
<?php
$thongBaoEmail = $_SESSION["thongBaoEmail"] ?? "";
unset($_SESSION["thongBaoEmail"]);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

<div class="container mt-5">

    <div class="card text-center shadow-sm">
        <div class="card-body py-5">

            <h2 class="text-success mb-3">
                Đặt hàng thành công!
            </h2>

            <p class="mb-3">
                Cảm ơn bạn đã mua hàng tại TiMiShop.
            </p>

            <?php if (!empty($thongBaoEmail)): ?>
                <div class="alert <?= strpos($thongBaoEmail, "chưa gửi được") !== false ? "alert-warning" : "alert-info" ?> mx-auto" style="max-width: 600px;">
                    <?= htmlspecialchars($thongBaoEmail, ENT_QUOTES, "UTF-8") ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($maDH)): ?>
                <p>
                    Mã đơn hàng:
                    <strong>#<?= htmlspecialchars((string)$maDH, ENT_QUOTES, "UTF-8") ?></strong>
                </p>

                <a
                    href="/TiMiShop/index.php?url=DonHang/chiTiet/<?= (int)$maDH ?>"
                    class="btn btn-success"
                >
                    Xem đơn hàng
                </a>
            <?php endif; ?>

            <a
                href="/TiMiShop/index.php?url=Khachhang/index"
                class="btn btn-primary ms-2"
            >
                Tiếp tục mua hàng
            </a>

            <a
                href="/TiMiShop/index.php?url=DonHang/index"
                class="btn btn-secondary ms-2"
            >
                Đơn hàng của tôi
            </a>

        </div>
    </div>

</div>

</body>
</html>
