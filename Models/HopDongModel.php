<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class HopDongModel extends BaseModel
{
    protected $table = "hop_dong";
    protected $primaryKey = "maHD";

    // Lấy danh sách hợp đồng kèm tên nhà cung cấp
    public function getAllHopDong()
    {
        $sql = "SELECT hop_dong.*, nha_cung_cap.tenNCC
                FROM hop_dong
                INNER JOIN nha_cung_cap
                    ON hop_dong.maNCC = nha_cung_cap.maNCC
                ORDER BY hop_dong.maHD DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách nhà cung cấp đang hợp tác
    public function getNhaCungCap()
    {
        $sql = "SELECT maNCC, tenNCC
                FROM nha_cung_cap
                WHERE trangThai = 'hoat_dong'
                ORDER BY tenNCC ASC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
