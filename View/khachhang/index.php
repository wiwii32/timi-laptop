<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chuẩn hóa dữ liệu đầu vào
$danhSach = $danhSach ?? [];
$danhMuc = $danhMuc ?? [];
$thuongHieu = $thuongHieu ?? [];
$danhSachSlide = array_values($danhSachSlide ?? []);
$danhSachBanner = array_values($danhSachBanner ?? []);
$danhSachYeuThich = array_map("intval", $danhSachYeuThich ?? []);

$tuKhoa = $tuKhoa ?? "";
$maDM = $maDM ?? "";
$maTH = $maTH ?? "";
$khoangGia = $khoangGia ?? "";
$tinhTrang = $tinhTrang ?? "";
$sapXep = $sapXep ?? "";

$laKhachHang = ($_SESSION["vaiTro"] ?? "") === "user";
$daDangNhap = isset($_SESSION["maND"]);

function e($giaTri)
{
    return htmlspecialchars((string)($giaTri ?? ""), ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiMi Shop - Điện thoại và phụ kiện</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* =========================
        BANNER THÔNG THƯỜNG
        ========================= */

        .banner-thuong-container {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .banner-thuong-item {
            position: relative;
            height: 170px;
            overflow: hidden;
            border-radius: 14px;
            background: var(--mau-dam);
            box-shadow: 0 5px 15px rgba(15, 40, 75, .12);
        }

        .banner-thuong-item a {
            display: block;
            width: 100%;
            height: 100%;
            position: relative;
        }

        .banner-thuong-item img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform .4s ease;
        }

        .banner-thuong-item:hover img {
            transform: scale(1.04);
        }

        .banner-thuong-content {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 20px 25px;
            color: white;
            background: linear-gradient(
                90deg,
                rgba(0, 20, 50, .7),
                rgba(0, 20, 50, .05)
            );
            pointer-events: none;
        }

        .banner-thuong-content h4 {
            margin-bottom: 7px;
            font-size: 21px;
            font-weight: 800;
        }

        .banner-thuong-content p {
            margin: 0;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .banner-thuong-container {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .banner-thuong-item {
                height: 145px;
            }

            .banner-thuong-content h4 {
                font-size: 18px;
            }

            .banner-thuong-content p {
                font-size: 12px;
            }
        }
        :root {
            --mau-chinh: #123b70;
            --mau-dam: #08264c;
            --mau-nhat: #eaf1fa;
            --mau-chu: #243247;
            --mau-phu: #64748b;
            --mau-do: #dc3545;
            --vien: #e3e9f1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #c1cde0ff;
            color: var(--mau-chu);
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            min-height: 72px;
            position: relative;
            z-index: 10;
        }

        .navbar .container {
            gap: 20px;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            color: var(--mau-chinh) !important;
            letter-spacing: -.5px;
        }

        .navbar-brand i {
            margin-right: 5px;
            color: var(--mau-chinh);
        }

        .navbar-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 22px;
        }

        .nav-link-custom {
            color: #34445a;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
            white-space: nowrap;
        }

        .nav-link-custom:hover {
            color: #1763b1;
        }

        .nav-link-custom i {
            margin-right: 4px;
        }

        .welcome-text {
            font-size: 14px;
            color: var(--mau-phu);
        }

        /* =========================
           BANNER SLIDER
        ========================= */

        .banner-slider {
            position: relative;
            width: 100%;
            height: 390px;
            margin-top: 28px;
            overflow: hidden;
            border-radius: 18px;
            background: var(--mau-dam);
            box-shadow: 0 8px 25px rgba(15, 40, 75, .12);
        }

        .banner-slides {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .banner-slide {
            display: none;
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        .banner-slide.active {
            display: block;
            z-index: 1;
        }

        .banner-slide img {
            width: 100%;
            height: 120%;
            object-fit: cover;
            object-position: center;
            transform: translateY(-5%);
        }

        .banner-slide > a {
            display: block;
            position: relative;
            width: 100%;
            height: 100%;
        }

        .banner-content {
            position: absolute;
            top: 50%;
            left: 7%;
            z-index: 2;
            transform: translateY(-50%);
            max-width: 48%;
            color: white;
            text-shadow: 1px 2px 7px rgba(0, 0, 0, .7);
            pointer-events: none;
        }

        .banner-content h2 {
            margin-bottom: 15px;
            font-size: 38px;
            font-weight: 800;
            line-height: 1.25;
        }

        .banner-content p {
            margin-bottom: 0;
            font-size: 17px;
            line-height: 1.6;
        }

        .banner-prev,
        .banner-next {
            position: absolute;
            top: 50%;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            transform: translateY(-50%);
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 50%;
            background: rgba(0, 0, 0, .35);
            color: white;
            font-size: 20px;
            cursor: pointer;
            transition: .2s;
        }

        .banner-prev {
            left: 16px;
        }

        .banner-next {
            right: 16px;
        }

        .banner-prev:hover,
        .banner-next:hover {
            background: rgba(0, 0, 0, .7);
        }

        .banner-dots {
            position: absolute;
            bottom: 17px;
            left: 50%;
            z-index: 3;
            display: flex;
            gap: 9px;
            transform: translateX(-50%);
        }

        .banner-dot {
            width: 10px;
            height: 10px;
            border-radius: 20px;
            background: rgba(255, 255, 255, .55);
            cursor: pointer;
            transition: .25s;
        }

        .banner-dot.active {
            width: 25px;
            background: white;
        }

        /* =========================
           KHU VỰC TÌM KIẾM
        ========================= */

        .filter-box {
            margin-top: 28px;
            padding: 22px;
            border: 1px solid var(--vien);
            border-radius: 15px;
            background: white;
            box-shadow: 0 4px 15px rgba(20, 45, 80, .04);
        }

        .filter-box .form-control,
        .filter-box .form-select {
            min-height: 43px;
            border-color: #dce3ed;
            border-radius: 8px;
            font-size: 14px;
        }

        .filter-box .form-control:focus,
        .filter-box .form-select:focus {
            border-color: #6b9ed8;
            box-shadow: 0 0 0 .2rem rgba(32, 105, 180, .12);
        }

        .btn-search {
            min-height: 43px;
            border: none;
            border-radius: 8px;
            background: var(--mau-chinh);
            color: white;
            font-weight: 600;
            transition: .2s;
        }

        .btn-search:hover {
            background: #0b2e58;
            color: white;
        }

        .btn-reset {
            min-height: 43px;
            border-radius: 8px;
            font-weight: 600;
        }

        /* =========================
           TIÊU ĐỀ SẢN PHẨM
        ========================= */

        .product-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 38px;
            margin-bottom: 20px;
        }

        .product-heading h3 {
            margin: 0;
            color: var(--mau-dam);
            font-size: 25px;
            font-weight: 800;
        }

        .product-count {
            padding: 7px 13px;
            border-radius: 20px;
            background: var(--mau-nhat);
            color: var(--mau-chinh);
            font-size: 13px;
            font-weight: 600;
        }

        /* =========================
           THẺ SẢN PHẨM
        ========================= */

        .product-card {
            height: 100%;
            overflow: hidden;
            border: 1px solid var(--vien);
            border-radius: 14px;
            background: white;
            box-shadow: 0 3px 12px rgba(20, 45, 80, .04);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(20, 45, 80, .12);
        }

        .product-image-wrapper {
            position: relative;
            height: 225px;
            overflow: hidden;
            background: white;
        }

        .product-image {
            display: block;
            width: 100%;
            height: 100%;
            padding: 15px;
            object-fit: contain;
            transition: transform .4s ease;
        }

        .product-image-wrapper:hover .product-image {
            transform: scale(1.08);
        }

        .btn-yeu-thich {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            border: 1px solid #edf0f4;
            border-radius: 50%;
            background: white;
            color: var(--mau-do);
            font-size: 19px;
            box-shadow: 0 2px 9px rgba(0, 0, 0, .12);
            cursor: pointer;
            transition: .2s;
        }

        .btn-yeu-thich:hover {
            transform: scale(1.08);
            background: var(--mau-do);
            color: white;
        }

        .product-card .card-body {
            padding: 17px;
        }

        .product-category {
            margin-bottom: 5px;
            color: #8793a3;
            font-size: 12px;
        }

        .product-brand {
            margin-bottom: 8px;
            color: #2366aa;
            font-size: 12px;
            font-weight: 600;
        }

        .product-name {
            min-height: 44px;
            margin-bottom: 8px;
            color: #26374d;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
        }

        .price {
            color: var(--mau-do);
            font-size: 20px;
            font-weight: 800;
        }

        .old-price {
            margin-top: 2px;
            color: #9aa3af;
            font-size: 13px;
            text-decoration: line-through;
        }

        .stock {
            margin-top: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-detail {
            display: block;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: var(--mau-chinh);
            color: white;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            transition: .2s;
        }

        .btn-detail:hover {
            background: #0a2c55;
            color: white;
        }

        .empty-product {
            padding: 45px 20px;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            background: white;
            color: var(--mau-phu);
            text-align: center;
        }

        .empty-product i {
            display: block;
            margin-bottom: 10px;
            color: #9aa9bc;
            font-size: 40px;
        }

        /* =========================
           FOOTER / RESPONSIVE
        ========================= */

        @media (max-width: 991px) {
            .navbar .container {
                flex-wrap: wrap;
                padding-top: 10px;
                padding-bottom: 10px;
            }

            .navbar-links {
                justify-content: flex-start;
                gap: 14px;
            }
        }

        @media (max-width: 768px) {
            .banner-slider {
                height: 235px;
                margin-top: 18px;
                border-radius: 12px;
            }

            .banner-content {
                left: 8%;
                max-width: 75%;
            }

            .banner-content h2 {
                margin-bottom: 8px;
                font-size: 23px;
            }

            .banner-content p {
                font-size: 13px;
            }

            .banner-prev,
            .banner-next {
                width: 34px;
                height: 34px;
                font-size: 16px;
            }

            .banner-prev {
                left: 8px;
            }

            .banner-next {
                right: 8px;
            }

            .filter-box {
                padding: 15px;
            }

            .product-heading h3 {
                font-size: 21px;
            }

            .product-image-wrapper {
                height: 190px;
            }

            .navbar-links {
                font-size: 13px;
            }
        }

        @media (max-width: 576px) {
            .navbar-links {
                gap: 10px;
            }

            .nav-link-custom {
                font-size: 12px;
            }

            .welcome-text {
                display: none;
            }

            .banner-slider {
                height: 190px;
            }

            .banner-content h2 {
                font-size: 19px;
            }

            .banner-content p {
                font-size: 12px;
            }

            .product-image-wrapper {
                height: 210px;
            }
        }
    </style>
</head>

<body>
<?php require_once __DIR__ . "/../HoTro/chatbox.php"; ?>

<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="/TiMiShop/index.php">
            <i class="bi bi-phone"></i> TiMi Shop
        </a>

        <div class="navbar-links">

            <a href="/TiMiShop/index.php" class="nav-link-custom">
                <i class="bi bi-grid"></i> Sản phẩm
            </a>

            <a href="/TiMiShop/index.php?url=GioHang/index" class="nav-link-custom">
                <i class="bi bi-cart3"></i> Giỏ hàng
            </a>

            <?php if ($laKhachHang): ?>
                <a href="/TiMiShop/index.php?url=YeuThich/index" class="nav-link-custom">
                    <i class="bi bi-heart"></i> Yêu thích
                </a>
            <?php endif; ?>

            <?php if ($daDangNhap): ?>
                <a href="/TiMiShop/index.php?url=DonHang/index" class="nav-link-custom">
                    <i class="bi bi-receipt"></i> Đơn hàng của tôi
                </a>
            <?php endif; ?>

            <span class="text-muted">|</span>

            <?php if ($daDangNhap): ?>

                <span class="welcome-text">
                    Xin chào, <strong><?= e($_SESSION["hoTen"] ?? "") ?></strong>
                </span>

                <a href="/TiMiShop/index.php?url=NguoiDung/dangXuat" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                </a>

            <?php else: ?>

                <a href="/TiMiShop/index.php?url=NguoiDung/login" class="btn btn-primary btn-sm">
                    <i class="bi bi-person"></i> Đăng nhập
                </a>

            <?php endif; ?>

        </div>
    </div>
</nav>

<div class="container">

    <!-- =========================
         BANNER SLIDER
    ========================= -->

    <?php if (!empty($danhSachSlide)): ?>

        <div class="banner-slider">

            <div class="banner-slides">

                <?php foreach ($danhSachSlide as $index => $slide): ?>

                    <div class="banner-slide <?= $index === 0 ? 'active' : '' ?>">

                        <?php if (!empty($slide["lienKet"])): ?>
                            <a href="<?= e($slide["lienKet"]) ?>">
                        <?php endif; ?>

                        <img
                            src="/TiMiShop/<?= e($slide["hinhAnh"] ?? "") ?>"
                            alt="<?= e($slide["tieuDe"] ?? "Banner TiMi Shop") ?>"
                        >

                        <div class="banner-content">

                            <?php if (!empty($slide["tieuDe"])): ?>
                                <h2><?= e($slide["tieuDe"]) ?></h2>
                            <?php endif; ?>

                            <?php if (!empty($slide["moTa"])): ?>
                                <p><?= e($slide["moTa"]) ?></p>
                            <?php endif; ?>

                        </div>

                        <?php if (!empty($slide["lienKet"])): ?>
                            </a>
                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </div>

            <?php if (count($danhSachSlide) > 1): ?>

                <button type="button" class="banner-prev" onclick="chuyenSlide(-1)" aria-label="Slide trước">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <button type="button" class="banner-next" onclick="chuyenSlide(1)" aria-label="Slide tiếp theo">
                    <i class="bi bi-chevron-right"></i>
                </button>

                <div class="banner-dots">

                    <?php foreach ($danhSachSlide as $index => $slide): ?>

                        <span
                            class="banner-dot <?= $index === 0 ? 'active' : '' ?>"
                            onclick="hienSlide(<?= $index ?>)"
                        ></span>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

    <?php endif; ?>

    <!-- =========================
         BANNER THÔNG THƯỜNG
    ========================= -->

    <?php if (!empty($danhSachBanner)): ?>

        <div class="banner-thuong-container">

            <?php foreach ($danhSachBanner as $banner): ?>

                <div class="banner-thuong-item">

                    <?php if (!empty($banner["lienKet"])): ?>
                        <a href="<?= e($banner["lienKet"]) ?>">
                    <?php endif; ?>

                        <img
                            src="/TiMiShop/<?= e($banner["hinhAnh"] ?? "") ?>"
                            alt="<?= e($banner["tieuDe"] ?? "Banner TiMi Shop") ?>"
                        >

                        <?php if (!empty($banner["tieuDe"]) || !empty($banner["moTa"])): ?>

                            <div class="banner-thuong-content">

                                <?php if (!empty($banner["tieuDe"])): ?>
                                    <h4><?= e($banner["tieuDe"]) ?></h4>
                                <?php endif; ?>

                                <?php if (!empty($banner["moTa"])): ?>
                                    <p><?= e($banner["moTa"]) ?></p>
                                <?php endif; ?>

                            </div>

                        <?php endif; ?>

                    <?php if (!empty($banner["lienKet"])): ?>
                        </a>
                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <!-- =========================
         TÌM KIẾM VÀ LỌC SẢN PHẨM
    ========================= -->

    <div class="filter-box">

        <form method="GET" action="/TiMiShop/index.php" class="row g-3">

            <input type="hidden" name="url" value="KhachHang/index">

            <!-- Từ khóa -->
            <div class="col-md-4">
                <input
                    type="text"
                    name="tuKhoa"
                    class="form-control"
                    placeholder="Tìm kiếm sản phẩm..."
                    value="<?= e($tuKhoa) ?>"
                >
            </div>

            <!-- Danh mục -->
            <div class="col-md-4">
                <select name="maDM" class="form-select">
                    <option value="">Tất cả danh mục</option>

                    <?php foreach ($danhMuc as $dm): ?>
                        <option
                            value="<?= e($dm["maDM"]) ?>"
                            <?= $maDM == $dm["maDM"] ? "selected" : "" ?>
                        >
                            <?= e($dm["tenDM"]) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Thương hiệu -->
            <div class="col-md-4">
                <select name="maTH" class="form-select">
                    <option value="">Tất cả thương hiệu</option>

                    <?php foreach ($thuongHieu as $th): ?>
                        <option
                            value="<?= e($th["maTH"]) ?>"
                            <?= $maTH == $th["maTH"] ? "selected" : "" ?>
                        >
                            <?= e($th["tenTH"]) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Khoảng giá -->
            <div class="col-md-3">
                <select name="khoangGia" class="form-select">

                    <option value="">Tất cả mức giá</option>

                    <option value="0-500000" <?= $khoangGia == "0-500000" ? "selected" : "" ?>>
                        Dưới 500.000đ
                    </option>

                    <option value="500000-1000000" <?= $khoangGia == "500000-1000000" ? "selected" : "" ?>>
                        500.000đ - 1.000.000đ
                    </option>

                    <option value="1000000-2000000" <?= $khoangGia == "1000000-2000000" ? "selected" : "" ?>>
                        1.000.000đ - 2.000.000đ
                    </option>

                    <option value="2000000-5000000" <?= $khoangGia == "2000000-5000000" ? "selected" : "" ?>>
                        2.000.000đ - 5.000.000đ
                    </option>

                    <option value="5000000-999999999" <?= $khoangGia == "5000000-999999999" ? "selected" : "" ?>>
                        Trên 5.000.000đ
                    </option>

                </select>
            </div>

            <!-- Tình trạng -->
            <div class="col-md-3">
                <select name="tinhTrang" class="form-select">

                    <option value="">Tất cả tình trạng</option>

                    <option value="con_hang" <?= $tinhTrang == "con_hang" ? "selected" : "" ?>>
                        Còn hàng
                    </option>

                    <option value="het_hang" <?= $tinhTrang == "het_hang" ? "selected" : "" ?>>
                        Hết hàng
                    </option>

                </select>
            </div>

            <!-- Sắp xếp -->
            <div class="col-md-3">
                <select name="sapXep" class="form-select">

                    <option value="">Mặc định</option>

                    <option value="gia_tang" <?= $sapXep == "gia_tang" ? "selected" : "" ?>>
                        Giá thấp đến cao
                    </option>

                    <option value="gia_giam" <?= $sapXep == "gia_giam" ? "selected" : "" ?>>
                        Giá cao đến thấp
                    </option>

                    <option value="pho_bien" <?= $sapXep == "pho_bien" ? "selected" : "" ?>>
                        Phổ biến nhất
                    </option>

                    <option value="danh_gia" <?= $sapXep == "danh_gia" ? "selected" : "" ?>>
                        Đánh giá cao nhất
                    </option>

                </select>
            </div>

            <!-- Nút tìm kiếm -->
            <div class="col-md-2">
                <button type="submit" class="btn btn-search w-100">
                    <i class="bi bi-search"></i> Tìm kiếm
                </button>
            </div>

            <!-- Làm mới -->
            <div class="col-md-2">
                <a href="/TiMiShop/index.php?url=KhachHang/index" class="btn btn-outline-secondary btn-reset w-100">
                    <i class="bi bi-arrow-counterclockwise"></i> Làm mới
                </a>
            </div>

        </form>

    </div>


    <!-- =========================
         DANH SÁCH SẢN PHẨM
    ========================= -->

    <div class="product-heading">

        <h3>
            <i class="bi bi-phone"></i> Sản phẩm
        </h3>

        <span class="product-count">
            <?= count($danhSach) ?> sản phẩm
        </span>

    </div>

    <div class="row g-4">

        <?php if (empty($danhSach)): ?>

            <div class="col-12">
                <div class="empty-product">
                    <i class="bi bi-search"></i>
                    <h5>Không tìm thấy sản phẩm</h5>
                    <p class="mb-0">M hãy thử thay đổi từ khóa hoặc bộ lọc nhé.</p>
                </div>
            </div>

        <?php else: ?>

            <?php foreach ($danhSach as $sanPham): ?>

                <?php
                $maSP = (int)($sanPham["maSP"] ?? 0);

                $daYeuThich = in_array(
                    $maSP,
                    $danhSachYeuThich,
                    true
                );

                $gia = (float)($sanPham["gia"] ?? 0);
                $giaGiam = (float)($sanPham["giaGiam"] ?? 0);
                $soLuong = (int)($sanPham["soLuong"] ?? 0);
                ?>

                <div class="col-6 col-md-6 col-lg-4 col-xl-3">

                    <div class="card product-card">

                        <!-- ẢNH SẢN PHẨM -->
                        <div class="product-image-wrapper">

                            <?php if (!empty($sanPham["hinhAnh"])): ?>

                                <img
                                    src="/TiMiShop/<?= e($sanPham["hinhAnh"]) ?>"
                                    class="product-image"
                                    alt="<?= e($sanPham["tenSP"] ?? "Sản phẩm") ?>"
                                >

                            <?php else: ?>

                                <div class="product-image d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image fs-1 text-muted"></i>
                                </div>

                            <?php endif; ?>


                            <!-- NÚT YÊU THÍCH -->
                            <?php if ($laKhachHang): ?>

                                <form
                                    method="POST"
                                    action="/TiMiShop/index.php?url=YeuThich/<?= $daYeuThich ? "xoa" : "them" ?>"
                                >

                                    <input type="hidden" name="maSP" value="<?= $maSP ?>">

                                    <button
                                        type="submit"
                                        class="btn-yeu-thich"
                                        title="<?= $daYeuThich ? "Bỏ yêu thích" : "Thêm vào yêu thích" ?>"
                                    >
                                        <i class="bi <?= $daYeuThich ? "bi-heart-fill" : "bi-heart" ?>"></i>
                                    </button>

                                </form>

                            <?php endif; ?>

                        </div>


                        <!-- THÔNG TIN SẢN PHẨM -->
                        <div class="card-body d-flex flex-column">

                            <div class="product-category">
                                <?= e($sanPham["tenDM"] ?? "") ?>
                            </div>

                            <?php if (!empty($sanPham["tenTH"])): ?>
                                <div class="product-brand">
                                    <i class="bi bi-tag"></i>
                                    <?= e($sanPham["tenTH"]) ?>
                                </div>
                            <?php endif; ?>

                            <div class="product-name">
                                <?= e($sanPham["tenSP"] ?? "") ?>
                            </div>


                            <!-- GIÁ -->
                            <div class="mt-2">

                                <?php if ($giaGiam > 0): ?>

                                    <div class="price">
                                        <?= number_format($giaGiam, 0, ",", ".") ?>đ
                                    </div>

                                    <div class="old-price">
                                        <?= number_format($gia, 0, ",", ".") ?>đ
                                    </div>

                                <?php else: ?>

                                    <div class="price">
                                        <?= number_format($gia, 0, ",", ".") ?>đ
                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- TỒN KHO -->
                            <div class="stock">

                                <?php if ($soLuong > 0): ?>

                                    <span class="text-success">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Còn hàng
                                    </span>

                                <?php else: ?>

                                    <span class="text-danger">
                                        <i class="bi bi-x-circle-fill"></i>
                                        Hết hàng
                                    </span>

                                <?php endif; ?>

                            </div>


                            <!-- XEM CHI TIẾT -->
                            <div class="mt-auto pt-3">

                                <a
                                    href="/TiMiShop/index.php?url=KhachHang/chiTiet/<?= $maSP ?>"
                                    class="btn-detail"
                                >
                                    <i class="bi bi-eye"></i>
                                    Xem sản phẩm
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>


<!-- =========================
     JAVASCRIPT BANNER
========================= -->

<script>
let slideHienTai = 0;
let thoiGianChuyenSlide = null;

function hienSlide(index) {
    const slides = document.querySelectorAll(".banner-slide");
    const dots = document.querySelectorAll(".banner-dot");

    if (slides.length === 0) {
        return;
    }

    slideHienTai = (index + slides.length) % slides.length;

    slides.forEach((slide, i) => {
        slide.classList.toggle("active", i === slideHienTai);
    });

    dots.forEach((dot, i) => {
        dot.classList.toggle("active", i === slideHienTai);
    });
}

function chuyenSlide(huong) {
    hienSlide(slideHienTai + huong);
    datLaiThoiGian();
}

function datLaiThoiGian() {
    if (thoiGianChuyenSlide !== null) {
        clearInterval(thoiGianChuyenSlide);
    }

    const slides = document.querySelectorAll(".banner-slide");

    if (slides.length > 1) {
        thoiGianChuyenSlide = setInterval(() => {
            hienSlide(slideHienTai + 1);
        }, 5000);
    }
}

datLaiThoiGian();
</script>
<?php require_once __DIR__ . "/../layouts/footercus.php"; ?>

</body>
</html>
