<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class QuanLyKhuyenMaiModel extends BaseModel
{
    protected $table = "ma_giam";
    protected $primaryKey = "maMG";

    // Lấy danh sách mã khuyến mãi
    public function getAllKhuyenMai()
    {
        $sql = "SELECT * FROM {$this->table}
                ORDER BY ngayTao DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy một mã khuyến mãi theo ID
    public function getKhuyenMaiById($maMG)
    {
        return $this->getById($maMG);
    }

    // Kiểm tra mã code có bị trùng không
    public function kiemTraMaCode($maCode, $maMG = null)
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}
                WHERE maCode = :maCode";

        $params = [
            "maCode" => $maCode
        ];

        if ($maMG !== null) {
            $sql .= " AND maMG != :maMG";
            $params["maMG"] = $maMG;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }

    // Thêm mã khuyến mãi
    public function themKhuyenMai($data)
    {
        $dataInsert = [
            "maCode"       => strtoupper(trim($data["maCode"])),
            "tenMa"        => trim($data["tenMa"]) !== ""
                                ? trim($data["tenMa"]) : null,
            "loaiGiam"     => $data["loaiGiam"],
            "giaTriGiam"   => $data["giaTriGiam"],
            "donToiThieu"  => $data["donToiThieu"] !== ""
                                ? $data["donToiThieu"] : 0,
            "giamToiDa"    => $data["giamToiDa"] !== ""
                                ? $data["giamToiDa"] : null,
            "soLuong"      => $data["soLuong"] !== ""
                                ? $data["soLuong"] : null,
            "daDung"       => 0,
            "ngayBatDau"   => $data["ngayBatDau"],
            "ngayKetThuc"  => $data["ngayKetThuc"],
            "trangThai"    => $data["trangThai"]
        ];

        return $this->insert($dataInsert);
    }

    // Cập nhật mã khuyến mãi
    public function capNhatKhuyenMai($maMG, $data)
    {
        $dataUpdate = [
            "maCode"       => strtoupper(trim($data["maCode"])),
            "tenMa"        => trim($data["tenMa"]) !== ""
                                ? trim($data["tenMa"]) : null,
            "loaiGiam"     => $data["loaiGiam"],
            "giaTriGiam"   => $data["giaTriGiam"],
            "donToiThieu"  => $data["donToiThieu"] !== ""
                                ? $data["donToiThieu"] : 0,
            "giamToiDa"    => $data["giamToiDa"] !== ""
                                ? $data["giamToiDa"] : null,
            "soLuong"      => $data["soLuong"] !== ""
                                ? $data["soLuong"] : null,
            "ngayBatDau"   => $data["ngayBatDau"],
            "ngayKetThuc"  => $data["ngayKetThuc"],
            "trangThai"    => $data["trangThai"]
        ];

        return $this->update($maMG, $dataUpdate);
    }

    // Ngừng áp dụng mã khuyến mãi
    public function ngungKhuyenMai($maMG)
    {
        $sql = "UPDATE {$this->table}
                SET trangThai = 'ngung'
                WHERE maMG = :maMG";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maMG" => $maMG
        ]);
    }
}
