<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - TiMi Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f5f7fb;
            color: #263445;
        }

        .cart-title {
            font-size: 27px;
            font-weight: 700;
        }

        .cart-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .product-image {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }

        .btn {
            border-radius: 7px;
        }

        .related-section {
            margin-top: 55px;
        }

        .related-title {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .related-card {
            height: 100%;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            transition: 0.2s;
        }

        .related-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 7px 20px rgba(0, 0, 0, 0.1);
        }

        .related-image {
            width: 100%;
            height: 190px;
            object-fit: contain;
            padding: 12px;
            background: #fff;
        }

        .related-name {
            font-size: 15px;
            font-weight: 600;
            min-height: 45px;
        }

        .related-price {
            color: #dc3545;
            font-size: 17px;
            font-weight: 700;
        }

        .related-old-price {
            color: #8993a1;
            font-size: 13px;
            text-decoration: line-through;
        }

        .related-card .card-body {
            padding: 15px;
        }

        @media (max-width: 576px) {
            .cart-title {
                font-size: 22px;
            }

            .related-image {
                height: 150px;
            }
        }
    </style>
</head>

<body>

<div class="container py-5">

    <!-- Tiêu đề -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <h2 class="cart-title mb-0">
            <i class="bi bi-cart3"></i>
            Giỏ hàng
        </h2>

        <a
            href="/TiMiShop/index.php"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-left"></i>
            Tiếp tục mua hàng
        </a>

    </div>

    <?php if (empty($danhSach)): ?>

        <!-- Giỏ hàng trống -->
        <div class="card cart-card">
            <div class="text-center py-5">

                <i
                    class="bi bi-cart-x"
                    style="font-size: 60px; color: #9aaec7;"
                ></i>

                <h4 class="mt-3">
                    Giỏ hàng đang trống
                </h4>

                <a
                    href="/TiMiShop/index.php"
                    class="btn btn-primary mt-3"
                >
                    Mua hàng ngay
                </a>

            </div>
        </div>

    <?php else: ?>

        <!-- Chọn tất cả -->
        <div class="mb-3">
            <div class="form-check">

                <input
                    type="checkbox"
                    class="form-check-input"
                    id="chonTatCa"
                >

                <label
                    class="form-check-label fw-bold"
                    for="chonTatCa"
                >
                    Chọn tất cả
                </label>

            </div>
        </div>

        <!-- Danh sách sản phẩm -->
        <div class="table-responsive">

            <table class="table table-bordered align-middle bg-white">

                <thead class="table-light">
                    <tr>
                        <th width="60" class="text-center">Chọn</th>
                        <th>Sản phẩm</th>
                        <th width="150">Đơn giá</th>
                        <th width="150">Số lượng</th>
                        <th width="170">Thành tiền</th>
                        <th width="80"></th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($danhSach as $sanPham): ?>

                        <?php
                        $donGia = $sanPham["gia"];

                        if ($sanPham["giaGiam"] > 0) {
                            $donGia = $sanPham["giaGiam"];
                        }

                        $thanhTien = $donGia * $sanPham["soLuong"];
                        ?>

                        <tr>

                            <!-- Checkbox -->
                            <td class="text-center">
                                <input
                                    type="checkbox"
                                    class="form-check-input checkboxSanPham"
                                    value="<?= $sanPham["maCTGH"] ?>"
                                    data-thanhtien="<?= $thanhTien ?>"
                                >
                            </td>

                            <!-- Sản phẩm -->
                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    <?php if (!empty($sanPham["hinhAnh"])): ?>

                                        <img
                                            src="/TiMiShop/<?= htmlspecialchars($sanPham["hinhAnh"]) ?>"
                                            class="product-image"
                                            alt="<?= htmlspecialchars($sanPham["tenSP"]) ?>"
                                        >

                                    <?php else: ?>

                                        <div
                                            class="bg-light d-flex align-items-center justify-content-center"
                                            style="width:70px;height:70px;border-radius:8px;"
                                        >
                                            <i class="bi bi-image fs-4"></i>
                                        </div>

                                    <?php endif; ?>

                                    <div>
                                        <strong>
                                            <?= htmlspecialchars($sanPham["tenSP"]) ?>
                                        </strong>

                                        <div class="text-muted small">
                                            Tồn kho: <?= $sanPham["tonKho"] ?>
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <!-- Đơn giá -->
                            <td>
                                <?= number_format($donGia, 0, ",", ".") ?> đ
                            </td>

                            <!-- Số lượng -->
                            <td>
                                <form
                                    action="/TiMiShop/index.php?url=GioHang/capNhat/<?= $sanPham["maCTGH"] ?>"
                                    method="POST"
                                    class="d-flex gap-2"
                                >

                                    <input
                                        type="number"
                                        name="soLuong"
                                        value="<?= $sanPham["soLuong"] ?>"
                                        min="1"
                                        max="<?= $sanPham["tonKho"] ?>"
                                        class="form-control"
                                        style="width:80px;"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-outline-primary"
                                    >
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>

                                </form>
                            </td>

                            <!-- Thành tiền -->
                            <td>
                                <strong>
                                    <?= number_format($thanhTien, 0, ",", ".") ?> đ
                                </strong>
                            </td>

                            <!-- Xóa -->
                            <td>
                                <a
                                    href="/TiMiShop/index.php?url=GioHang/xoa/<?= $sanPham["maCTGH"] ?>"
                                    class="btn btn-outline-danger"
                                    onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')"
                                >
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <!-- Tổng tiền -->
        <div class="row justify-content-end mt-4">

            <div class="col-md-5">

                <div class="card cart-card">

                    <div class="card-body">

                        <h5>Tổng cộng</h5>

                        <div class="d-flex justify-content-between">
                            <span>Tổng tiền cả giỏ:</span>

                            <strong>
                                <?= number_format($tongTien, 0, ",", ".") ?> đ
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">

                            <span>Tổng tiền đã chọn:</span>

                            <strong
                                id="tongTienChon"
                                class="text-danger fs-4"
                            >
                                0 đ
                            </strong>

                        </div>

                        <button
                            type="button"
                            class="btn btn-primary w-100 mt-3"
                            id="btnDatHang"
                            disabled
                        >
                            <i class="bi bi-cart-check"></i>
                            Tiến hành thanh toán
                        </button>

                        <div
                            id="thongBao"
                            class="text-muted small text-center mt-2"
                        >
                            Vui lòng chọn sản phẩm muốn mua.
                        </div>

                    </div>

                </div>

            </div>

        </div>

    <?php endif; ?>


    <!-- Sản phẩm liên quan -->
    <?php if (!empty($sanPhamLienQuan)): ?>

        <div class="related-section">

            <h4 class="related-title">
                <i class="bi bi-stars text-warning me-2"></i>
                Có thể bạn cũng thích
            </h4>

            <div class="row g-4">

                <?php foreach ($sanPhamLienQuan as $sp): ?>

                    <?php
                    $giaHienThi = $sp["gia"];

                    if (!empty($sp["giaGiam"]) && $sp["giaGiam"] > 0) {
                        $giaHienThi = $sp["giaGiam"];
                    }
                    ?>

                    <div class="col-6 col-md-4 col-lg-3">

                        <div class="card related-card">

                            <?php if (!empty($sp["hinhAnh"])): ?>

                                <img
                                    src="/TiMiShop/<?= htmlspecialchars($sp["hinhAnh"]) ?>"
                                    class="related-image"
                                    alt="<?= htmlspecialchars($sp["tenSP"]) ?>"
                                >

                            <?php else: ?>

                                <div class="related-image d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image fs-1 text-secondary"></i>
                                </div>

                            <?php endif; ?>

                            <div class="card-body">

                                <div class="related-name">
                                    <?= htmlspecialchars($sp["tenSP"]) ?>
                                </div>

                                <div class="mt-2">

                                    <div class="related-price">
                                        <?= number_format($giaHienThi, 0, ",", ".") ?> đ
                                    </div>

                                    <?php if (!empty($sp["giaGiam"]) && $sp["giaGiam"] > 0): ?>

                                        <div class="related-old-price">
                                            <?= number_format($sp["gia"], 0, ",", ".") ?> đ
                                        </div>

                                    <?php endif; ?>

                                </div>

                                <a
                                    href="/TiMiShop/index.php?url=GioHang/them/<?= (int) $sp["maSP"] ?>"
                                    class="btn btn-outline-primary w-100 mt-3"
                                >
                                    <i class="bi bi-cart-plus me-1"></i>
                                    Thêm vào giỏ
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    <?php endif; ?>

</div>


<?php if (!empty($danhSach)): ?>

<script>
    // Checkbox chọn tất cả
    const chonTatCa = document.getElementById("chonTatCa");

    // Các checkbox sản phẩm
    const checkboxSanPham = document.querySelectorAll(".checkboxSanPham");

    // Tổng tiền đã chọn
    const tongTienChon = document.getElementById("tongTienChon");

    // Nút thanh toán
    const btnDatHang = document.getElementById("btnDatHang");

    // Thông báo
    const thongBao = document.getElementById("thongBao");


    // Tính tổng tiền sản phẩm được chọn
    function tinhTongTien() {

        let tong = 0;
        let soLuongChon = 0;

        checkboxSanPham.forEach(function (checkbox) {

            if (checkbox.checked) {
                tong += Number(checkbox.dataset.thanhtien);
                soLuongChon++;
            }

        });

        tongTienChon.textContent =
            new Intl.NumberFormat("vi-VN").format(tong) + " đ";

        if (soLuongChon > 0) {

            btnDatHang.disabled = false;

            thongBao.textContent =
                "Đã chọn " + soLuongChon + " sản phẩm.";

        } else {

            btnDatHang.disabled = true;

            thongBao.textContent =
                "Vui lòng chọn sản phẩm muốn mua.";

        }

        chonTatCa.checked =
            soLuongChon === checkboxSanPham.length;

    }


    // Chọn tất cả
    chonTatCa.addEventListener("change", function () {

        checkboxSanPham.forEach(function (checkbox) {
            checkbox.checked = chonTatCa.checked;
        });

        tinhTongTien();

    });


    // Tick từng sản phẩm
    checkboxSanPham.forEach(function (checkbox) {

        checkbox.addEventListener("change", function () {
            tinhTongTien();
        });

    });


    // Bấm nút thanh toán
    btnDatHang.addEventListener("click", function () {

        const sanPhamDaChon = document.querySelectorAll(
            ".checkboxSanPham:checked"
        );

        if (sanPhamDaChon.length === 0) {
            alert("Vui lòng chọn ít nhất một sản phẩm.");
            return;
        }

        const form = document.createElement("form");

        form.method = "POST";

        form.action =
            "/TiMiShop/index.php?url=GioHang/xacNhan";

        sanPhamDaChon.forEach(function (checkbox) {

            const input = document.createElement("input");

            input.type = "hidden";
            input.name = "chon[]";
            input.value = checkbox.value;

            form.appendChild(input);

        });

        document.body.appendChild(form);

        form.submit();

    });
</script>

<?php endif; ?>

</body>
</html>
