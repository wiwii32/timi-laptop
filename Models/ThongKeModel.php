<?php
require_once __DIR__ . "/../APP/BaseModel.php";

class ThongKeModel extends BaseModel
{
    // Điều kiện xác định đơn hàng hợp lệ để thống kê
    private $dieuKienHoanThanh = "
        dh.trangThai IN ('da_giao', 'da_nhan_hang')
        AND (
            dh.phuongThucTT = 'truc_tiep'
            OR dh.trangThaiTT = 'da_thanh_toan'
        )
    ";

    // Điều kiện doanh thu sản phẩm sau khi phân bổ mã giảm giá
    private $doanhThuDongSanPham = "
        CASE
            WHEN dh.tienHang > 0 THEN
                ct.thanhTien -
                (ct.thanhTien * dh.tienGiam / dh.tienHang)
            ELSE ct.thanhTien
        END
    ";

    // =====================================================
    // 1. TỔNG QUAN
    // =====================================================

    // Tổng doanh thu, không bao gồm phí ship
    public function getTongDoanhThu($tuNgay, $denNgay)
    {
        $sql = "SELECT COALESCE(
                    SUM(dh.tienHang - dh.tienGiam), 0
                )
                FROM don_hang dh
                WHERE " . $this->dieuKienHoanThanh . "
                AND dh.ngayDat >= :tuNgay
                AND dh.ngayDat < DATE_ADD(:denNgay, INTERVAL 1 DAY)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "tuNgay" => $tuNgay,
            "denNgay" => $denNgay
        ]);

        return (float) $stmt->fetchColumn();
    }

    // Số đơn hàng hoàn thành
    public function getSoDonHoanThanh($tuNgay, $denNgay)
    {
        $sql = "SELECT COUNT(*)
                FROM don_hang dh
                WHERE " . $this->dieuKienHoanThanh . "
                AND dh.ngayDat >= :tuNgay
                AND dh.ngayDat < DATE_ADD(:denNgay, INTERVAL 1 DAY)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "tuNgay" => $tuNgay,
            "denNgay" => $denNgay
        ]);

        return (int) $stmt->fetchColumn();
    }

    // Tổng số sản phẩm đã bán
    public function getTongSanPhamDaBan($tuNgay, $denNgay)
    {
        $sql = "SELECT COALESCE(SUM(ct.soLuong), 0)
                FROM ct_don_hang ct
                INNER JOIN don_hang dh ON ct.maDH = dh.maDH
                WHERE " . $this->dieuKienHoanThanh . "
                AND dh.ngayDat >= :tuNgay
                AND dh.ngayDat < DATE_ADD(:denNgay, INTERVAL 1 DAY)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "tuNgay" => $tuNgay,
            "denNgay" => $denNgay
        ]);

        return (int) $stmt->fetchColumn();
    }

    // Tổng số mặt hàng đang quản lý
    public function getTongSoSanPham()
    {
        $sql = "SELECT COUNT(*) FROM san_pham";

        return (int) $this->pdo->query($sql)->fetchColumn();
    }

    // =====================================================
    // 2. THỐNG KÊ DOANH THU THEO THỜI GIAN
    // =====================================================

    // Doanh thu từng ngày trong khoảng thời gian
    public function getDoanhThuTheoNgay($tuNgay, $denNgay)
    {
        $sql = "SELECT
                    DATE(dh.ngayDat) AS ngay,
                    COUNT(dh.maDH) AS soDon,
                    SUM(dh.tienHang - dh.tienGiam) AS doanhThu
                FROM don_hang dh
                WHERE " . $this->dieuKienHoanThanh . "
                AND dh.ngayDat >= :tuNgay
                AND dh.ngayDat < DATE_ADD(:denNgay, INTERVAL 1 DAY)
                GROUP BY DATE(dh.ngayDat)
                ORDER BY ngay ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "tuNgay" => $tuNgay,
            "denNgay" => $denNgay
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Doanh thu từng tháng trong một năm
    public function getDoanhThuTheoThang($nam)
    {
        $sql = "SELECT
                    MONTH(dh.ngayDat) AS thang,
                    COUNT(dh.maDH) AS soDon,
                    SUM(dh.tienHang - dh.tienGiam) AS doanhThu
                FROM don_hang dh
                WHERE " . $this->dieuKienHoanThanh . "
                AND YEAR(dh.ngayDat) = :nam
                GROUP BY MONTH(dh.ngayDat)
                ORDER BY thang ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["nam" => $nam]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Doanh thu từng năm
    public function getDoanhThuTheoNam()
    {
        $sql = "SELECT
                    YEAR(dh.ngayDat) AS nam,
                    COUNT(dh.maDH) AS soDon,
                    SUM(dh.tienHang - dh.tienGiam) AS doanhThu
                FROM don_hang dh
                WHERE " . $this->dieuKienHoanThanh . "
                GROUP BY YEAR(dh.ngayDat)
                ORDER BY nam ASC";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // =====================================================
    // 3. THỐNG KÊ SẢN PHẨM
    // =====================================================

    // Top 5 sản phẩm bán chạy
    public function getTopSanPhamBanChay($tuNgay, $denNgay)
    {
        $sql = "SELECT
                    ct.maSP,
                    ct.tenSP,
                    SUM(ct.soLuong) AS soLuongBan,
                    SUM(" . $this->doanhThuDongSanPham . ") AS doanhThu
                FROM ct_don_hang ct
                INNER JOIN don_hang dh ON ct.maDH = dh.maDH
                WHERE " . $this->dieuKienHoanThanh . "
                AND dh.ngayDat >= :tuNgay
                AND dh.ngayDat < DATE_ADD(:denNgay, INTERVAL 1 DAY)
                GROUP BY ct.maSP, ct.tenSP
                ORDER BY soLuongBan DESC, doanhThu DESC
                LIMIT 5";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "tuNgay" => $tuNgay,
            "denNgay" => $denNgay
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Top 5 sản phẩm bán chậm
    // Bao gồm cả sản phẩm chưa bán được sản phẩm nào
    
    public function getTopSanPhamBanCham($tuNgay, $denNgay)
    {
        $sql = "SELECT
                    sp.maSP,
                    sp.tenSP,
                    sp.soLuong AS tonKho,
                    COALESCE(ds.soLuongBan, 0) AS soLuongBan,
                    COALESCE(ds.doanhThu, 0) AS doanhThu
                FROM san_pham sp
                LEFT JOIN (
                    SELECT
                        ct.maSP,
                        SUM(ct.soLuong) AS soLuongBan,
                        SUM(
                            CASE
                                WHEN dh.tienHang > 0 THEN
                                    ct.thanhTien -
                                    (ct.thanhTien * dh.tienGiam / dh.tienHang)
                                ELSE ct.thanhTien
                            END
                        ) AS doanhThu
                    FROM ct_don_hang ct
                    INNER JOIN don_hang dh ON ct.maDH = dh.maDH
                    WHERE " . $this->dieuKienHoanThanh . "
                    AND dh.ngayDat >= :tuNgay
                    AND dh.ngayDat < DATE_ADD(:denNgay, INTERVAL 1 DAY)
                    GROUP BY ct.maSP
                ) ds ON sp.maSP = ds.maSP
                ORDER BY soLuongBan ASC, tonKho DESC
                LIMIT 5";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "tuNgay" => $tuNgay,
            "denNgay" => $denNgay
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Doanh thu và số lượng bán theo từng sản phẩm
    public function getDoanhThuTheoSanPham($tuNgay, $denNgay)
    {
        $sql = "SELECT
                    ct.maSP,
                    ct.tenSP,
                    SUM(ct.soLuong) AS soLuongBan,
                    SUM(" . $this->doanhThuDongSanPham . ") AS doanhThu
                FROM ct_don_hang ct
                INNER JOIN don_hang dh ON ct.maDH = dh.maDH
                WHERE " . $this->dieuKienHoanThanh . "
                AND dh.ngayDat >= :tuNgay
                AND dh.ngayDat < DATE_ADD(:denNgay, INTERVAL 1 DAY)
                GROUP BY ct.maSP, ct.tenSP
                ORDER BY doanhThu DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "tuNgay" => $tuNgay,
            "denNgay" => $denNgay
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =====================================================
    // 4. THỐNG KÊ THEO DANH MỤC
    // =====================================================

    public function getDoanhThuTheoDanhMuc($tuNgay, $denNgay)
    {
        $sql = "SELECT
                    dm.maDM,
                    dm.tenDM,
                    COALESCE(SUM(ds.soLuongBan), 0) AS soLuongBan,
                    COALESCE(SUM(ds.doanhThu), 0) AS doanhThu
                FROM danh_muc dm
                LEFT JOIN san_pham sp ON dm.maDM = sp.maDM
                LEFT JOIN (
                    SELECT
                        ct.maSP,
                        SUM(ct.soLuong) AS soLuongBan,
                        SUM(
                            CASE
                                WHEN dh.tienHang > 0 THEN
                                    ct.thanhTien -
                                    (ct.thanhTien * dh.tienGiam / dh.tienHang)
                                ELSE ct.thanhTien
                            END
                        ) AS doanhThu
                    FROM ct_don_hang ct
                    INNER JOIN don_hang dh ON ct.maDH = dh.maDH
                    WHERE " . $this->dieuKienHoanThanh . "
                    AND dh.ngayDat >= :tuNgay
                    AND dh.ngayDat < DATE_ADD(:denNgay, INTERVAL 1 DAY)
                    GROUP BY ct.maSP
                ) ds ON sp.maSP = ds.maSP
                GROUP BY dm.maDM, dm.tenDM
                ORDER BY doanhThu DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "tuNgay" => $tuNgay,
            "denNgay" => $denNgay
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =====================================================
    // 5. THỐNG KÊ TỒN KHO
    // =====================================================

    // Tổng quan tồn kho
    public function getThongKeTonKho()
    {
        $sql = "SELECT
                    COUNT(*) AS tongMatHang,
                    COALESCE(SUM(soLuong), 0) AS tongSoLuongTon,
                    SUM(CASE WHEN soLuong > 5 THEN 1 ELSE 0 END)
                        AS conHang,
                    SUM(CASE WHEN soLuong BETWEEN 1 AND 5 THEN 1 ELSE 0 END)
                        AS sapHetHang,
                    SUM(CASE WHEN soLuong = 0 THEN 1 ELSE 0 END)
                        AS hetHang
                FROM san_pham";

        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    // Danh sách sản phẩm tồn kho
    public function getDanhSachTonKho()
    {
        $sql = "SELECT
                    sp.maSP,
                    sp.tenSP,
                    dm.tenDM,
                    sp.soLuong,
                    sp.gia,
                    sp.giaGiam,
                    CASE
                        WHEN sp.soLuong = 0 THEN 'het_hang'
                        WHEN sp.soLuong <= 5 THEN 'sap_het'
                        ELSE 'con_hang'
                    END AS trangThaiTon
                FROM san_pham sp
                INNER JOIN danh_muc dm ON sp.maDM = dm.maDM
                ORDER BY sp.soLuong ASC";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // =====================================================
    // 6. TĂNG TRƯỞNG DOANH THU
    // =====================================================

    public function getTangTruongDoanhThu(
        $tuNgay,
        $denNgay,
        $tuNgayTruoc,
        $denNgayTruoc
    ) {
        $doanhThuHienTai = $this->getTongDoanhThu(
            $tuNgay,
            $denNgay
        );

        $doanhThuTruoc = $this->getTongDoanhThu(
            $tuNgayTruoc,
            $denNgayTruoc
        );

        if ($doanhThuTruoc > 0) {
            $tangTruong = (
                ($doanhThuHienTai - $doanhThuTruoc)
                / $doanhThuTruoc
            ) * 100;
        } else {
            $tangTruong = null;
        }

        return [
            "doanhThuHienTai" => $doanhThuHienTai,
            "doanhThuTruoc" => $doanhThuTruoc,
            "chenhLech" => $doanhThuHienTai - $doanhThuTruoc,
            "tangTruong" => $tangTruong
        ];
    }
}
