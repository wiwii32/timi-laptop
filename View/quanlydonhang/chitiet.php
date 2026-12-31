<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$e = function ($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
};

// Chuyển mã trạng thái thành tiếng Việt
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

// Chuyển mã phương thức thanh toán thành tiếng Việt
$nhanPhuongThuc = function ($phuongThuc) {
    $danhSach = [
        "truc_tiep" => "COD - Thanh toán khi nhận hàng",
        "vnpay" => "Thanh toán VNPAY"
    ];

    return $danhSach[$phuongThuc] ?? $phuongThuc;
};

// Chuyển mã trạng thái thanh toán thành tiếng Việt
$nhanThanhToan = function ($trangThaiTT) {
    $danhSach = [
        "chua_thanh_toan" => "Chưa thanh toán",
        "da_thanh_toan" => "Đã thanh toán",
        "cho_thanh_toan" => "Chờ thanh toán",
        "that_bai" => "Thanh toán thất bại"
    ];

    return $danhSach[$trangThaiTT] ?? $trangThaiTT;
};

// Lấy trạng thái hiện tại của đơn hàng
$trangThai = $donHang["trangThai"] ?? "";

// Chỉ cho phép chuyển sang trạng thái kế tiếp
$trangThaiTiepTheo = [
    "cho_xac_nhan" => "da_xac_nhan",
    "da_xac_nhan" => "dang_giao",
    "dang_giao" => "da_giao"
];

$cacTenTrangThai = [
    "da_xac_nhan" => "Đã xác nhận",
    "dang_giao" => "Đang giao",
    "da_giao" => "Đã giao"
];

$coTheCapNhat = isset($trangThaiTiepTheo[$trangThai]);

// Nếu controller chưa truyền danh sách thì khởi tạo mảng rỗng
$danhSach = $danhSach ?? [];
?>

<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="container-fluid py-4">

    <!-- Tiêu đề -->
    <div class="mb-4">
        <a href="/TiMiShop/index.php?url=QuanLyDonHang/index"
           class="btn btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left me-1"></i>
            Quay lại danh sách
        </a>

        <h3 class="fw-bold">
            Chi tiết đơn hàng #<?= $e($donHang["maDH"] ?? "") ?>
        </h3>

        <p class="text-secondary mb-0">
            Kiểm tra thông tin và xử lý đơn hàng
        </p>
    </div>

    <!-- Thông báo -->
    <?php if (!empty($_SESSION["thongBaoDonHangAdmin"])): ?>
        <div class="alert alert-info alert-dismissible fade show">
            <?= $e($_SESSION["thongBaoDonHangAdmin"]) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>

        <?php unset($_SESSION["thongBaoDonHangAdmin"]); ?>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Thông tin nhận hàng -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-person-lines-fill me-2"></i>
                        Thông tin nhận hàng
                    </h5>

                    <div class="mb-3">
                        <label class="text-secondary small">Người nhận</label>
                        <div class="fw-semibold">
                            <?= $e($donHang["tenNguoiNhan"] ?? "") ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary small">Số điện thoại</label>
                        <div>
                            <?= $e($donHang["sdt"] ?? "") ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary small">Địa chỉ giao hàng</label>
                        <div>
                            <?= $e($donHang["diaChi"] ?? "") ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary small">Ngày đặt</label>
                        <div>
                            <?php if (!empty($donHang["ngayDat"])): ?>
                                <?= $e(date(
                                    "d/m/Y H:i",
                                    strtotime($donHang["ngayDat"])
                                )) ?>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary small">Ghi chú</label>
                        <div>
                            <?= $e($donHang["ghiChu"] ?? "Không có") ?>
                        </div>
                    </div>

                    <?php if (!empty($donHang["lyDoHuy"])): ?>
                        <div class="alert alert-danger mb-0">
                            <div class="fw-bold">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                Lý do hủy đơn
                            </div>

                            <div><?= $e($donHang["lyDoHuy"]) ?></div>

                            <?php if (!empty($donHang["ngayHuy"])): ?>
                                <small class="text-secondary">
                                    Thời gian hủy:
                                    <?= $e(date(
                                        "d/m/Y H:i",
                                        strtotime($donHang["ngayHuy"])
                                    )) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Trạng thái và thanh toán -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-clipboard-check me-2"></i>
                        Xử lý đơn hàng
                    </h5>

                    <div class="mb-3">
                        <label class="text-secondary small">
                            Trạng thái đơn hàng
                        </label>

                        <div class="fw-bold">
                            <?= $e($nhanTrangThai($trangThai)) ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary small">
                            Phương thức thanh toán
                        </label>

                        <div>
                            <?= $e($nhanPhuongThuc(
                                $donHang["phuongThucTT"] ?? ""
                            )) ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="text-secondary small">
                            Trạng thái thanh toán
                        </label>

                        <div>
                            <?= $e($nhanThanhToan(
                                $donHang["trangThaiTT"] ?? ""
                            )) ?>
                        </div>
                    </div>

                    <?php if ($coTheCapNhat): ?>
                        <hr>

                        <form
                            method="POST"
                            action="/TiMiShop/index.php?url=QuanLyDonHang/capNhatTrangThai/<?= $e($donHang["maDH"] ?? "") ?>"
                            onsubmit="return confirm('Bạn có chắc muốn cập nhật trạng thái đơn hàng?');"
                        >
                            <label for="trangThai" class="form-label fw-semibold">
                                Chuyển trạng thái sang
                            </label>

                            <select
                                name="trangThai"
                                id="trangThai"
                                class="form-select mb-3"
                                required
                            >
                                <option value="<?= $e($trangThaiTiepTheo[$trangThai]) ?>">
                                    <?= $e($cacTenTrangThai[
                                        $trangThaiTiepTheo[$trangThai]
                                    ]) ?>
                                </option>
                            </select>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-circle me-1"></i>
                                Cập nhật trạng thái
                            </button>
                        </form>

                    <?php elseif ($trangThai === "da_giao"): ?>

                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle me-1"></i>
                            Đơn hàng đã giao.
                        </div>

                    <?php elseif ($trangThai === "da_huy"): ?>

                        <div class="alert alert-danger mb-0">
                            Đơn hàng đã bị hủy, không thể cập nhật.
                        </div>

                    <?php else: ?>

                        <div class="alert alert-secondary mb-0">
                            Không thể cập nhật trạng thái hiện tại.
                        </div>

                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Danh sách sản phẩm -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">
                        <i class="bi bi-bag me-2"></i>
                        Sản phẩm trong đơn hàng
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>STT</th>
                                    <th>Mã sản phẩm</th>
                                    <th>Tên sản phẩm</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $tongSoLuong = 0;
                                $stt = 1;
                                $coSanPham = false;
                                ?>

                                <?php foreach ($danhSach as $sanPham): ?>
                                    <?php
                                    // Bỏ qua dòng không chứa chi tiết sản phẩm
                                    if (empty($sanPham["maCTDH"])) {
                                        continue;
                                    }

                                    $coSanPham = true;
                                    $tongSoLuong += (int)($sanPham["soLuong"] ?? 0);
                                    ?>

                                    <tr>
                                        <td><?= $stt++ ?></td>

                                        <td>
                                            <?= $e($sanPham["maSP"] ?? "") ?>
                                        </td>

                                        <td>
                                            <?= $e($sanPham["tenSP"] ?? "") ?>
                                        </td>

                                        <td class="text-end">
                                            <?= number_format(
                                                (float)($sanPham["gia"] ?? 0),
                                                0,
                                                ",",
                                                "."
                                            ) ?> đ
                                        </td>

                                        <td class="text-center">
                                            <?= $e($sanPham["soLuong"] ?? 0) ?>
                                        </td>

                                        <td class="text-end fw-semibold">
                                            <?= number_format(
                                                (float)($sanPham["thanhTien"] ?? 0),
                                                0,
                                                ",",
                                                "."
                                            ) ?> đ
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if (!$coSanPham): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-secondary py-4">
                                            Không có sản phẩm trong đơn hàng.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Tổng tiền -->
                    <div class="row justify-content-end">
                        <div class="col-md-5 col-lg-4">

                            <div class="d-flex justify-content-between mb-2">
                                <span>Tiền hàng</span>
                                <span>
                                    <?= number_format(
                                        (float)($donHang["tienHang"] ?? 0),
                                        0,
                                        ",",
                                        "."
                                    ) ?> đ
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Giảm giá</span>
                                <span>
                                    -<?= number_format(
                                        (float)($donHang["tienGiam"] ?? 0),
                                        0,
                                        ",",
                                        "."
                                    ) ?> đ
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span>Phí vận chuyển</span>
                                <span>
                                    <?= number_format(
                                        (float)($donHang["phiShip"] ?? 0),
                                        0,
                                        ",",
                                        "."
                                    ) ?> đ
                                </span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>Tổng tiền</span>

                                <span class="text-danger">
                                    <?= number_format(
                                        (float)($donHang["tongTien"] ?? 0),
                                        0,
                                        ",",
                                        "."
                                    ) ?> đ
                                </span>
                            </div>

                            <div class="d-flex justify-content-between text-secondary small mt-2">
                                <span>Tổng số lượng</span>
                                <span><?= $tongSoLuong ?></span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
