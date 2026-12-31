<?php
require_once __DIR__ . "/../APP/BaseModel.php";

class QuanLyDanhGiaModel extends BaseModel
{
    protected $table = "danh_gia";
    protected $primaryKey = "maDG";

    // Lấy danh sách đánh giá và thông tin liên quan
    public function getDanhSachDanhGia($trangThai = '', $soSao = '')
    {
        $sql = "SELECT dg.*,
                       nd.hoTen,
                       sp.tenSP
                FROM danh_gia dg
                INNER JOIN nguoi_dung nd ON dg.maND = nd.maND
                INNER JOIN san_pham sp ON dg.maSP = sp.maSP
                WHERE 1 = 1";

        $params = [];

        if ($trangThai !== '') {
            $sql .= " AND dg.trangThai = :trangThai";
            $params['trangThai'] = $trangThai;
        }

        if ($soSao !== '') {
            $sql .= " AND dg.soSao = :soSao";
            $params['soSao'] = (int) $soSao;
        }

        $sql .= " ORDER BY dg.ngayTao DESC, dg.maDG DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Thống kê tổng số, chờ duyệt, đã duyệt và điểm trung bình
    public function getThongKeDanhGia()
    {
        $sql = "SELECT
                    COUNT(*) AS tongDanhGia,
                    COALESCE(SUM(
                        CASE WHEN trangThai = 'cho_duyet'
                        THEN 1 ELSE 0 END
                    ), 0) AS choDuyet,
                    COALESCE(SUM(
                        CASE WHEN trangThai = 'da_duyet'
                        THEN 1 ELSE 0 END
                    ), 0) AS daDuyet,
                    COALESCE(SUM(
                        CASE WHEN trangThai = 'an'
                        THEN 1 ELSE 0 END
                    ), 0) AS daAn,
                    COALESCE(AVG(
                        CASE WHEN trangThai = 'da_duyet'
                        THEN soSao ELSE NULL END
                    ), 0) AS diemTrungBinh
                FROM danh_gia";

        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

    // Kiểm tra trạng thái hợp lệ và cập nhật
    public function capNhatTrangThai($maDG, $trangThai)
    {
        $trangThaiHopLe = ['cho_duyet', 'da_duyet', 'an'];

        if (!in_array($trangThai, $trangThaiHopLe, true)) {
            return false;
        }

        $sql = "UPDATE danh_gia
                SET trangThai = :trangThai
                WHERE maDG = :maDG";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'trangThai' => $trangThai,
            'maDG' => (int) $maDG
        ]);
    }

    // Xóa đánh giá theo mã đánh giá
    public function xoaDanhGiaAdmin($maDG)
    {
        $sql = "DELETE FROM danh_gia WHERE maDG = :maDG";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['maDG' => (int) $maDG]);

        return $stmt->rowCount() > 0;
    }
}
