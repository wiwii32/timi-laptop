<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$e = function ($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
};

// Chuyển trạng thái đơn hàng sang tiếng Việt
$nhanTrangThai = function ($trangThai) {
    $danhSach = [
        "cho_xac_nhan" => "Chờ xác nhận",
        "da_xac_nhan" => "Đã xác nhận",
        "dang_giao" => "Đang giao",
        "da_giao" => "Đã giao",
        "da_huy" => "Đã hủy"
    ];

    return $danhSach[$trangThai] ?? $trangThai;
};

// Chuyển trạng thái thanh toán sang tiếng Việt
$nhanThanhToan = function ($trangThaiTT) {
    $danhSach = [
        "chua_thanh_toan" => "Chưa thanh toán",
        "da_thanh_toan" => "Đã thanh toán",
        "cho_thanh_toan" => "Chờ thanh toán",
        "that_bai" => "Thanh toán thất bại"
    ];

    return $danhSach[$trangThaiTT] ?? $trangThaiTT;
};

// Chuyển phương thức thanh toán sang tiếng Việt
$nhanPhuongThuc = function ($phuongThuc) {
    $danhSach = [
        "truc_tiep" => "COD - Thanh toán khi nhận hàng",
        "vnpay" => "Thanh toán VNPAY"
    ];

    return $danhSach[$phuongThuc] ?? $phuongThuc;
};

// Màu sắc hiển thị trạng thái đơn hàng
$mauTrangThai = function ($trangThai) {
    $danhSach = [
        "cho_xac_nhan" => "warning",
        "da_xac_nhan" => "primary",
        "dang_giao" => "info",
        "da_giao" => "success",
        "da_huy" => "danger"
    ];

    return $danhSach[$trangThai] ?? "secondary";
};

// Đảm bảo danh sách là một mảng
$danhSach = $danhSach ?? [];
?>

<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <div class="page-title">
            Quản lý đơn hàng
        </div>

        <div class="page-description">
            Theo dõi và xử lý đơn hàng của khách hàng
        </div>
    </div>

    <!-- <a href="/TiMiShop/index.php?url=Khachhang/index"
       class="btn btn-outline-secondary">
        <i class="bi bi-house me-1"></i>
        Trang chủ
    </a> -->
</div>

<!-- Thông báo -->
<?php if (!empty($_SESSION["thongBaoDonHangAdmin"])): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?= $e($_SESSION["thongBaoDonHangAdmin"]) ?>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Đóng">
        </button>
    </div>

    <?php unset($_SESSION["thongBaoDonHangAdmin"]); ?>
<?php endif; ?>

<!-- Danh sách đơn hàng -->
<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-receipt me-2"></i>
                Danh sách đơn hàng
            </h5>

            <span class="badge text-bg-primary">
                <?= count($danhSach) ?> đơn hàng
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0"
                   style="min-width: 1100px;">

                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Người nhận</th>
                        <th>Số điện thoại</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái đơn</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($danhSach)): ?>

                        <?php foreach ($danhSach as $don): ?>
                            <tr>
                                <!-- Mã đơn hàng -->
                                <td class="fw-semibold">
                                    #<?= $e($don["maDH"] ?? "") ?>
                                </td>

                                <!-- Người nhận -->
                                <td>
                                    <?= $e($don["tenNguoiNhan"] ?? "") ?>
                                </td>

                                <!-- Số điện thoại -->
                                <td>
                                    <?= $e($don["sdt"] ?? "") ?>
                                </td>

                                <!-- Ngày đặt -->
                                <td>
                                    <?php if (!empty($don["ngayDat"])): ?>
                                        <?php
                                        $thoiGian = strtotime($don["ngayDat"]);
                                        ?>

                                        <?= $thoiGian !== false
                                            ? $e(date("d/m/Y H:i", $thoiGian))
                                            : "—" ?>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>

                                <!-- Tổng tiền -->
                                <td class="fw-bold text-danger">
                                    <?= number_format(
                                        (float)($don["tongTien"] ?? 0),
                                        0,
                                        ",",
                                        "."
                                    ) ?> đ
                                </td>

                                <!-- Phương thức và trạng thái thanh toán -->
                                <td>
                                    <div>
                                        <?= $e(
                                            $nhanPhuongThuc(
                                                $don["phuongThucTT"] ?? ""
                                            )
                                        ) ?>
                                    </div>

                                    <small class="text-secondary">
                                        <?= $e(
                                            $nhanThanhToan(
                                                $don["trangThaiTT"] ?? ""
                                            )
                                        ) ?>
                                    </small>
                                </td>

                                <!-- Trạng thái đơn hàng -->
                                <td>
                                    <span class="badge text-bg-<?= $e(
                                        $mauTrangThai(
                                            $don["trangThai"] ?? ""
                                        )
                                    ) ?>">
                                        <?= $e(
                                            $nhanTrangThai(
                                                $don["trangThai"] ?? ""
                                            )
                                        ) ?>
                                    </span>
                                </td>

                                <!-- Thao tác -->
                                <td>
                                    <a
                                        href="/TiMiShop/index.php?url=QuanLyDonHang/chiTiet/<?= rawurlencode((string)($don["maDH"] ?? "")) ?>"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Xem chi tiết"
                                    >
                                        <i class="bi bi-eye me-1"></i>
                                        Chi tiết
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="8"
                                class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Chưa có đơn hàng nào.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
