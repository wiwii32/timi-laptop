<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class YeuThichModel extends BaseModel
{
    protected $table = "yeu_thich";
    protected $primaryKey = "maYT";

    // Kiểm tra sản phẩm đã được yêu thích chưa
    public function kiemTraYeuThich($maND, $maSP)
    {
        $sql = "SELECT COUNT(*) FROM yeu_thich
                WHERE maND = ? AND maSP = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$maND, $maSP]);

        return $stmt->fetchColumn() > 0;
    }

    // Thêm sản phẩm yêu thích
    public function themYeuThich($maND, $maSP)
    {
        $sql = "INSERT INTO yeu_thich (maND, maSP)
                VALUES (?, ?)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$maND, $maSP]);
    }

    // Xóa sản phẩm yêu thích
    public function xoaYeuThich($maND, $maSP)
    {
        $sql = "DELETE FROM yeu_thich
                WHERE maND = ? AND maSP = ?";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$maND, $maSP]);
    }

    // Lấy danh sách sản phẩm yêu thích
    public function getDanhSachYeuThich($maND)
    {
        $sql = "SELECT san_pham.*, yeu_thich.ngayThem
                FROM yeu_thich
                JOIN san_pham ON yeu_thich.maSP = san_pham.maSP
                WHERE yeu_thich.maND = ?
                ORDER BY yeu_thich.ngayThem DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$maND]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMaSanPhamYeuThich($maND)
    {
        $sql = "SELECT maSP FROM yeu_thich WHERE maND = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$maND]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
