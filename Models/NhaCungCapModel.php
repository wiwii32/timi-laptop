<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class NhaCungCapModel extends BaseModel
{
    protected $table = "nha_cung_cap";
    protected $primaryKey = "maNCC";

    // Lấy toàn bộ nhà cung cấp
    public function getAllNhaCungCap()
    {
        $sql = "SELECT *
                FROM nha_cung_cap
                ORDER BY maNCC DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin một nhà cung cấp
    public function getNhaCungCapById($maNCC)
    {
        $sql = "SELECT *
                FROM nha_cung_cap
                WHERE maNCC = :maNCC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maNCC" => $maNCC]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm nhà cung cấp
    public function themNhaCungCap($data)
    {
        $sql = "INSERT INTO nha_cung_cap
                (
                    tenNCC,
                    nguoiDaiDien,
                    soDienThoai,
                    email,
                    diaChi,
                    maSoThue,
                    trangThai,
                    ghiChu
                )
                VALUES
                (
                    :tenNCC,
                    :nguoiDaiDien,
                    :soDienThoai,
                    :email,
                    :diaChi,
                    :maSoThue,
                    :trangThai,
                    :ghiChu
                )";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute($data);
    }

    // Cập nhật thông tin nhà cung cấp
    public function capNhatNhaCungCap($maNCC, $data)
    {
        $sql = "UPDATE nha_cung_cap
                SET
                    tenNCC = :tenNCC,
                    nguoiDaiDien = :nguoiDaiDien,
                    soDienThoai = :soDienThoai,
                    email = :email,
                    diaChi = :diaChi,
                    maSoThue = :maSoThue,
                    ghiChu = :ghiChu
                WHERE maNCC = :maNCC";

        $data["maNCC"] = $maNCC;

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute($data);
    }

    // Thay đổi trạng thái hợp tác
    public function doiTrangThai($maNCC, $trangThai)
    {
        $sql = "UPDATE nha_cung_cap
                SET trangThai = :trangThai
                WHERE maNCC = :maNCC";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "trangThai" => $trangThai,
            "maNCC" => $maNCC
        ]);
    }
}
