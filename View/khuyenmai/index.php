<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$e = function ($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
};

$danhSach = $khuyenMai ?? [];

$nhanLoaiGiam = function ($loaiGiam) {
    return match ($loaiGiam) {
        "phan_tram" => "Giảm theo phần trăm",
        "so_tien" => "Giảm số tiền cố định",
        default => $loaiGiam
    };
};

$nhanTrangThai = function ($ma) {
    if (($ma["trangThai"] ?? "") === "ngung") {
        return ["Đã ngừng", "secondary"];
    }

    $hienTai = time();
    $batDau = strtotime($ma["ngayBatDau"] ?? "");
    $ketThuc = strtotime($ma["ngayKetThuc"] ?? "");

    if ($batDau !== false && $hienTai < $batDau) {
        return ["Chưa bắt đầu", "info"];
    }

    if ($ketThuc !== false && $hienTai > $ketThuc) {
        return ["Hết hạn", "danger"];
    }

    if (
        isset($ma["soLuong"], $ma["daDung"])
        && $ma["soLuong"] !== null
        && (int)$ma["daDung"] >= (int)$ma["soLuong"]
    ) {
        return ["Hết lượt", "warning"];
    }

    return ["Đang hoạt động", "success"];
};
?>

<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <div class="page-title">Quản lý khuyến mãi</div>
        <div class="page-description">
            Quản lý mã giảm giá và thời gian áp dụng cho khách hàng
        </div>
    </div>

    <a href="/TiMiShop/index.php?url=QuanLyKhuyenMai/them"
       class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Thêm mã khuyến mãi
    </a>
</div>

<!-- Thông báo -->
<?php if (!empty($_SESSION["thongBaoKhuyenMai"])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $e($_SESSION["thongBaoKhuyenMai"]) ?>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Đóng"></button>
    </div>

    <?php unset($_SESSION["thongBaoKhuyenMai"]); ?>
<?php endif; ?>

<?php if (!empty($_SESSION["loiKhuyenMai"])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $e($_SESSION["loiKhuyenMai"]) ?>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Đóng"></button>
    </div>

    <?php unset($_SESSION["loiKhuyenMai"]); ?>
<?php endif; ?>

<!-- Thống kê nhanh -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small">Tổng mã khuyến mãi</div>
                    <div class="fs-4 fw-bold"><?= count($danhSach) ?></div>
                </div>
                <i class="bi bi-ticket-perforated fs-2 text-primary"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small">Đang hoạt động</div>
                    <div class="fs-4 fw-bold">
                        <?php
                        $soHoatDong = 0;

                        foreach ($danhSach as $ma) {
                            [$nhan, $mau] = $nhanTrangThai($ma);

                            if ($nhan === "Đang hoạt động") {
                                $soHoatDong++;
                            }
                        }

                        echo $soHoatDong;
                        ?>
                    </div>
                </div>
                <i class="bi bi-check-circle fs-2 text-success"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small">Đã ngừng</div>
                    <div class="fs-4 fw-bold">
                        <?php
                        $soDaNgung = 0;

                        foreach ($danhSach as $ma) {
                            if (($ma["trangThai"] ?? "") === "ngung") {
                                $soDaNgung++;
                            }
                        }

                        echo $soDaNgung;
                        ?>
                    </div>
                </div>
                <i class="bi bi-pause-circle fs-2 text-secondary"></i>
            </div>
        </div>
    </div>
</div>

<!-- Danh sách mã khuyến mãi -->
<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-tags me-2"></i>
                Danh sách mã khuyến mãi
            </h5>

            <span class="badge text-bg-primary">
                <?= count($danhSach) ?> mã
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0"
                   style="min-width: 1200px;">

                <thead>
                    <tr>
                        <th>Mã khuyến mãi</th>
                        <th>Loại giảm</th>
                        <th>Giá trị giảm</th>
                        <th>Đơn tối thiểu</th>
                        <th>Lượt sử dụng</th>
                        <th>Thời gian áp dụng</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($danhSach)): ?>

                        <?php foreach ($danhSach as $ma): ?>
                            <?php
                            [$tenTrangThai, $mauTrangThai] = $nhanTrangThai($ma);

                            $maMG = (int)($ma["maMG"] ?? 0);
                            $soLuong = $ma["soLuong"] ?? null;
                            $daDung = (int)($ma["daDung"] ?? 0);
                            ?>

                            <tr>
                                <td>
                                    <div class="fw-bold text-primary">
                                        <?= $e($ma["maCode"] ?? "") ?>
                                    </div>

                                    <small class="text-secondary">
                                        <?= $e($ma["tenMa"] ?? "Mã giảm giá") ?>
                                    </small>
                                </td>

                                <td>
                                    <?= $e($nhanLoaiGiam($ma["loaiGiam"] ?? "")) ?>
                                </td>

                                <td class="fw-semibold text-danger">
                                    <?php if (($ma["loaiGiam"] ?? "") === "phan_tram"): ?>
                                        <?= $e($ma["giaTriGiam"] ?? 0) ?>%
                                        <?php if (!empty($ma["giamToiDa"])): ?>
                                            <div class="small text-secondary fw-normal">
                                                Tối đa
                                                <?= number_format((float)$ma["giamToiDa"], 0, ",", ".") ?> đ
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?= number_format((float)($ma["giaTriGiam"] ?? 0), 0, ",", ".") ?> đ
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= number_format((float)($ma["donToiThieu"] ?? 0), 0, ",", ".") ?> đ
                                </td>

                                <td>
                                    <?= number_format($daDung, 0, ",", ".") ?>
                                    /
                                    <?= $soLuong === null
                                        ? "Không giới hạn"
                                        : number_format((int)$soLuong, 0, ",", ".") ?>
                                </td>

                                <td>
                                    <div>
                                        <?= !empty($ma["ngayBatDau"])
                                            ? $e(date("d/m/Y H:i", strtotime($ma["ngayBatDau"])))
                                            : "—" ?>
                                    </div>

                                    <small class="text-secondary">
                                        đến
                                        <?= !empty($ma["ngayKetThuc"])
                                            ? $e(date("d/m/Y H:i", strtotime($ma["ngayKetThuc"])))
                                            : "—" ?>
                                    </small>
                                </td>

                                <td>
                                    <span class="badge text-bg-<?= $e($mauTrangThai) ?>">
                                        <?= $e($tenTrangThai) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="/TiMiShop/index.php?url=QuanLyKhuyenMai/sua/<?= $maMG ?>"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Sửa mã khuyến mãi">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <?php if (($ma["trangThai"] ?? "") !== "ngung"): ?>
                                            <form action="/TiMiShop/index.php?url=QuanLyKhuyenMai/ngung/<?= $maMG ?>"
                                                  method="POST"
                                                  onsubmit="return confirm('Bạn có chắc muốn ngừng mã khuyến mãi này không?');">

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Ngừng mã khuyến mãi">
                                                    <i class="bi bi-pause-circle"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-ticket-perforated fs-1 d-block mb-2"></i>
                                Chưa có mã khuyến mãi nào.
                                <div class="mt-2">
                                    <a href="/TiMiShop/index.php?url=QuanLyKhuyenMai/them"
                                       class="btn btn-sm btn-primary">
                                        Thêm mã đầu tiên
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
