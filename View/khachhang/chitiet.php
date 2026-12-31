<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$hoTen = $_SESSION["hoTen"] ?? "Khách hàng";

$maNguoiDungHienTai = (int) ($_SESSION["maND"] ?? 0);

$diemTB = (float) ($thongKeDanhGia["diemTrungBinh"] ?? 0);
$soLuot = (int) ($thongKeDanhGia["soLuotDanhGia"] ?? 0);

// Số lượng sản phẩm đã bán
$soLuongDaBan = (int) ($soLuongDaBan ?? 0);

// Chuẩn hóa số sao để tránh lỗi khi hiển thị
$soSaoTB = max(0, min(5, (int) round($diemTB)));
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($sanPham["tenSP"] ?? "Chi tiết sản phẩm") ?> - TiMi Shop</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        .rating-select {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 5px;
        }

        .rating-select input {
            display: none;
        }

        .rating-select label {
            font-size: 32px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.15s;
        }

        .rating-select input:checked ~ label,
        .rating-select label:hover,
        .rating-select label:hover ~ label {
            color: #f5a623;
        }

        body {
            background-color: #f5f7fa;
        }

        .product-detail,
        .review-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
        }

        .product-image {
            width: 100%;
            max-height: 450px;
            object-fit: contain;
            border-radius: 12px;
        }

        .product-name {
            font-size: 30px;
            font-weight: 600;
        }

        .price {
            font-size: 26px;
            font-weight: bold;
            color: #dc3545;
        }

        .old-price {
            color: #888;
            text-decoration: line-through;
        }

        .description {
            line-height: 1.8;
            white-space: normal;
        }

        .rating-stars {
            color: #f5a623;
            letter-spacing: 2px;
        }

        .review-item {
            border-bottom: 1px solid #eee;
            padding: 18px 0;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-section h4 {
            font-weight: 600;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-light bg-white shadow-sm mb-4">
        <div class="container">

            <a
                href="/TiMiShop/index.php?url=KhachHang/index"
                class="navbar-brand fw-bold"
            >
                TiMi Shop
            </a>

            <div>
                Xin chào,
                <strong><?= htmlspecialchars($hoTen) ?></strong>

                <a
                    href="/TiMiShop/index.php?url=NguoiDung/dangXuat"
                    class="btn btn-outline-danger btn-sm ms-3"
                >
                    Đăng xuất
                </a>
            </div>

        </div>
    </nav>

    <div class="container mb-5">

        <!-- CHI TIẾT SẢN PHẨM -->
        <div class="product-detail mb-4">

            <div class="row g-5">

                <!-- HÌNH ẢNH -->
                <div class="col-md-6">

                    <?php if (!empty($sanPham["hinhAnh"])): ?>

                        <img
                            src="/TiMiShop/<?= htmlspecialchars($sanPham["hinhAnh"]) ?>"
                            alt="<?= htmlspecialchars($sanPham["tenSP"] ?? "Sản phẩm") ?>"
                            class="product-image"
                        >

                    <?php else: ?>

                        <div
                            class="bg-light d-flex align-items-center justify-content-center"
                            style="height: 450px; border-radius: 12px;"
                        >
                            <span class="text-muted">
                                Chưa có hình ảnh
                            </span>
                        </div>

                    <?php endif; ?>

                </div>

                <!-- THÔNG TIN SẢN PHẨM -->
                <div class="col-md-6">

                    <div class="product-name mb-2">
                        <?= htmlspecialchars($sanPham["tenSP"] ?? "") ?>
                    </div>

                    <!-- SỐ LƯỢNG ĐÃ BÁN -->
                    <div class="text-muted small mb-3">
                        <i class="bi bi-bag-check"></i>
                        Đã bán
                        <strong class="text-dark">
                            <?= number_format($soLuongDaBan) ?>
                        </strong>
                        sản phẩm
                    </div>

                    <!-- GIÁ -->
                    <div class="mb-3">

                        <?php if ((float) ($sanPham["giaGiam"] ?? 0) > 0): ?>

                            <span class="price">
                                <?= number_format((float) $sanPham["giaGiam"]) ?> đ
                            </span>

                            <span class="old-price ms-2">
                                <?= number_format((float) $sanPham["gia"]) ?> đ
                            </span>

                        <?php else: ?>

                            <span class="price">
                                <?= number_format((float) ($sanPham["gia"] ?? 0)) ?> đ
                            </span>

                        <?php endif; ?>

                    </div>

                    <!-- TÌNH TRẠNG TỒN KHO -->
                    <div class="mb-3">

                        <strong>Tình trạng:</strong>

                        <?php if ((int) $sanPham["soLuong"] > 5): ?>

                            <span class="text-success">Còn hàng</span>

                        <?php elseif ((int) $sanPham["soLuong"] > 0): ?>

                            <span class="text-warning">Sắp hết hàng</span>

                        <?php else: ?>

                            <span class="text-danger">Hết hàng</span>

                        <?php endif; ?>

                    </div>

                    <div class="mb-4">
                        <strong>Số lượng tồn:</strong>
                        <?= (int) ($sanPham["soLuong"] ?? 0) ?>
                    </div>

                    <!-- MÔ TẢ -->
                    <div class="mb-4">
                        <h5>Mô tả sản phẩm</h5>

                        <p class="description">
                            <?= nl2br(htmlspecialchars($sanPham["moTa"] ?? "")) ?>
                        </p>
                    </div>

                    <!-- NÚT THAO TÁC -->
                    <div>

                        <a
                            href="/TiMiShop/index.php?url=KhachHang/index"
                            class="btn btn-secondary"
                        >
                            ← Quay lại
                        </a>

                        <?php if ((int) ($sanPham["soLuong"] ?? 0) > 0): ?>
                            <!-- <button type="button" class="btn btn-primary"
                                onclick="tuVanSanPham(<?= (int)$sanPham['maSP'] ?>)">
                                <i class="bi bi-chat-dots"></i>
                                Tư vấn sản phẩm này
                            </button> -->

                            <a
                                href="/TiMiShop/index.php?url=GioHang/them/<?= (int) $sanPham["maSP"] ?>"
                                class="btn btn-primary ms-2"
                            >
                                Thêm vào giỏ hàng
                            </a>

                        <?php else: ?>

                            <button
                                type="button"
                                class="btn btn-secondary ms-2"
                                disabled
                            >
                                Hết hàng
                            </button>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

        <!-- PHẦN ĐÁNH GIÁ SẢN PHẨM -->
        <div class="review-section">

            <h4 class="mb-3">Đánh giá sản phẩm</h4>

            <!-- ĐIỂM TRUNG BÌNH -->
            <div class="mb-4">

                <span class="rating-stars fs-4">
                    <?= str_repeat("★", $soSaoTB) ?><?= str_repeat("☆", 5 - $soSaoTB) ?>
                </span>

                <strong class="fs-5">
                    <?= number_format($diemTB, 1) ?>/5
                </strong>

                <span class="text-muted">
                    (<?= $soLuot ?> lượt đánh giá)
                </span>

            </div>

            <!-- THÔNG BÁO SAU KHI GỬI ĐÁNH GIÁ -->
            <?php if (!empty($_SESSION["thongBaoDanhGia"])): ?>

                <div class="alert alert-info">
                    <?= htmlspecialchars($_SESSION["thongBaoDanhGia"]) ?>
                </div>

                <?php unset($_SESSION["thongBaoDanhGia"]); ?>

            <?php endif; ?>

            <!-- FORM ĐÁNH GIÁ -->
            <?php if (!empty($donHangDuDieuKien)): ?>

                <div class="border rounded p-3 mb-4">
                    <h5 class="mb-3">Viết đánh giá của bạn</h5>

                    <form method="POST"
                        action="/TiMiShop/index.php?url=DanhGia/tao"
                        enctype="multipart/form-data">

                        <input type="hidden"
                            name="maSP"
                            value="<?= (int) $sanPham["maSP"] ?>">

                        <div class="mb-3">
                            <label class="form-label d-block">Số sao</label>

                            <div class="rating-select">
                                <input type="radio" id="sao5" name="soSao" value="5" required>
                                <label for="sao5" title="5 sao">★</label>

                                <input type="radio" id="sao4" name="soSao" value="4" required>
                                <label for="sao4" title="4 sao">★</label>

                                <input type="radio" id="sao3" name="soSao" value="3" required>
                                <label for="sao3" title="3 sao">★</label>

                                <input type="radio" id="sao2" name="soSao" value="2" required>
                                <label for="sao2" title="2 sao">★</label>

                                <input type="radio" id="sao1" name="soSao" value="1" required>
                                <label for="sao1" title="1 sao">★</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nhận xét</label>

                            <textarea name="noiDung"
                                class="form-control"
                                rows="4"
                                maxlength="2000"
                                placeholder="Chia sẻ trải nghiệm của bạn..."></textarea>
                        </div>

                        <!-- THÊM ẢNH ĐÁNH GIÁ -->
                        <div class="mb-3">
                            <label class="form-label">Hình ảnh đánh giá</label>

                            <input type="file"
                                name="hinhAnh"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp">

                            <small class="text-muted">
                                Chỉ nhận JPG, PNG, WEBP; dung lượng tối đa 3MB.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Gửi đánh giá
                        </button>
                    </form>
                </div>

            <?php elseif (empty($danhSachDanhGiaCuaToi)): ?>

                <!-- Chưa đủ điều kiện đánh giá -->

            <?php endif; ?>

            <!-- DANH SÁCH ĐÁNH GIÁ -->
            <h5 class="mb-3">Nhận xét từ khách hàng</h5>

            <?php if (empty($danhSachDanhGia)): ?>

                <div class="text-muted py-3">
                    Chưa có đánh giá nào được duyệt.
                </div>

            <?php else: ?>

                <?php foreach ($danhSachDanhGia as $dg): ?>

                    <div class="review-item">

                        <!-- TÊN KHÁCH HÀNG -->
                        <div class="fw-semibold mb-1">
                            <?= htmlspecialchars($dg["hoTen"] ?? "Khách hàng") ?>
                        </div>

                        <!-- SỐ SAO -->
                        <?php
                        $soSao = max(1, min(5, (int) ($dg["soSao"] ?? 0)));
                        ?>

                        <div class="rating-stars mb-2">
                            <?= str_repeat("★", $soSao) ?><?= str_repeat("☆", 5 - $soSao) ?>
                        </div>

                        <!-- NỘI DUNG -->
                        <?php if (!empty($dg["noiDung"])): ?>

                            <p class="mb-2">
                                <?= nl2br(htmlspecialchars($dg["noiDung"])) ?>
                            </p>

                        <?php endif; ?>

                        <!-- HIỂN THỊ ẢNH ĐÁNH GIÁ -->
                        <?php if (!empty($dg["hinhAnh"])): ?>

                            <div class="mb-2">
                                <img
                                    src="/TiMiShop/<?= htmlspecialchars($dg["hinhAnh"]) ?>"
                                    alt="Ảnh đánh giá"
                                    style="width: 150px; height: 150px; object-fit: cover; border-radius: 10px;"
                                >
                            </div>

                        <?php endif; ?>

                        <!-- NGÀY ĐÁNH GIÁ -->
                        <small class="text-muted">
                            <?= htmlspecialchars($dg["ngayTao"] ?? "") ?>
                        </small>

                        <?php if ((int) $dg["maND"] === $maNguoiDungHienTai): ?>

                            <div class="mt-3 p-3 bg-light rounded">
                                <h6>Sửa đánh giá của bạn</h6>

                                <form method="POST"
                                    action="/TiMiShop/index.php?url=DanhGia/sua"
                                    enctype="multipart/form-data">

                                    <input type="hidden"
                                        name="maDG"
                                        value="<?= (int) $dg["maDG"] ?>">

                                    <div class="mb-2">
                                        <label class="form-label">Số sao</label>

                                        <select name="soSao" class="form-select" required>
                                            <?php for ($sao = 5; $sao >= 1; $sao--): ?>
                                                <option
                                                    value="<?= $sao ?>"
                                                    <?= (int) $dg["soSao"] === $sao ? "selected" : "" ?>
                                                >
                                                    <?= $sao ?> sao
                                                </option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label">Nội dung</label>

                                        <textarea name="noiDung"
                                            class="form-control"
                                            rows="3"
                                            maxlength="2000"><?= htmlspecialchars($dg["noiDung"] ?? "") ?></textarea>
                                    </div>

                                    <!-- THAY ẢNH ĐÁNH GIÁ -->
                                    <div class="mb-2">
                                        <label class="form-label">Thay ảnh đánh giá</label>

                                        <?php if (!empty($dg["hinhAnh"])): ?>

                                            <div class="mb-2">
                                                <img
                                                    src="/TiMiShop/<?= htmlspecialchars($dg["hinhAnh"]) ?>"
                                                    alt="Ảnh hiện tại"
                                                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;"
                                                >
                                            </div>

                                        <?php endif; ?>

                                        <input type="file"
                                            name="hinhAnh"
                                            class="form-control"
                                            accept="image/jpeg,image/png,image/webp">

                                        <small class="text-muted">
                                            Không chọn ảnh mới thì giữ nguyên ảnh cũ.
                                        </small>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Lưu chỉnh sửa
                                    </button>
                                </form>

                                <form method="POST"
                                    action="/TiMiShop/index.php?url=DanhGia/xoa"
                                    class="mt-2"
                                    onsubmit="return confirm('Mày có chắc muốn xóa đánh giá này không?');">

                                    <input type="hidden"
                                        name="maDG"
                                        value="<?= (int) $dg["maDG"] ?>">

                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        Xóa đánh giá
                                    </button>
                                </form>
                            </div>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>


</body>
</html>