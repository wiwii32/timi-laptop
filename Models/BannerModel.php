<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class BannerModel extends BaseModel
{
    public function __construct()
    {
        parent::__construct();

        $this->table = "banner";
        $this->primaryKey = "maBanner";
    }

    // Lấy toàn bộ banner cho trang quản trị
    public function getAllBanner()
    {
        $sql = "SELECT *
                FROM {$this->table}
                ORDER BY thuTu ASC, maBanner DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy các slide đang hiển thị ở trang khách hàng
    public function getDanhSachSlide()
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE loai = 'slide'
                AND trangThai = 'hien'
                ORDER BY thuTu ASC, maBanner DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy các banner thông thường đang hiển thị
    public function getDanhSachBanner()
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE loai = 'banner'
                AND trangThai = 'hien'
                ORDER BY thuTu ASC, maBanner DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
