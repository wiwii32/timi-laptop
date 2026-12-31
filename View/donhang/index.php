<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chuyển mã phương thức thanh toán sang tiếng Việt
function hienThiPhuongThucTT($phuongThuc)
{
    return match ($phuongThuc) {
        "truc_tiep" => "Thanh toán khi nhận hàng",
        "vnpay" => "VNPAY",
        default => $phuongThuc
    };
}

// Chuyển mã trạng thái đơn hàng sang tiếng Việt
function hienThiTrangThaiDH($trangThai)
{
    return match ($trangThai) {
        "cho_xac_nhan" => "Chờ xác nhận",
        "da_xac_nhan" => "Đã xác nhận",
        "dang_xu_ly" => "Đang xử lý",
        "dang_giao" => "Đang giao",
        "da_giao" => "Đã giao",
        "da_nhan_hang" => "Đã nhận hàng",
        "da_huy" => "Đã hủy",
        default => $trangThai
    };
}

// Chọn màu cho trạng thái đơn hàng
function mauTrangThaiDH($trangThai)
{
    return match ($trangThai) {
        "cho_xac_nhan" => "bg-warning text-dark",
        "da_xac_nhan" => "bg-info text-dark",
        "dang_xu_ly" => "bg-info text-dark",
        "dang_giao" => "bg-primary",
        "da_giao" => "bg-success",
        "da_nhan_hang" => "bg-success",
        "da_huy" => "bg-danger",
        default => "bg-secondary"
    };
}


// Kiểm tra đơn có được phép hủy không
function duocPhepHuyDon($trangThai)
{
    return in_array(
        $trangThai,
        ["cho_xac_nhan", "Chờ xác nhận"],
        true
    );
}

// Hàm thoát HTML an toàn
function eDonHang($giaTri)
{
    return htmlspecialchars(
        (string) ($giaTri ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đơn hàng của tôi - TiMi Shop</title>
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
            background: #f4f7fb;
            color: #263445;
        }

        .container-don-hang {
            max-width: 1400px;
        }

        .page-title {
            font-size: 27px;
            font-weight: 700;
            color: #243247;
        }

        .btn {
            border-radius: 7px;
            font-weight: 500;
        }

        .btn-tiep-tuc {
            background: #1769d2;
            color: #fff;
            border: 1px solid #1769d2;
            padding: 10px 16px;
        }

        .btn-tiep-tuc:hover {
            background: #0e54b5;
            color: #fff;
        }

        .order-card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(30, 55, 90, 0.07);
        }

        .order-card-header {
            padding: 18px 22px;
            background: #fff;
            border-bottom: 1px solid #e9eef5;
        }

        .order-card-header h5 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
        }

        /* Khung cuộn ngang */
        .order-table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Bảng có chiều rộng và bố cục ổn định */
        .table-orders {
            width: 100%;
            min-width: 1150px;
            table-layout: fixed;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .table-orders th,
        .table-orders td {
            padding: 14px 12px;
            vertical-align: middle;
            white-space: normal;
            overflow-wrap: break-word;
            word-break: normal;
            border-color: #e7ecf3;
        }

        .table-orders thead th {
            background: #f6f8fc;
            color: #536174;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .table-orders tbody td {
            font-size: 14px;
            line-height: 1.6;
        }

        .table-orders tbody tr:hover td {
            background: #f8fbff;
        }

        /* Độ rộng từng cột */
        .table-orders th:nth-child(1),
        .table-orders td:nth-child(1) {
            width: 85px;
        }

        .table-orders th:nth-child(2),
        .table-orders td:nth-child(2) {
            width: 145px;
        }

        .table-orders th:nth-child(3),
        .table-orders td:nth-child(3) {
            width: 135px;
        }

        .table-orders th:nth-child(4),
        .table-orders td:nth-child(4) {
            width: 190px;
        }

        .table-orders th:nth-child(5),
        .table-orders td:nth-child(5) {
            width: 130px;
        }

        .table-orders th:nth-child(6),
        .table-orders td:nth-child(6) {
            width: 210px;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: normal;
        }

        .table-orders th:nth-child(7),
        .table-orders td:nth-child(7) {
            width: 180px;
        }

        /* Thông tin đơn hàng */
        .order-code {
            color: #1769d2;
            font-weight: 700;
            font-size: 15px;
        }

        .order-date {
            color: #566477;
            font-size: 13px;
            white-space: normal;
        }

        .order-total {
            color: #dc3545;
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
        }

        .payment-method {
            color: #35465c;
            line-height: 1.6;
        }

        .payment-badge,
        .status-badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.4;
            white-space: normal;
            text-align: center;
        }

        .status-cancel-date {
            display: block;
            margin-top: 7px;
            color: #788496;
            font-size: 12px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        /* Cột lý do hủy */
        .cancel-reason {
            display: block;
            max-width: 100%;
            color: #59677a;
            font-size: 13px;
            line-height: 1.7;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: normal;
        }

        .cancel-reason-empty {
            color: #9aa4b2;
        }

        /* Nút thao tác */
        .order-actions {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
            min-width: 0;
        }

        .order-actions .btn {
            width: 100%;
            min-width: 0;
            white-space: normal;
            overflow-wrap: anywhere;
            font-size: 13px;
            padding: 8px 9px;
        }

        .btn-view-order {
            background: #1769d2;
            color: #fff;
            border: 1px solid #1769d2;
        }

        .btn-view-order:hover {
            background: #0e54b5;
            color: #fff;
        }

        .empty-orders {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-orders i {
            display: block;
            margin-bottom: 15px;
            color: #9aaec7;
            font-size: 48px;
        }

        .empty-orders p {
            color: #68778a;
            margin-bottom: 18px;
        }

        .order-note {
            font-size: 13px;
            color: #758195;
            line-height: 1.7;
        }

        /* Modal hủy đơn */
        .modal-content {
            border: none;
            border-radius: 14px;
            overflow: hidden;
        }

        .modal-header,
        .modal-footer {
            padding: 16px 20px;
        }

        .modal-title {
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .container-don-hang {
                margin-top: 20px !important;
            }

            .page-title {
                font-size: 22px;
            }

            .order-card-header {
                padding: 15px;
            }

            .table-orders {
                min-width: 1150px;
            }
        }
    </style>
</head>

<body>

<div class="container container-don-hang mt-4 mb-5">

    <!-- Tiêu đề -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="page-title mb-1">
                <i class="bi bi-receipt me-2"></i>
                Đơn hàng của tôi
            </h3>

            <div class="text-muted small">
                Theo dõi trạng thái và lịch sử đơn hàng của bạn
            </div>
        </div>

        <a
            href="/TiMiShop/index.php?url=Khachhang/index"
            class="btn btn-tiep-tuc"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Tiếp tục mua hàng
        </a>

    </div>

    <!-- Thông báo sau khi hủy đơn -->
    <?php if (isset($_SESSION["thongBaoDonHang"])): ?>

        <?php
        $thongBao = $_SESSION["thongBaoDonHang"];
        unset($_SESSION["thongBaoDonHang"]);

        $loaiThongBao = $thongBao["loai"] ?? "info";

        $cacLoaiHopLe = ["success", "danger", "warning", "info"];

        if (!in_array($loaiThongBao, $cacLoaiHopLe, true)) {
            $loaiThongBao = "info";
        }
        ?>

        <div
            class="alert alert-<?= eDonHang($loaiThongBao) ?> alert-dismissible fade show"
            role="alert"
        >
            <?= eDonHang($thongBao["noiDung"] ?? "") ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Đóng"
            ></button>
        </div>

    <?php endif; ?>

    <?php if (empty($danhSach)): ?>

        <div class="card order-card">
            <div class="empty-orders">
                <i class="bi bi-bag-x"></i>

                <h5 class="fw-bold mb-2">
                    Bạn chưa có đơn hàng nào
                </h5>

                <p>
                    Các đơn hàng bạn đặt sẽ được hiển thị tại đây.
                </p>

                <a
                    href="/TiMiShop/index.php?url=Khachhang/index"
                    class="btn btn-tiep-tuc"
                >
                    Khám phá sản phẩm
                </a>
            </div>
        </div>

    <?php else: ?>

        <div class="card order-card">

            <div class="order-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5>
                    <i class="bi bi-list-check me-2 text-primary"></i>
                    Danh sách đơn hàng
                </h5>

                <span class="text-muted small">
                    Tổng số: <?= count($danhSach) ?> đơn hàng
                </span>
            </div>

            <div class="order-table-wrapper">

                <table class="table table-bordered table-hover table-orders">

                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Thanh toán</th>
                            <th>Trạng thái</th>
                            <th>Lý do hủy</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($danhSach as $donHang): ?>

                            <?php
                            $maDH = (int) ($donHang["maDH"] ?? 0);

                            $phuongThuc = $donHang["phuongThucTT"] ?? "";
                            $trangThai = $donHang["trangThai"] ?? "";
                            $trangThaiTT = $donHang["trangThaiTT"] ?? "";

                            $phuongThucHienThi =
                                hienThiPhuongThucTT($phuongThuc);

                            $trangThaiHienThi =
                                hienThiTrangThaiDH($trangThai);

                            $classTrangThai =
                                mauTrangThaiDH($trangThai);

                            $daThanhToan = in_array(
                                $trangThaiTT,
                                ["Đã thanh toán", "da_thanh_toan"],
                                true
                            );

                            $coTheHuy = duocPhepHuyDon($trangThai);

                            $lyDoHuy = trim((string) ($donHang["lyDoHuy"] ?? ""));
                            $ngayHuy = $donHang["ngayHuy"] ?? "";
                            ?>

                            <tr>

                                <!-- Mã đơn -->
                                <td>
                                    <span class="order-code">
                                        #<?= $maDH ?>
                                    </span>
                                </td>

                                <!-- Ngày đặt -->
                                <td>
                                    <?php if (!empty($donHang["ngayDat"])): ?>

                                        <span class="order-date">
                                            <?= date(
                                                "d/m/Y H:i",
                                                strtotime($donHang["ngayDat"])
                                            ) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="text-muted">Chưa có</span>

                                    <?php endif; ?>
                                </td>

                                <!-- Tổng tiền -->
                                <td>
                                    <span class="order-total">
                                        <?= number_format(
                                            (float) ($donHang["tongTien"] ?? 0),
                                            0,
                                            ",",
                                            "."
                                        ) ?>đ
                                    </span>
                                </td>

                                <!-- Phương thức và trạng thái thanh toán -->
                                <td>
                                    <div class="payment-method">
                                        <?= eDonHang($phuongThucHienThi) ?>
                                    </div>

                                    <?php if ($daThanhToan): ?>

                                        <span class="badge bg-success payment-badge mt-2">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Đã thanh toán
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-warning text-dark payment-badge mt-2">
                                            <i class="bi bi-clock me-1"></i>
                                            Chưa thanh toán
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <!-- Trạng thái đơn hàng -->
                                <td>
                                    <span class="badge status-badge <?= eDonHang($classTrangThai) ?>">
                                        <?= eDonHang($trangThaiHienThi) ?>
                                    </span>

                                    <?php if (!empty($ngayHuy)): ?>

                                        <span class="status-cancel-date">
                                            <i class="bi bi-calendar-x me-1"></i>
                                            Hủy lúc:
                                            <?= date(
                                                "d/m/Y H:i",
                                                strtotime($ngayHuy)
                                            ) ?>
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <!-- Lý do hủy -->
                                <td>
                                    <?php if (
                                        in_array(
                                            $trangThai,
                                            ["da_huy", "Đã hủy"],
                                            true
                                        )
                                    ): ?>

                                        <?php if ($lyDoHuy !== ""): ?>

                                            <span class="cancel-reason">
                                                <i class="bi bi-chat-left-text me-1"></i>
                                                <?= eDonHang($lyDoHuy) ?>
                                            </span>

                                        <?php else: ?>

                                            <span class="cancel-reason cancel-reason-empty">
                                                Không có thông tin
                                            </span>

                                        <?php endif; ?>

                                    <?php else: ?>

                                        <span class="cancel-reason cancel-reason-empty">
                                            —
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <!-- Thao tác -->
                                <td>
                                    <div class="order-actions">

                                        <a
                                            href="/TiMiShop/index.php?url=DonHang/chiTiet/<?= $maDH ?>"
                                            class="btn btn-sm btn-view-order"
                                        >
                                            <i class="bi bi-eye me-1"></i>
                                            Xem chi tiết
                                        </a>

                                        <?php if ($coTheHuy): ?>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHuyDon"
                                                data-ma-dh="<?= $maDH ?>"
                                            >
                                                <i class="bi bi-x-circle me-1"></i>
                                                Hủy đơn hàng
                                            </button>

                                        <?php endif; ?>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="d-flex align-items-start gap-2 order-note mt-3">
            <i class="bi bi-info-circle mt-1"></i>

            <div>
                Bạn chỉ có thể tự hủy đơn hàng khi đơn đang ở trạng thái
                <strong>Chờ xác nhận</strong>.
                Nếu bảng rộng hơn màn hình, hãy cuộn ngang để xem các cột còn lại.
            </div>
        </div>

    <?php endif; ?>

</div>

<!-- Modal xác nhận hủy đơn -->
<div
    class="modal fade"
    id="modalHuyDon"
    tabindex="-1"
    aria-labelledby="modalHuyDonLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form
                method="POST"
                action="/TiMiShop/index.php?url=DonHang/huy"
                id="formHuyDon"
            >

                <div class="modal-header">
                    <h5 class="modal-title" id="modalHuyDonLabel">
                        <i class="bi bi-exclamation-circle text-danger me-2"></i>
                        Hủy đơn hàng
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Đóng"
                    ></button>
                </div>

                <div class="modal-body">

                    <input
                        type="hidden"
                        name="maDH"
                        id="maDHHuy"
                        value=""
                    >

                    <p class="mb-3">
                        Bạn có chắc muốn hủy đơn hàng
                        <strong id="maDHHienThi"></strong> không?
                    </p>

                    <div class="mb-3">

                        <label for="lyDo" class="form-label fw-semibold">
                            Lý do hủy đơn hàng
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="lyDoHuy"
                            id="lyDo"
                            class="form-select"
                            required
                        >
                                        <option value="">-- Chọn lý do --</option>

                            <option value="Đặt nhầm sản phẩm">
                                Đặt nhầm sản phẩm
                            </option>

                            <option value="Muốn thay đổi sản phẩm hoặc số lượng">
                                Muốn thay đổi sản phẩm hoặc số lượng
                            </option>

                            <option value="Muốn thay đổi địa chỉ nhận hàng">
                                Muốn thay đổi địa chỉ nhận hàng
                            </option>

                            <option value="Thời gian giao hàng quá lâu">
                                Thời gian giao hàng quá lâu
                            </option>

                            <option value="Không còn nhu cầu mua">
                                Không còn nhu cầu mua
                            </option>

                            <option value="Lý do khác">
                                Lý do khác
                            </option>
                        </select>

                    </div>

                    <div class="alert alert-warning small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Sau khi hủy thành công, số lượng sản phẩm trong kho
                        sẽ được hoàn lại theo quy trình xử lý đơn hàng.
                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light border"
                        data-bs-dismiss="modal"
                    >
                        Quay lại
                    </button>

                    <button
                        type="submit"
                        class="btn btn-danger"
                        id="btnXacNhanHuy"
                    >
                        <i class="bi bi-trash me-1"></i>
                        Xác nhận hủy
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const modalHuyDon = document.getElementById("modalHuyDon");

    modalHuyDon.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;
        const maDH = button.getAttribute("data-ma-dh");

        document.getElementById("maDHHuy").value = maDH;
        document.getElementById("maDHHienThi").textContent = "#" + maDH;
        document.getElementById("lyDo").value = "";
    });

    document.getElementById("formHuyDon").addEventListener("submit", function (event) {
        const lyDo = document.getElementById("lyDo").value;

        if (!lyDo) {
            event.preventDefault();
            alert("Vui lòng chọn lý do hủy đơn hàng.");
            return;
        }

        if (!confirm("Bạn chắc chắn muốn hủy đơn hàng này chứ?")) {
            event.preventDefault();
        }
    });
</script>

</body>
</html>
