
<footer class="admin-footer">
    <div class="container-fluid px-4">
        <div class="footer-content">

            <!-- Các chức năng quản lý ở chân trang -->
            <div class="footer-links">

               
                <!-- Quản lý nhà cung cấp -->
                <a href="/TiMiShop/index.php?url=NhaCungCapDanhMuc/index"
                    class="footer-link footer-supplier-link">
                        <i class="bi bi-tags"></i>
                        <span>Danh mục nhà cung cấp</span>
                </a>
                <!-- Quản lý nhà cung cấp -->
                <a href="index.php?url=NhaCungCap/index"
                   class="footer-link footer-supplier-link">
                    <i class="bi bi-truck"></i>
                    <span>Quản lý nhà cung cấp</span>
                </a>
                <!-- Quản lý hợp đồng -->
                <a href="index.php?url=HopDong/index"
                class="footer-link">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Quản lý hợp đồng</span>
                </a>
                 <!-- Quản lý đánh giá -->
                <a href="index.php?url=QuanLyDanhGia/index"
                   class="footer-link footer-review-link">
                    <i class="bi bi-star-fill"></i>
                    <span>Quản lý đánh giá</span>
                </a>
                <!-- Quản lý hỗ trợ trực tuyến -->
                <a href="/TiMiShop/index.php?url=QuanLyHoTro/index"
                class="footer-link footer-chat-link">
                    <i class="bi bi-chat-dots-fill"></i>
                    <span>Quản lý hỗ trợ trực tuyến</span>
                </a>
            </div>

            <!-- Bản quyền -->
            <small class="footer-copyright">
                &copy; <?= date('Y') ?> TiMi Shop. All rights reserved.
            </small>

        </div>
    </div>
</footer>

<style>
    .admin-footer {
        background: #ffffff;
        border-top: 1px solid #e5e7eb;
        padding: 18px 0;
        margin-top: 30px;
        color: #64748b;
        font-size: 13px;
    }

    .admin-footer .footer-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
    }

    /* Nhóm liên kết */
    .admin-footer .footer-links {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 24px;
    }

    .admin-footer .footer-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #475569;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: color 0.2s ease;
    }

    .admin-footer .footer-link:hover {
        color: #2563eb;
    }

    .admin-footer .footer-link i {
        font-size: 16px;
        transition: transform 0.2s ease;
    }

    .admin-footer .footer-review-link i {
        color: #f59e0b;
    }

    .admin-footer .footer-supplier-link i {
        color: #2563eb;
    }

    .admin-footer .footer-link:hover i {
        transform: scale(1.1);
    }

    /* Bản quyền */
    .admin-footer .footer-copyright {
        color: #94a3b8;
        font-size: 13px;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .admin-footer {
            padding: 16px 0;
            margin-top: 20px;
        }

        .admin-footer .container-fluid {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }

        .admin-footer .footer-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .admin-footer .footer-links {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
    }
</style>

    </div> <!-- Đóng content -->
</div> <!-- Đóng main -->

</body>
</html>
