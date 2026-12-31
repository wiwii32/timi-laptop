<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class GioHangModel extends BaseModel
{
    protected $table = "gio_hang";
    protected $primaryKey = "maGH";

    // Lấy giỏ hàng của người dùng
    public function getGioHang($maND)
    {
        $sql = "SELECT *
                FROM gio_hang
                WHERE maND = :maND";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maND" => $maND
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tạo giỏ hàng nếu người dùng chưa có
    public function taoGioHang($maND)
    {
        $sql = "INSERT INTO gio_hang (maND)
                VALUES (:maND)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maND" => $maND
        ]);

        return $this->pdo->lastInsertId();
    }

    // Lấy danh sách sản phẩm trong giỏ
    public function getChiTietGioHang($maGH)
    {
        $sql = "SELECT
                    ct_gio_hang.maCTGH,
                    ct_gio_hang.maSP,
                    ct_gio_hang.soLuong,

                    san_pham.tenSP,
                    san_pham.hinhAnh,
                    san_pham.gia,
                    san_pham.giaGiam,
                    san_pham.soLuong AS tonKho

                FROM ct_gio_hang

                INNER JOIN san_pham
                    ON ct_gio_hang.maSP = san_pham.maSP

                WHERE ct_gio_hang.maGH = :maGH

                ORDER BY ct_gio_hang.maCTGH DESC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maGH" => $maGH
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tìm sản phẩm đã có trong giỏ chưa
    public function getChiTiet($maGH, $maSP)
    {
        $sql = "SELECT *
                FROM ct_gio_hang
                WHERE maGH = :maGH
                AND maSP = :maSP";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maGH" => $maGH,
            "maSP" => $maSP
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm sản phẩm vào giỏ
    public function themSanPham($maGH, $maSP, $soLuong)
    {
        $sql = "INSERT INTO ct_gio_hang
                    (maGH, maSP, soLuong)
                VALUES
                    (:maGH, :maSP, :soLuong)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maGH" => $maGH,
            "maSP" => $maSP,
            "soLuong" => $soLuong
        ]);
    }

    // Cập nhật số lượng
    public function capNhatSoLuong($maCTGH, $soLuong)
    {
        $sql = "UPDATE ct_gio_hang
                SET soLuong = :soLuong
                WHERE maCTGH = :maCTGH";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "soLuong" => $soLuong,
            "maCTGH" => $maCTGH
        ]);
    }

    // Xóa sản phẩm khỏi giỏ
    public function xoaSanPham($maCTGH)
    {
        $sql = "DELETE FROM ct_gio_hang
                WHERE maCTGH = :maCTGH";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maCTGH" => $maCTGH
        ]);
    }

//lấy thông tin chi tiết của một sản phẩm trong giỏ hàng dựa vào mã chi tiết giỏ hàng
    public function getChiTietTheoMaCT($maCTGH)
    {
        $sql = "SELECT
                    ct_gio_hang.maCTGH,
                    ct_gio_hang.maGH,
                    ct_gio_hang.maSP,
                    ct_gio_hang.soLuong,

                    san_pham.tenSP,
                    san_pham.hinhAnh,
                    san_pham.gia,
                    san_pham.giaGiam,
                    san_pham.soLuong AS tonKho

                FROM ct_gio_hang

                INNER JOIN san_pham
                    ON ct_gio_hang.maSP = san_pham.maSP

                WHERE ct_gio_hang.maCTGH = :maCTGH";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maCTGH" => $maCTGH
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


}

