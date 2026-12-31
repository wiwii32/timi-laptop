<?php

$e = function ($giaTri) {
    return htmlspecialchars((string)($giaTri ?? ""), ENT_QUOTES, "UTF-8");
};

$donHang = $donHang ?? [];
$danhSach = $danhSach ?? [];

$maDH = (int)($donHang["maDH"] ?? 0);

// =========================
// TRẠNG THÁI ĐƠN HÀNG
// =========================

$nhanTrangThai = [
    "cho_xac_nhan" => "Chờ xác nhận",
    "da_xac_nhan" => "Đã xác nhận",
    "dang_xu_ly" => "Đang xử lý",
    "dang_giao" => "Đang giao hàng",
    "da_giao" => "Đã giao hàng",
    "da_nhan_hang" => "Đã nhận hàng",
    "da_huy" => "Đã hủy"
];

$trangThai = $donHang["trangThai"] ?? "";

$tenTrangThai = $nhanTrangThai[$trangThai] ?? "Không xác định";

$mauTrangThai = "secondary";

if ($trangThai === "da_huy") {
    $mauTrangThai = "danger";
} elseif (in_array($trangThai, ["da_giao", "da_nhan_hang"], true)) {
    $mauTrangThai = "success";
} elseif ($trangThai === "dang_giao") {
    $mauTrangThai = "primary";
} elseif (in_array($trangThai, [
    "cho_xac_nhan",
    "da_xac_nhan",
    "dang_xu_ly"
], true)) {
    $mauTrangThai = "warning";
}

// Chỉ cho phép xác nhận khi đơn đã giao
$duocXacNhan = $trangThai === "da_giao";

// =========================
// PHƯƠNG THỨC THANH TOÁN
// =========================

$phuongThuc = $donHang["phuongThucTT"] ?? "";

$tenPhuongThuc = [
    "truc_tiep" => "COD - Thanh toán khi nhận hàng",
    "cod" => "COD - Thanh toán khi nhận hàng",
    "vnpay" => "Thanh toán qua VNPAY",
    "truc_tuyen" => "Thanh toán qua VNPAY"
][$phuongThuc] ?? "Không xác định";

$trangThaiTT = $donHang["trangThaiTT"] ?? "";

$tenTrangThaiTT = [
    "chua_thanh_toan" => "Chưa thanh toán",
    "da_thanh_toan" => "Đã thanh toán",
    "that_bai" => "Thanh toán thất bại",
    "hoan_tien" => "Đã hoàn tiền"
][$trangThaiTT] ?? "Không xác định";

// =========================
// TÍNH TOÁN VÀ ĐỊNH DẠNG
// =========================

$tongSoLuong = 0;

foreach ($danhSach as $sp) {
    $tongSoLuong += (int)($sp["soLuong"] ?? 0);
}

$ngayDat = !empty($donHang["ngayDat"])
    ? date("d/m/Y H:i", strtotime($donHang["ngayDat"]))
    : "Không có thông tin";

$ngayHuy = !empty($donHang["ngayHuy"])
    ? date("d/m/Y H:i", strtotime($donHang["ngayHuy"]))
    : "";

$tienHang = (float)($donHang["tienHang"] ?? 0);
$tienGiam = (float)($donHang["tienGiam"] ?? 0);
$phiShip = (float)($donHang["phiShip"] ?? 0);
$tongTien = (float)($donHang["tongTien"] ?? 0);

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Chi tiết đơn hàng #<?= $maDH ?> - TiMi Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            color: #253047;
            font-family: Arial, sans-serif;
        }

        .shop-navbar {
            background: #fff;
            border-bottom: 1px solid #e8edf3;
        }

        .shop-logo {
            color: #1769ff;
            font-size: 25px;
            font-weight: 800;
            text-decoration: none;
        }

        .page-container {
            max-width: 1000px;
            margin: 32px auto;
        }

        .order-card {
            background: #fff;
            border: 1px solid #e8edf3;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 4px 18px rgba(31, 45, 61, .035);
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 18px;
            color: #172033;
        }

        .muted {
            color: #778397;
        }

        .info-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #edf4ff;
            color: #1769ff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 19px;
        }

        .product-image {
            width: 82px;
            height: 82px;
            object-fit: contain;
            background: #f8fafc;
            border: 1px solid #edf0f4;
            border-radius: 12px;
            padding: 6px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 13px;
        }

        .total-row {
            border-top: 1px dashed #dce3ec;
            padding-top: 18px;
            margin-top: 18px;
        }

        .total-price {
            font-size: 25px;
            font-weight: 800;
            color: #dc3545;
        }

        .cancel-box {
            background: #fff1f2;
            color: #9f1239;
            border: 1px solid #ffe0e4;
            border-radius: 12px;
            padding: 16px;
        }

        .btn-shop {
            background: #1769ff;
            color: #fff;
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
            text-decoration: none;
            border: none;
        }

        .btn-shop:hover {
            background: #0755dc;
            color: #fff;
        }

        .btn-confirm {
            background: #198754;
            color: #fff;
            border-radius: 10px;
            padding: 12px 22px;
            font-weight: 600;
            border: none;
        }

        .btn-confirm:hover {
            background: #157347;
            color: #fff;
        }

        .btn-back {
            color: #1769ff;
            text-decoration: none;
            font-weight: 600;
        }

        .confirm-box {
            background: #effaf3;
            border: 1px solid #d5f0df;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 576px) {
            .page-container {
                margin: 18px 12px;
            }

            .order-card {
                padding: 17px;
            }

            .total-price {
                font-size: 21px;
            }

            .product-image {
                width: 65px;
                height: 65px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->

<nav class="navbar shop-navbar py-3">
    <div class="container">

        <a class="shop-logo" href="/TiMiShop/index.php?url=KhachHang/index">
            <i class="bi bi-phone"></i> TiMi Shop
        </a>

        <a href="/TiMiShop/index.php?url=DonHang/index"
           class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-receipt me-1"></i>
            Đơn hàng của tôi
        </a>

    </div>
</nav>

<main class="container page-container">

    <!-- TIÊU ĐỀ -->

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">

        <a href="/TiMiShop/index.php?url=DonHang/index" class="btn-back">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại đơn hàng
        </a>

        <span class="muted small">
            Mã đơn hàng: <strong>#<?= $maDH ?></strong>
        </span>

    </div>

    <!-- THÔNG TIN ĐƠN HÀNG -->

    <div class="order-card">

        <div class="d-flex align-items-center gap-3 flex-wrap">

            <div class="info-icon">
                <i class="bi bi-receipt"></i>
            </div>

            <div class="flex-grow-1">
                <h4 class="fw-bold mb-1">
                    Chi tiết đơn hàng #<?= $maDH ?>
                </h4>

                <div class="muted small">
                    Ngày đặt: <?= $e($ngayDat) ?>
                </div>
            </div>

            <span class="badge text-bg-<?= $mauTrangThai ?> rounded-pill px-3 py-2">
                <?= $e($tenTrangThai) ?>
            </span>

        </div>

    </div>

    <!-- THÔNG TIN NHẬN HÀNG -->

    <div class="order-card">

        <h5 class="section-title">
            <i class="bi bi-geo-alt me-2 text-primary"></i>
            Thông tin nhận hàng
        </h5>

        <div class="d-flex gap-3 mb-3">

            <div class="info-icon">
                <i class="bi bi-person"></i>
            </div>

            <div>
                <div class="fw-semibold">
                    <?= $e($donHang["tenNguoiNhan"] ?? "") ?>
                </div>

                <div class="muted small mt-1">
                    <i class="bi bi-telephone me-1"></i>
                    <?= $e($donHang["sdt"] ?? "") ?>
                </div>
            </div>

        </div>

        <div class="d-flex gap-3">

            <div class="info-icon">
                <i class="bi bi-house-door"></i>
            </div>

            <div>
                <div class="fw-semibold">Địa chỉ giao hàng</div>

                <div class="muted mt-1">
                    <?= $e($donHang["diaChi"] ?? "") ?>
                </div>
            </div>

        </div>

        <?php if (!empty($donHang["ghiChu"])): ?>

            <div class="mt-4 p-3 rounded-3" style="background:#f8fafc">

                <div class="fw-semibold small mb-1">
                    <i class="bi bi-chat-left-text me-1"></i>
                    Ghi chú
                </div>

                <div class="muted">
                    <?= nl2br($e($donHang["ghiChu"])) ?>
                </div>

            </div>

        <?php endif; ?>

    </div>

    <!-- DANH SÁCH SẢN PHẨM -->

    <div class="order-card">

        <h5 class="section-title">
            <i class="bi bi-box-seam me-2 text-primary"></i>
            Sản phẩm trong đơn hàng

            <span class="muted fw-normal small">
                (<?= $tongSoLuong ?> sản phẩm)
            </span>
        </h5>

        <?php if (empty($danhSach)): ?>

            <div class="text-center muted py-4">
                Không có sản phẩm trong đơn hàng.
            </div>

        <?php else: ?>

            <?php foreach ($danhSach as $sp): ?>

                <?php
                $hinhAnh = $sp["hinhAnh"] ?? "";

                if (
                    $hinhAnh !== "" &&
                    !preg_match("~^https?://~i", $hinhAnh)
                ) {
                    $hinhAnh = "/TiMiShop/" . ltrim($hinhAnh, "/");
                }
                ?>

                <div class="d-flex align-items-center gap-3 py-3">

                    <?php if ($hinhAnh !== ""): ?>

                        <img
                            src="<?= $e($hinhAnh) ?>"
                            alt="<?= $e($sp["tenSP"] ?? "Sản phẩm") ?>"
                            class="product-image"
                        >

                    <?php else: ?>

                        <div class="product-image d-flex align-items-center justify-content-center">
                            <i class="bi bi-phone fs-2 text-secondary"></i>
                        </div>

                    <?php endif; ?>

                    <div class="flex-grow-1">

                        <div class="fw-semibold mb-1">
                            <?= $e($sp["tenSP"] ?? "") ?>
                        </div>

                        <div class="muted small mb-1">
                            Mã sản phẩm: <?= $e($sp["maSP"] ?? "") ?>
                        </div>

                        <div class="muted small">

                            Đơn giá:
                            <?= number_format((float)($sp["gia"] ?? 0), 0, ",", ".") ?>đ

                            <span class="mx-1">·</span>

                            SL:
                            <?= (int)($sp["soLuong"] ?? 0) ?>

                        </div>

                    </div>

                    <div class="fw-bold text-end text-nowrap">
                        <?= number_format((float)($sp["thanhTien"] ?? 0), 0, ",", ".") ?>đ
                    </div>

                </div>

                <hr class="my-0" style="border-color:#edf0f4">

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <!-- THANH TOÁN -->

    <div class="order-card">

        <h5 class="section-title">
            <i class="bi bi-wallet2 me-2 text-primary"></i>
            Thanh toán đơn hàng
        </h5>

        <div class="summary-row">
            <span class="muted">Tiền hàng</span>

            <span class="fw-medium">
                <?= number_format($tienHang, 0, ",", ".") ?>đ
            </span>
        </div>

        <div class="summary-row">
            <span class="muted">Giảm giá</span>

            <span class="fw-medium text-success">
                -<?= number_format($tienGiam, 0, ",", ".") ?>đ
            </span>
        </div>

        <div class="summary-row">
            <span class="muted">Phí vận chuyển</span>

            <span class="fw-medium">
                <?= number_format($phiShip, 0, ",", ".") ?>đ
            </span>
        </div>

        <div class="total-row">

            <div class="d-flex justify-content-between align-items-center gap-3">

                <span class="fw-bold">Tổng thanh toán</span>

                <span class="total-price">
                    <?= number_format($tongTien, 0, ",", ".") ?>đ
                </span>

            </div>

        </div>

        <div class="rounded-3 p-3 mt-4" style="background:#f8fafc">

            <div class="d-flex align-items-start gap-2 mb-2">

                <i class="bi bi-credit-card text-primary fs-5"></i>

                <div>
                    <div class="small muted">Phương thức thanh toán</div>

                    <div class="fw-semibold">
                        <?= $e($tenPhuongThuc) ?>
                    </div>
                </div>

            </div>

            <div class="d-flex align-items-start gap-2">

                <i class="bi bi-shield-check text-primary fs-5"></i>

                <div>
                    <div class="small muted">Trạng thái thanh toán</div>

                    <div class="fw-semibold">
                        <?= $e($tenTrangThaiTT) ?>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- XÁC NHẬN ĐÃ NHẬN HÀNG -->

    <?php if ($duocXacNhan): ?>

        <div class="confirm-box">

            <div class="d-flex align-items-start gap-3">

                <div class="info-icon" style="background:#dff5e7;color:#198754">
                    <i class="bi bi-box-seam"></i>
                </div>

                <div class="flex-grow-1">

                    <h5 class="fw-bold mb-2">
                        Bạn đã nhận được hàng?
                    </h5>

                    <p class="muted mb-3">
                        Vui lòng kiểm tra sản phẩm trước khi xác nhận.
                        Sau khi xác nhận, đơn hàng sẽ chuyển sang trạng thái
                        đã nhận hàng và không thể xác nhận lại.
                    </p>

                    <form
                        method="POST"
                        action="/TiMiShop/index.php?url=DonHang/xacNhanDaNhanHang/<?= $maDH ?>"
                        onsubmit="return confirm('Bạn xác nhận đã nhận được đầy đủ sản phẩm của đơn hàng này?');"
                    >

                        <button type="submit" class="btn-confirm">
                            <i class="bi bi-check-circle me-1"></i>
                            Xác nhận đã nhận hàng
                        </button>

                    </form>

                </div>

            </div>

        </div>

    <?php elseif ($trangThai === "da_nhan_hang"): ?>

        <div class="alert alert-success rounded-3 mb-4">

            <i class="bi bi-check-circle-fill me-2"></i>

            <strong>Bạn đã xác nhận nhận hàng thành công!</strong>

            <div class="small mt-1">
                Đơn hàng đã hoàn tất. Cảm ơn bạn đã mua sắm tại TiMi Shop.
            </div>

        </div>

    <?php endif; ?>

    <!-- THÔNG BÁO HỦY ĐƠN -->

    <?php if ($trangThai === "da_huy"): ?>

        <div class="cancel-box mb-4">

            <div class="fw-bold mb-2">
                <i class="bi bi-info-circle me-1"></i>
                Đơn hàng đã bị hủy
            </div>

            <?php if (!empty($donHang["lyDoHuy"])): ?>

                <div class="mb-1">
                    <strong>Lý do:</strong>
                    <?= $e($donHang["lyDoHuy"]) ?>
                </div>

            <?php endif; ?>

            <?php if ($ngayHuy !== ""): ?>

                <div class="small">
                    Thời gian hủy: <?= $e($ngayHuy) ?>
                </div>

            <?php endif; ?>

        </div>

    <?php endif; ?>

    <!-- QUAY LẠI -->

    <div class="text-center pb-4">

        <a href="/TiMiShop/index.php?url=DonHang/index" class="btn-shop d-inline-block">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại đơn hàng
        </a>

    </div>

</main>

<footer class="text-center py-4 small muted">
    © <?= date("Y") ?> TiMi Shop · Cảm ơn bạn đã mua sắm!
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
