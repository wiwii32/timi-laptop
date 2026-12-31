<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class ThuongHieuModel extends BaseModel
{
    protected $table = "thuong_hieu";
    protected $primaryKey = "maTH";

    // Kiểm tra thương hiệu có sản phẩm hay không
    public function coSanPham($maTH)
    {
        $sql = "SELECT COUNT(*)
                FROM san_pham
                WHERE maTH = :maTH";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maTH" => $maTH
        ]);

        return $stmt->fetchColumn() > 0;
    }
}
