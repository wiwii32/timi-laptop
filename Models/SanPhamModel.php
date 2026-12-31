<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class SanPhamModel extends BaseModel
{
    protected $table = "san_pham";
    protected $primaryKey = "maSP";

    // Lấy tất cả sản phẩm trong trang quản trị
    public function getAllSanPham()
    {
        $sql = "SELECT san_pham.*, danh_muc.tenDM, thuong_hieu.tenTH
                FROM san_pham
                INNER JOIN danh_muc
                ON san_pham.maDM = danh_muc.maDM
                LEFT JOIN thuong_hieu
                ON san_pham.maTH = thuong_hieu.maTH
                ORDER BY san_pham.maSP DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách danh mục
    public function getDanhMuc()
    {
        $sql = "SELECT * FROM danh_muc
                ORDER BY tenDM ASC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách thương hiệu đang hoạt động
    public function getThuongHieu()
    {
        $sql = "SELECT * FROM thuong_hieu
                WHERE trangThai = 'dang_hoat_dong'
                ORDER BY tenTH ASC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kiểm tra sản phẩm đã từng xuất hiện trong đơn hàng chưa
    public function coDonHang($maSP)
    {
        $sql = "SELECT COUNT(*)
                FROM ct_don_hang
                WHERE maSP = :maSP";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maSP" => $maSP
        ]);

        return $stmt->fetchColumn() > 0;
    }

    // Lấy sản phẩm đang bán để hiển thị ở trang khách
    public function getSanPhamDangBan()
    {
        $sql = "SELECT san_pham.*, danh_muc.tenDM, thuong_hieu.tenTH
                FROM san_pham
                INNER JOIN danh_muc
                ON san_pham.maDM = danh_muc.maDM
                LEFT JOIN thuong_hieu
                ON san_pham.maTH = thuong_hieu.maTH
                WHERE san_pham.trangThai = 'dang_ban'
                ORDER BY san_pham.maSP DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tìm kiếm, lọc và sắp xếp sản phẩm
    public function timKiemLoc(
        $tuKhoa,
        $maDM,
        $khoangGia,
        $maTH = "",
        $tinhTrang = "",
        $sapXep = ""
    ) {
        $sql = "SELECT
                    san_pham.*,
                    danh_muc.tenDM,
                    thuong_hieu.tenTH,

                    -- Tổng số lượng sản phẩm đã bán
                    COALESCE((
                        SELECT SUM(ct.soLuong)
                        FROM ct_don_hang ct
                        INNER JOIN don_hang dh
                        ON ct.maDH = dh.maDH
                        WHERE ct.maSP = san_pham.maSP
                        AND dh.trangThai IN ('da_giao', 'da_nhan_hang')
                        AND (
                            dh.phuongThucTT = 'truc_tiep'
                            OR dh.trangThaiTT = 'da_thanh_toan'
                        )
                    ), 0) AS tongDaBan,

                    -- Điểm đánh giá trung bình
                    COALESCE((
                        SELECT AVG(dg.soSao)
                        FROM danh_gia dg
                        WHERE dg.maSP = san_pham.maSP
                        AND dg.trangThai = 'da_duyet'
                    ), 0) AS diemDanhGia

                FROM san_pham

                INNER JOIN danh_muc
                ON san_pham.maDM = danh_muc.maDM

                LEFT JOIN thuong_hieu
                ON san_pham.maTH = thuong_hieu.maTH

                WHERE san_pham.trangThai = 'dang_ban'";

        $params = [];

        // Tìm theo tên sản phẩm
        if (!empty($tuKhoa)) {
            $sql .= " AND san_pham.tenSP LIKE :tuKhoa";
            $params["tuKhoa"] = "%" . $tuKhoa . "%";
        }

        // Lọc theo danh mục
        if (!empty($maDM)) {
            $sql .= " AND san_pham.maDM = :maDM";
            $params["maDM"] = $maDM;
        }

        // Lọc theo thương hiệu
        if (!empty($maTH)) {
            $sql .= " AND san_pham.maTH = :maTH";
            $params["maTH"] = $maTH;
        }

        // Lọc theo khoảng giá
        if (!empty($khoangGia)) {
            $mucGia = explode("-", $khoangGia);

            if (count($mucGia) == 2) {
                $giaMin = $mucGia[0];
                $giaMax = $mucGia[1];

                $sql .= " AND
                        (
                            CASE
                                WHEN san_pham.giaGiam > 0
                                THEN san_pham.giaGiam
                                ELSE san_pham.gia
                            END
                        )
                        BETWEEN :giaMin AND :giaMax";

                $params["giaMin"] = $giaMin;
                $params["giaMax"] = $giaMax;
            }
        }

        // Lọc theo tình trạng kho
        if ($tinhTrang == "con_hang") {
            $sql .= " AND san_pham.soLuong > 0";
        } elseif ($tinhTrang == "het_hang") {
            $sql .= " AND san_pham.soLuong <= 0";
        }

        // Sắp xếp sản phẩm
        switch ($sapXep) {

            // Giá thấp đến cao
            case "gia_tang":
                $sql .= " ORDER BY
                    CASE
                        WHEN san_pham.giaGiam > 0
                        THEN san_pham.giaGiam
                        ELSE san_pham.gia
                    END ASC";
                break;

            // Giá cao đến thấp
            case "gia_giam":
                $sql .= " ORDER BY
                    CASE
                        WHEN san_pham.giaGiam > 0
                        THEN san_pham.giaGiam
                        ELSE san_pham.gia
                    END DESC";
                break;

            // Bán chạy nhất
            case "pho_bien":
                $sql .= " ORDER BY tongDaBan DESC";
                break;

            // Đánh giá cao nhất
            case "danh_gia":
                $sql .= " ORDER BY diemDanhGia DESC";
                break;

            // Mặc định: sản phẩm mới thêm trước
            default:
                $sql .= " ORDER BY san_pham.maSP DESC";
                break;
        }

        // Thêm mã sản phẩm để thứ tự ổn định khi bằng điểm
        if ($sapXep != "") {
            $sql .= ", san_pham.maSP DESC";
        }

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy tổng số lượng sản phẩm đã bán
    public function getSoLuongDaBan($maSP)
    {
        $sql = "SELECT COALESCE(SUM(ct.soLuong), 0)
                FROM ct_don_hang ct
                INNER JOIN don_hang dh
                ON ct.maDH = dh.maDH
                WHERE ct.maSP = :maSP
                AND dh.trangThai IN ('da_giao', 'da_nhan_hang')
                AND (
                    dh.phuongThucTT = 'truc_tiep'
                    OR dh.trangThaiTT = 'da_thanh_toan'
                )";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maSP" => $maSP
        ]);

        return (int) $stmt->fetchColumn();
    }

    // Lấy sản phẩm liên quan để gợi ý trong giỏ hàng
    public function getSanPhamLienQuan($danhSachMaSP)
    {
        if (empty($danhSachMaSP)) {
            return [];
        }

        $dauHoi = implode(",", array_fill(0, count($danhSachMaSP), "?"));

        $sql = "SELECT DISTINCT sp.*, dm.tenDM
                FROM san_pham sp
                INNER JOIN danh_muc dm ON sp.maDM = dm.maDM
                WHERE sp.maDM IN (
                    SELECT DISTINCT maDM
                    FROM san_pham
                    WHERE maSP IN ($dauHoi)
                )
                AND sp.maSP NOT IN ($dauHoi)
                AND sp.trangThai = 'dang_ban'
                AND sp.soLuong > 0
                ORDER BY sp.maSP DESC
                LIMIT 8";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(
            array_merge($danhSachMaSP, $danhSachMaSP)
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}