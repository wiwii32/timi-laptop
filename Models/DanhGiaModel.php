
<?php
require_once __DIR__ . "/../APP/BaseModel.php";

class DanhGiaModel extends BaseModel
{
    protected $table = "danh_gia";
    protected $primaryKey = "maDG";

    // Lấy đánh giá đã được admin duyệt của sản phẩm.
    public function getDanhGiaDaDuyet($maSP)
    {
        $sql = "SELECT dg.*, nd.hoTen
                FROM danh_gia dg
                INNER JOIN nguoi_dung nd ON dg.maND = nd.maND
                WHERE dg.maSP = :maSP
                AND dg.trangThai = 'da_duyet'
                ORDER BY dg.ngayTao DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maSP" => $maSP]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tính điểm trung bình từ đánh giá đã duyệt.
    public function getThongKeDanhGia($maSP)
    {
        $sql = "SELECT COUNT(*) AS soLuotDanhGia,
                       COALESCE(AVG(soSao), 0) AS diemTrungBinh
                FROM danh_gia
                WHERE maSP = :maSP
                AND trangThai = 'da_duyet'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maSP" => $maSP]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy đơn hàng đã giao, chưa đánh giá sản phẩm.
    // Đơn hàng ở trạng thái đã giao thì mới được đánh giá
    public function getDonHangDuDieuKien($maND, $maSP)
    {
        $sql = "SELECT dh.maDH, dh.ngayDat
                FROM don_hang dh
                INNER JOIN ct_don_hang ct ON dh.maDH = ct.maDH
                WHERE dh.maND = :maND
                  AND ct.maSP = :maSP
                  AND dh.trangThai = 'da_nhan_hang'
                  AND NOT EXISTS (
                      SELECT 1
                      FROM danh_gia dg
                      WHERE dg.maND = dh.maND
                        AND dg.maSP = ct.maSP
                        AND dg.maDH = dh.maDH
                  )
                GROUP BY dh.maDH, dh.ngayDat
                ORDER BY dh.ngayDat DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "maND" => $maND,
            "maSP" => $maSP
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kiểm tra đơn hàng có đủ điều kiện đánh giá.
    public function kiemTraDonHangDuDieuKien($maND, $maSP, $maDH)
    {
        $sql = "SELECT COUNT(*)
                FROM don_hang dh
                INNER JOIN ct_don_hang ct ON dh.maDH = ct.maDH
                WHERE dh.maDH = :maDH
                  AND dh.maND = :maND
                  AND ct.maSP = :maSP
                  AND dh.trangThai = 'da_nhan_hang'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "maDH" => $maDH,
            "maND" => $maND,
            "maSP" => $maSP
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Thêm đánh giá kèm ảnh, mặc định chờ admin duyệt.
    public function themDanhGia($maND, $maSP, $maDH, $soSao, $noiDung, $hinhAnh = null)
    {
        $sql = "INSERT INTO danh_gia
                    (maND, maSP, maDH, soSao, noiDung, hinhAnh, trangThai)
                VALUES
                    (:maND, :maSP, :maDH, :soSao, :noiDung, :hinhAnh, 'cho_duyet')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maND" => $maND,
            "maSP" => $maSP,
            "maDH" => $maDH,
            "soSao" => $soSao,
            "noiDung" => $noiDung,
            "hinhAnh" => $hinhAnh
        ]);
    }

    // Lấy đánh giá thuộc đúng người dùng.
    public function getDanhGiaCuaNguoiDung($maDG, $maND)
    {
        $sql = "SELECT *
                FROM danh_gia
                WHERE maDG = :maDG AND maND = :maND";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "maDG" => $maDG,
            "maND" => $maND
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Sửa đánh giá, nếu có ảnh mới thì cập nhật ảnh.
    // Đánh giá sau khi sửa phải chờ admin duyệt lại.
    public function suaDanhGia($maDG, $maND, $soSao, $noiDung, $hinhAnh = null)
    {
        $sql = "UPDATE danh_gia
                SET soSao = :soSao,
                    noiDung = :noiDung,
                    hinhAnh = COALESCE(:hinhAnh, hinhAnh),
                    trangThai = 'cho_duyet'
                WHERE maDG = :maDG AND maND = :maND";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "soSao" => $soSao,
            "noiDung" => $noiDung,
            "hinhAnh" => $hinhAnh,
            "maDG" => $maDG,
            "maND" => $maND
        ]);
    }

    // Xóa đánh giá: chỉ xóa khi đúng chủ sở hữu.
    public function xoaDanhGia($maDG, $maND)
    {
        $sql = "DELETE FROM danh_gia
                WHERE maDG = :maDG AND maND = :maND";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "maDG" => $maDG,
            "maND" => $maND
        ]);

        return $stmt->rowCount() > 0;
    }
}
