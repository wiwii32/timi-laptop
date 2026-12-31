<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Giá trị mặc định để tránh lỗi nếu dữ liệu chưa được truyền sang view
$danhSach = $danhSach ?? [];
$tongTien = $tongTien ?? 0;
$tienGiam = $tienGiam ?? 0;
$phiShip = $phiShip ?? 0;
$tongThanhToan = $tongThanhToan ?? ($tongTien - $tienGiam + $phiShip);
$nguoiDung = $nguoiDung ?? [];

function hienThi($giaTri)
{
    return htmlspecialchars((string) ($giaTri ?? ""), ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Xác nhận đặt hàng - TiMi Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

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
            background: #f4f6f9;
            color: #343a40;
        }

        .checkout-box {
            max-width: 1100px;
            margin: 28px auto;
        }

        .page-title {
            color: #0d6efd;
            font-weight: 700;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .card-header {
            background: #fff;
            padding: 14px 18px;
            border-bottom: 1px solid #edf0f3;
        }

        .card-body {
            padding: 16px 18px;
        }

        .form-label {
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-control {
            padding: 9px 11px;
            border-radius: 7px;
        }

        .form-control:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.12);
        }

        .product-item {
            min-height: 76px;
            padding: 8px 0;
        }

        .product-img {
            width: 58px;
            height: 58px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .product-name {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .payment-option {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px;
            margin-bottom: 10px;
            border: 1px solid #dee2e6;
            border-radius: 9px;
            cursor: pointer;
            transition: 0.2s;
        }

        .payment-option:hover {
            border-color: #86b7fe;
            background: #f8fbff;
        }

        .payment-option:has(input:checked) {
            border-color: #0d6efd;
            background: #f0f6ff;
        }

        .payment-option input {
            margin-top: 4px;
            flex-shrink: 0;
        }

        .payment-icon {
            font-size: 23px;
            color: #0d6efd;
            line-height: 1;
        }

        .payment-title {
            font-weight: 600;
            margin-bottom: 3px;
        }

        .payment-description {
            color: #6c757d;
            font-size: 12px;
        }

        .total-amount {
            color: #dc3545;
            font-size: 22px;
            font-weight: 700;
        }

        .btn {
            border-radius: 7px;
        }

        @media (max-width: 767px) {
            .checkout-box {
                margin: 15px auto;
            }

            .product-img {
                width: 45px;
                height: 45px;
            }

            .card-body {
                padding: 13px;
            }

            .product-item {
                font-size: 12px;
            }

            .total-amount {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

<div class="container checkout-box">

    <h3 class="page-title text-center mb-2">
        <i class="bi bi-bag-check"></i>
        Xác nhận đặt hàng
    </h3>

    <p class="text-center text-muted mb-4">
        Vui lòng kiểm tra thông tin trước khi đặt hàng.
    </p>

    <?php if (empty($danhSach)): ?>

        <div class="alert alert-warning text-center">
            <i class="bi bi-cart-x"></i>
            Bạn chưa chọn sản phẩm nào để thanh toán.

            <div class="mt-3">
                <a
                    href="/TiMiShop/index.php?url=GioHang/index"
                    class="btn btn-primary btn-sm"
                >
                    Quay lại giỏ hàng
                </a>
            </div>
        </div>

    <?php else: ?>

        <form
            action="/TiMiShop/index.php?url=GioHang/datHang"
            method="POST"
        >

            <div class="row g-3">

                <!-- CỘT TRÁI: SẢN PHẨM VÀ TỔNG TIỀN -->

                <div class="col-md-7">

                    <div class="card">

                        <div class="card-header">
                            <strong>
                                <i class="bi bi-box-seam text-primary"></i>
                                Sản phẩm đã chọn
                            </strong>
                        </div>

                        <div class="card-body">

                            <?php foreach ($danhSach as $sanPham): ?>

                                <input
                                    type="hidden"
                                    name="chon[]"
                                    value="<?= hienThi($sanPham["maCTGH"] ?? "") ?>"
                                >

                                <div class="row align-items-center product-item">

                                    <!-- Ảnh sản phẩm -->

                                    <div class="col-2">

                                        <?php if (!empty($sanPham["hinhAnh"])): ?>

                                            <img
                                                src="/TiMiShop/<?= hienThi($sanPham["hinhAnh"]) ?>"
                                                class="product-img"
                                                alt="<?= hienThi($sanPham["tenSP"] ?? "Sản phẩm") ?>"
                                            >

                                        <?php else: ?>

                                            <div
                                                class="product-img d-flex align-items-center justify-content-center bg-light"
                                            >
                                                <i class="bi bi-image text-muted"></i>
                                            </div>

                                        <?php endif; ?>

                                    </div>

                                    <!-- Tên sản phẩm -->

                                    <div class="col-4">
                                        <div class="product-name">
                                            <?= hienThi($sanPham["tenSP"] ?? "Sản phẩm") ?>
                                        </div>
                                    </div>

                                    <!-- Đơn giá -->

                                    <div class="col-2 small">
                                        <?= number_format((float) ($sanPham["donGia"] ?? 0), 0, ",", ".") ?>đ
                                    </div>

                                    <!-- Số lượng -->

                                    <div class="col-1 small text-center">
                                        x<?= (int) ($sanPham["soLuong"] ?? 0) ?>
                                    </div>

                                    <!-- Thành tiền -->

                                    <div class="col-3 text-end small fw-bold">
                                        <?= number_format((float) ($sanPham["thanhTien"] ?? 0), 0, ",", ".") ?>đ
                                    </div>

                                </div>

                                <hr class="my-1">

                            <?php endforeach; ?>
                            <!-- MÃ GIẢM GIÁ -->

                            <?php
                            $danhSachMaGiam = $danhSachMaGiam ?? [];
                            ?>

                            <div class="border rounded-3 p-3 mb-3">
                                <label for="maCode" class="form-label fw-bold">
                                    <i class="bi bi-ticket-perforated text-primary"></i>
                                    Mã giảm giá
                                </label>

                                <div class="input-group">
                                    <input
                                        type="text"
                                        id="maCode"
                                        name="maCode"
                                        class="form-control"
                                        placeholder="Nhập mã giảm giá"
                                        maxlength="50"
                                        autocomplete="off"
                                        value="<?= hienThi($maCode ?? "") ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="apDungMa"
                                        value="1"
                                        formaction="/TiMiShop/index.php?url=GioHang/xacNhan"
                                        formmethod="POST"
                                        formnovalidate
                                        class="btn btn-outline-primary"
                                    >
                                        Áp dụng
                                    </button>
                                </div>

                                <?php if (!empty($thongBaoMaGiam)): ?>
                                    <div class="small mt-2 <?= ($tienGiam ?? 0) > 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= hienThi($thongBaoMaGiam) ?>
                                    </div>
                                <?php endif; ?>

                                <hr>

                                <div class="fw-semibold mb-2">
                                    Mã có thể sử dụng cho đơn hàng này
                                </div>

                                <?php if (empty($danhSachMaGiam)): ?>

                                    <div class="text-muted small">
                                        Hiện chưa có mã giảm giá phù hợp với đơn hàng của bạn.
                                    </div>

                                <?php else: ?>

                                    <?php foreach ($danhSachMaGiam as $ma): ?>

                                        <div class="border rounded-3 p-3 mb-2">
                                            <div class="d-flex justify-content-between align-items-start gap-2">

                                                <div>
                                                    <div class="fw-bold text-primary">
                                                        <?= hienThi($ma["maCode"]) ?>
                                                    </div>

                                                    <div class="small text-success fw-semibold">
                                                        <?php if ($ma["loaiGiam"] === "phan_tram"): ?>
                                                            Giảm <?= number_format((float) $ma["giaTriGiam"], 0, ",", ".") ?>%
                                                        <?php else: ?>
                                                            Giảm <?= number_format((float) $ma["giaTriGiam"], 0, ",", ".") ?>đ
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="small text-muted mt-1">
                                                        Đơn tối thiểu:
                                                        <?= number_format((float) ($ma["donToiThieu"] ?? 0), 0, ",", ".") ?>đ
                                                    </div>

                                                    <?php if (
                                                        $ma["loaiGiam"] === "phan_tram" &&
                                                        $ma["giamToiDa"] !== null
                                                    ): ?>
                                                        <div class="small text-muted">
                                                            Giảm tối đa:
                                                            <?= number_format((float) $ma["giamToiDa"], 0, ",", ".") ?>đ
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($ma["tenMa"])): ?>
                                                        <div class="small mt-1">
                                                            <?= hienThi($ma["tenMa"]) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-primary"
                                                    onclick="chonMaGiam('<?= hienThi($ma["maCode"]) ?>')"
                                                >
                                                    Sử dụng
                                                </button>

                                            </div>
                                        </div>

                                    <?php endforeach; ?>

                                <?php endif; ?>
                            </div>

                            <!-- TỔNG KẾT ĐƠN HÀNG -->

                            <div class="mt-3 pt-2">

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tiền hàng:</span>
                                    <span>
                                        <?= number_format((float) $tongTien, 0, ",", ".") ?>đ
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tiền giảm:</span>
                                    <span class="text-success">
                                        -<?= number_format((float) $tienGiam, 0, ",", ".") ?>đ
                                    </span>
                                </div>

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Phí vận chuyển:</span>
                                    <span>
                                        <?= number_format((float) $phiShip, 0, ",", ".") ?>đ
                                    </span>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <strong>Tổng thanh toán:</strong>

                                    <span class="total-amount text-end">
                                        <?= number_format((float) $tongThanhToan, 0, ",", ".") ?>đ
                                    </span>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- CỘT PHẢI: THÔNG TIN NHẬN HÀNG -->

                <div class="col-md-5">

                    <div class="card mb-3">

                        <div class="card-header">
                            <strong>
                                <i class="bi bi-geo-alt text-primary"></i>
                                Thông tin nhận hàng
                            </strong>
                        </div>

                        <div class="card-body">

                            <div class="mb-3">

                                <label for="tenNguoiNhan" class="form-label">
                                    Tên người nhận
                                </label>

                                <input
                                    type="text"
                                    id="tenNguoiNhan"
                                    name="tenNguoiNhan"
                                    class="form-control"
                                    value="<?= hienThi($nguoiDung["hoTen"] ?? "") ?>"
                                    maxlength="100"
                                    autocomplete="name"
                                    required
                                >

                            </div>

                            <div class="mb-3">

                                <label for="sdt" class="form-label">
                                    Số điện thoại
                                </label>

                                <input
                                    type="tel"
                                    id="sdt"
                                    name="sdt"
                                    class="form-control"
                                    value="<?= hienThi($nguoiDung["sdt"] ?? "") ?>"
                                    maxlength="15"
                                    autocomplete="tel"
                                    pattern="[0-9+ ]{9,15}"
                                    title="Vui lòng nhập số điện thoại hợp lệ."
                                    required
                                >

                            </div>

                            <div class="mb-3">

                                <label for="diaChi" class="form-label">
                                    Địa chỉ nhận hàng
                                </label>

                                <textarea
                                    id="diaChi"
                                    name="diaChi"
                                    class="form-control"
                                    rows="3"
                                    maxlength="500"
                                    autocomplete="street-address"
                                    required
                                ><?= hienThi($nguoiDung["diaChi"] ?? "") ?></textarea>

                            </div>

                            <div>

                                <label for="ghiChu" class="form-label">
                                    Ghi chú
                                </label>

                                <textarea
                                    id="ghiChu"
                                    name="ghiChu"
                                    class="form-control"
                                    rows="2"
                                    maxlength="500"
                                    placeholder="Ví dụ: Giao hàng ngoài giờ hành chính..."
                                ></textarea>

                            </div>

                        </div>

                    </div>

                    <!-- PHƯƠNG THỨC THANH TOÁN -->

                    <div class="card">

                        <div class="card-header">
                            <strong>
                                <i class="bi bi-credit-card text-primary"></i>
                                Phương thức thanh toán
                            </strong>
                        </div>

                        <div class="card-body">

                            <!-- COD -->

                            <label for="cod" class="payment-option">

                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="phuongThucTT"
                                    value="truc_tiep"
                                    id="cod"
                                    checked
                                    required
                                >

                                <span class="payment-icon">
                                    <i class="bi bi-cash-coin"></i>
                                </span>

                                <span>
                                    <span class="payment-title d-block">
                                        Thanh toán khi nhận hàng (COD)
                                    </span>

                                    <span class="payment-description">
                                        Nhận hàng rồi thanh toán cho nhân viên giao hàng.
                                    </span>
                                </span>

                            </label>

                            <!-- VNPAY -->

                            <label for="vnpay" class="payment-option mb-0">

                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="phuongThucTT"
                                    value="vnpay"
                                    id="vnpay"
                                    required
                                >

                                <span class="payment-icon">
                                    <i class="bi bi-qr-code"></i>
                                </span>

                                <span>
                                    <span class="payment-title d-block">
                                        Thanh toán trực tuyến qua VNPAY
                                    </span>

                                    <span class="payment-description">
                                        Chuyển đến cổng VNPAY để thanh toán bằng phương thức được hỗ trợ.
                                    </span>
                                </span>

                            </label>

                            <div class="alert alert-light border small mt-3 mb-0">
                                <i class="bi bi-shield-check text-success"></i>
                                Vui lòng kiểm tra tổng tiền và thông tin nhận hàng trước khi xác nhận.
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- NÚT ĐIỀU HƯỚNG -->

            <div class="d-flex justify-content-between align-items-center gap-2 mt-4 mb-4">

                <a
                    href="/TiMiShop/index.php?url=GioHang/index"
                    class="btn btn-outline-secondary"
                >
                    <i class="bi bi-arrow-left"></i>
                    Quay lại giỏ hàng
                </a>

                <button
                    type="submit"
                    class="btn btn-primary px-4"
                >
                    <i class="bi bi-check-circle"></i>
                    Xác nhận đặt hàng
                </button>

            </div>

        </form>

    <?php endif; ?>

</div>
<script>
function chonMaGiam(maCode) {
    document.getElementById("maCode").value = maCode;

    // Bấm nút Áp dụng để kiểm tra mã trên máy chủ
    document.querySelector('button[name="apDungMa"]').click();
}
</script>
</body>
</html>
