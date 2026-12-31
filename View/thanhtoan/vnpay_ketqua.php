<?php
$maDH = (int) ($maDH ?? 0);
$thanhCong = $thanhCong ?? false;
$thongBao = $thongBao ?? "Không xác định được kết quả thanh toán.";
?>

<style>
    .vnpay-result {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
        background: #f4f7fb;
    }

    .vnpay-card {
        width: 100%;
        max-width: 600px;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(25, 55, 90, 0.09);
    }

    .vnpay-header {
        padding: 35px 25px 25px;
        text-align: center;
        background: linear-gradient(135deg, #edf5ff, #fff);
    }

    .vnpay-icon {
        width: 90px;
        height: 90px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        border-radius: 50%;
        font-size: 45px;
    }

    .vnpay-icon.success {
        color: #198754;
        background: #d9f5e5;
    }

    .vnpay-icon.failed {
        color: #dc3545;
        background: #fde2e5;
    }

    .vnpay-title {
        margin-bottom: 10px;
        font-size: 27px;
        font-weight: 700;
        color: #243247;
    }

    .vnpay-subtitle {
        margin: 0;
        color: #748094;
        font-size: 15px;
        line-height: 1.7;
    }

    .vnpay-body {
        padding: 25px 30px 32px;
    }

    .vnpay-order {
        padding: 18px 20px;
        border: 1px solid #e5ebf3;
        border-radius: 12px;
        background: #f9fbfe;
    }

    .vnpay-order-label {
        color: #7b8798;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .vnpay-order-code {
        color: #1769d2;
        font-size: 22px;
        font-weight: 700;
    }

    .vnpay-message {
        margin: 20px 0 0;
        color: #536174;
        font-size: 14px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .vnpay-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 25px;
    }

    .vnpay-btn {
        flex: 1;
        min-width: 180px;
        padding: 12px 18px;
        border-radius: 9px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        transition: 0.2s;
    }

    .vnpay-btn-primary {
        color: #fff;
        background: #1769d2;
        border: 1px solid #1769d2;
    }

    .vnpay-btn-primary:hover {
        color: #fff;
        background: #0e54b5;
    }

    .vnpay-btn-outline {
        color: #40516a;
        background: #fff;
        border: 1px solid #d9e1ec;
    }

    .vnpay-btn-outline:hover {
        color: #1769d2;
        border-color: #1769d2;
    }

    .vnpay-footer {
        padding-top: 20px;
        margin-top: 25px;
        border-top: 1px solid #edf0f5;
        text-align: center;
        color: #929dad;
        font-size: 12px;
    }

    @media (max-width: 576px) {
        .vnpay-title {
            font-size: 23px;
        }

        .vnpay-body {
            padding: 22px 18px;
        }

        .vnpay-actions {
            flex-direction: column;
        }

        .vnpay-btn {
            width: 100%;
        }
    }
</style>

<div class="vnpay-result">
    <div class="vnpay-card">

        <div class="vnpay-header">
            <?php if ($thanhCong): ?>
                <div class="vnpay-icon success">
                    <i class="bi bi-check-lg"></i>
                </div>

                <h2 class="vnpay-title">
                    Thanh toán thành công!
                </h2>

                <p class="vnpay-subtitle">
                    Cảm ơn bạn đã mua sắm tại TiMi Shop.
                    Đơn hàng của bạn đã được thanh toán.
                </p>
            <?php else: ?>
                <div class="vnpay-icon failed">
                    <i class="bi bi-x-lg"></i>
                </div>

                <h2 class="vnpay-title">
                    Thanh toán chưa hoàn tất
                </h2>

                <p class="vnpay-subtitle">
                    Giao dịch chưa được xác nhận thành công.
                    Vui lòng kiểm tra lại trạng thái đơn hàng.
                </p>
            <?php endif; ?>
        </div>

        <div class="vnpay-body">
            <?php if ($maDH > 0): ?>
                <div class="vnpay-order">
                    <div class="vnpay-order-label">
                        MÃ ĐƠN HÀNG
                    </div>

                    <div class="vnpay-order-code">
                        #<?= $maDH ?>
                    </div>
                </div>
            <?php endif; ?>

            <p class="vnpay-message">
                <?= htmlspecialchars(
                    $thongBao,
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>
            </p>

            <div class="vnpay-actions">
                <a href="/TiMiShop/index.php?url=DonHang/index"
                   class="vnpay-btn vnpay-btn-primary">
                    <i class="bi bi-receipt me-1"></i>
                    Xem đơn hàng
                </a>

                <a href="/TiMiShop/index.php?url=SanPham/index"
                   class="vnpay-btn vnpay-btn-outline">
                    <i class="bi bi-bag me-1"></i>
                    Tiếp tục mua sắm
                </a>
            </div>

            <div class="vnpay-footer">
                <i class="bi bi-shield-check me-1"></i>
                TiMi Shop · Cảm ơn bạn đã tin tưởng!
            </div>
        </div>

    </div>
</div>
