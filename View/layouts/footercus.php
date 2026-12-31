<?php
$danhSachBlog = $danhSachBlog ?? [];
?>
<style>
.timi-footer {
    background: #0b1730;
    color: #b9c7da;
    font-size: 14px;
    margin-top: 50px;
    font-family: inherit;
}
.timi-footer a { text-decoration: none; }

.timi-footer .footer-features {
    background: #f4f7fc;
    padding: 26px 0;
    color: #183253;
    border-bottom: 1px solid #e5ebf4;
}
.timi-footer .footer-feature {
    display: flex;
    align-items: center;
    gap: 14px;
    height: 100%;
    padding: 5px 10px;
}
.timi-footer .footer-feature > i {
    font-size: 30px;
    color: #287df0;
    flex-shrink: 0;
    transition: transform .25s ease;
}
.timi-footer .footer-feature:hover > i {
    transform: translateY(-3px);
}
.timi-footer .footer-feature h6 {
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 5px;
    color: #172f50;
}
.timi-footer .footer-feature p {
    font-size: 12px;
    color: #78869a;
    margin: 0;
    line-height: 1.6;
}

.timi-footer .footer-main {
    padding-top: 48px;
    padding-bottom: 42px;
}
.timi-footer .footer-logo {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #fff;
    font-size: 28px;
    font-weight: 800;
    letter-spacing: -.5px;
    margin-bottom: 12px;
    transition: color .25s ease;
}
.timi-footer .footer-logo:hover { color: #78b5ff; }
.timi-footer .footer-logo i {
    color: #3990ff;
    font-size: 34px;
}
.timi-footer .footer-slogan {
    color: #78b5ff;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 16px;
}
.timi-footer .footer-desc {
    color: #aabbd1;
    line-height: 1.9;
    margin-bottom: 22px;
    max-width: 310px;
}

.timi-footer .footer-title {
    position: relative;
    color: #fff;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 25px;
    padding-bottom: 13px;
}
.timi-footer .footer-title::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 42px;
    height: 3px;
    border-radius: 10px;
    background: linear-gradient(90deg, #287df0, #64b5ff);
}

.timi-footer .footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}
.timi-footer .footer-links li { margin-bottom: 15px; }
.timi-footer .footer-links a {
    display: inline-block;
    color: #b9c7da;
    line-height: 1.7;
    transition: color .2s ease, transform .2s ease;
}
.timi-footer .footer-links a::before {
    content: "›";
    color: #4a9aff;
    font-size: 21px;
    margin-right: 10px;
    vertical-align: -1px;
}
.timi-footer .footer-links a:hover {
    color: #fff;
    transform: translateX(4px);
}

.timi-footer .footer-contact {
    list-style: none;
    padding: 0;
    margin: 0;
}
.timi-footer .footer-contact li {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    margin-bottom: 22px;
}
.timi-footer .footer-contact li > i {
    color: #58a2ff;
    font-size: 20px;
    width: 22px;
    flex-shrink: 0;
    margin-top: 2px;
}
.timi-footer .footer-contact span,
.timi-footer .footer-contact strong { display: block; }
.timi-footer .footer-contact span {
    color: #8fa5c0;
    font-size: 12px;
    margin-bottom: 5px;
}
.timi-footer .footer-contact strong {
    color: #edf4ff;
    font-weight: 600;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.timi-footer .footer-socials {
    display: flex;
    flex-wrap: wrap;
    gap: 11px;
}
.timi-footer .footer-socials a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border: 1px solid #30435f;
    border-radius: 12px;
    background: #192b46;
    color: #e7f0ff;
    font-size: 17px;
    transition: background .25s ease, border-color .25s ease,
                transform .25s ease;
}
.timi-footer .footer-socials a:hover {
    background: #287df0;
    border-color: #287df0;
    color: #fff;
    transform: translateY(-4px);
}

.timi-footer .footer-bottom {
    border-top: 1px solid #263953;
    background: #081225;
    padding: 20px 0;
}
.timi-footer .footer-bottom p {
    margin: 0;
    color: #94a7c0;
    line-height: 1.8;
}
.timi-footer .footer-bottom strong { color: #fff; }
.timi-footer .footer-payment {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}
.timi-footer .footer-payment span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid #30435f;
    border-radius: 7px;
    padding: 7px 11px;
    background: #12213a;
    color: #d0deef;
    font-size: 12px;
    white-space: nowrap;
}
/* .g-4, .gy-4 {
    --bs-gutter-y: 1.5rem;
    display: flex;
    justify-content: space-evenly;
} */

@media (max-width: 991.98px) {
    .timi-footer .footer-main {
        padding-top: 38px;
        padding-bottom: 28px;
    }
    .timi-footer .footer-feature {
        padding: 0;
        gap: 10px;
    }
    .timi-footer .footer-feature > i { font-size: 26px; }
}

@media (max-width: 767.98px) {
    .timi-footer { margin-top: 35px; }
    .timi-footer .footer-features { padding: 22px 0; }
    .timi-footer .footer-feature {
        align-items: flex-start;
        gap: 9px;
    }
    .timi-footer .footer-feature > i { font-size: 23px; }
    .timi-footer .footer-feature h6 {
        font-size: 12px;
        line-height: 1.6;
    }
    .timi-footer .footer-feature p { font-size: 11px; }
    .timi-footer .footer-main {
        padding-top: 32px;
        padding-bottom: 18px;
    }
    .timi-footer .footer-logo { font-size: 25px; }
    .timi-footer .footer-title {
        font-size: 15px;
        margin-bottom: 20px;
    }
    .timi-footer .footer-contact li { margin-bottom: 17px; }
    .timi-footer .footer-bottom {
        text-align: center;
        padding: 18px 0;
    }
    .timi-footer .footer-payment { justify-content: center; }
}

@media (max-width: 380px) {
    .timi-footer .footer-feature { flex-direction: column; }
    .timi-footer .footer-feature h6 { font-size: 11px; }
    .timi-footer .footer-feature p { font-size: 10px; }
}
</style>

<footer class="timi-footer">

    <!-- Thanh tiện ích -->
    <div class="footer-features">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-lg-3">
                    <div class="footer-feature">
                        <i class="bi bi-truck"></i>
                        <div>
                            <h6>Giao hàng toàn quốc</h6>
                            <p>Nhanh chóng - An toàn</p>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="footer-feature">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <h6>Bảo hành chính hãng</h6>
                            <p>An tâm khi mua sắm</p>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="footer-feature">
                        <i class="bi bi-headset"></i>
                        <div>
                            <h6>Hỗ trợ khách hàng</h6>
                            <p>Tư vấn tận tình</p>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="footer-feature">
                        <i class="bi bi-credit-card"></i>
                        <div>
                            <h6>Thanh toán linh hoạt</h6>
                            <p>COD, chuyển khoản</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nội dung footer -->
    <div class="container footer-main">
        <div class="row g-4">
       <!-- Quản lý tài khoản người dùng -->
        <div class="col-md-6 col-lg-3">
            <h5 class="footer-title">Tài khoản</h5>

            <ul class="footer-links">
                <li>
                    <a href="/TiMiShop/index.php?url=NguoiDung/taiKhoan">
                        <i class="bi bi-person-circle me-2"></i>
                        Tài khoản của tôi
                    </a>
                </li>
            </ul>
        </div>

<!-- Thông tin doanh nghiệp -->
<div class="col-md-6 col-lg-3">
    <h5 class="footer-title">Thông tin</h5>

    <ul class="footer-links">
        <li>
            <a href="/TiMiShop/View/KhachHang/thongtindoanhnghiep.php">
                Giới thiệu doanh nghiệp
            </a>
        </li>

        <li>
            <a href="/TiMiShop/View/KhachHang/chinhsachdoitra.php">
                Chính sách đổi trả
            </a>
        </li>
    </ul>
</div>


            <!-- Giới thiệu shop -->
            <div class="col-md-6 col-lg-3">
                <a href="/TiMiShop/" class="footer-logo">
                    <i class="bi bi-phone"></i> TiMi Shop
                </a>

                <p class="footer-slogan">
                    Điện thoại - Phụ kiện - Công nghệ
                </p>

                <p class="footer-desc">
                    Mang công nghệ đến gần bạn hơn với những sản phẩm
                    chất lượng, giá tốt và dịch vụ tận tâm.
                </p>

                <div class="footer-socials">
                    <a href="#" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" aria-label="Zalo">
                        <i class="bi bi-chat-dots-fill"></i>
                    </a>
                    <a href="#" aria-label="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                    <a href="#" aria-label="TikTok">
                        <i class="bi bi-tiktok"></i>
                    </a>
                </div>
            </div>

            <!-- Hỗ trợ khách hàng -->
            <div class="col-6 col-lg-3">
                <h5 class="footer-title">Hỗ trợ khách hàng</h5>

                <ul class="footer-contact">
                    <li>
                        <i class="bi bi-telephone"></i>
                        <div>
                            <span>Hotline</span>
                            <strong>0123 456 789</strong>
                        </div>
                    </li>

                    <li>
                        <i class="bi bi-envelope"></i>
                        <div>
                            <span>Email</span>
                            <strong>timi.shop@gmail.com</strong>
                        </div>
                    </li>

                    <li>
                        <i class="bi bi-geo-alt"></i>
                        <div>
                            <span>Địa chỉ</span>
                            <strong>Việt Nam</strong>
                        </div>
                    </li>
                </ul>
            </div>

            
        <!-- Blog và tin tức -->
        <div class="col-md-6 col-lg-3">
            <h5 class="footer-title">Blog & Tin tức</h5>

            <ul class="footer-links">
                <?php if (!empty($danhSachBlog)): ?>
                    <?php foreach ($danhSachBlog as $blog): ?>
                        <li>
                            <a href="/TiMiShop/index.php?url=Blog/chiTiet/<?= (int)$blog['maBV'] ?>">
                                <?= htmlspecialchars($blog['tieuDe']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>
                        <span>Chưa có bài viết</span>
                    </li>
                <?php endif; ?>
            </ul>
        </div>


        </div>
    </div>

   
    <!-- Bản quyền -->
    <div class="footer-bottom">
        <div class="container d-flex flex-column flex-md-row
                    justify-content-between align-items-center gap-3">

            <p>
                © <?= date('Y') ?> <strong>TiMi Shop</strong>.
                Tất cả quyền được bảo lưu.
            </p>

            <div class="footer-payment">
                <span><i class="bi bi-cash-stack"></i> COD</span>
                <span><i class="bi bi-bank"></i> Chuyển khoản</span>
                <span><i class="bi bi-shield-check"></i> An toàn</span>
            </div>

        </div>
    </div>

</footer>
