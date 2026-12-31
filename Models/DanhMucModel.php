<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class DanhMucModel extends BaseModel
{
    protected $table = "danh_muc";
    protected $primaryKey = "maDM";
    // Kiểm tra danh mục có sản phẩm hay không
    public function coSanPham($maDM)
    {
        $sql = "SELECT COUNT(*) 
                FROM san_pham 
                WHERE maDM = :maDM";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maDM" => $maDM
        ]);

        return $stmt->fetchColumn() > 0;
    }
}