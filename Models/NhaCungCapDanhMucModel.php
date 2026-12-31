<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class NhaCungCapDanhMucModel extends BaseModel
{
    protected $table = "nha_cung_cap_danh_muc";
    protected $primaryKey = "maNCC";

    // Lấy danh sách nhà cung cấp
    public function getNhaCungCap()
    {
        $sql = "SELECT maNCC, tenNCC
                FROM nha_cung_cap
                ORDER BY tenNCC ASC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách danh mục sản phẩm
    public function getDanhMuc()
    {
        $sql = "SELECT maDM, tenDM
                FROM danh_muc
                ORDER BY tenDM ASC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách danh mục của từng nhà cung cấp
    public function getDanhSachPhanLoai()
    {
        $sql = "SELECT
                    nha_cung_cap_danh_muc.maNCC,
                    nha_cung_cap_danh_muc.maDM,
                    nha_cung_cap.tenNCC,
                    danh_muc.tenDM
                FROM nha_cung_cap_danh_muc
                INNER JOIN nha_cung_cap
                    ON nha_cung_cap_danh_muc.maNCC = nha_cung_cap.maNCC
                INNER JOIN danh_muc
                    ON nha_cung_cap_danh_muc.maDM = danh_muc.maDM
                ORDER BY nha_cung_cap.tenNCC ASC, danh_muc.tenDM ASC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh mục đã được gán cho một nhà cung cấp
    public function getDanhMucTheoNCC($maNCC)
    {
        $sql = "SELECT maDM
                FROM nha_cung_cap_danh_muc
                WHERE maNCC = :maNCC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maNCC" => $maNCC]);

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Cập nhật danh mục của nhà cung cấp
    public function capNhatDanhMuc($maNCC, $danhSachMaDM)
    {
        try {
            $this->pdo->beginTransaction();

            // Xóa các danh mục cũ
            $sql = "DELETE FROM nha_cung_cap_danh_muc
                    WHERE maNCC = :maNCC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["maNCC" => $maNCC]);

            // Thêm lại các danh mục được chọn
            if (!empty($danhSachMaDM)) {
                $sql = "INSERT INTO nha_cung_cap_danh_muc (maNCC, maDM)
                        VALUES (:maNCC, :maDM)";

                $stmt = $this->pdo->prepare($sql);

                foreach ($danhSachMaDM as $maDM) {
                    $stmt->execute([
                        "maNCC" => $maNCC,
                        "maDM" => $maDM
                    ]);
                }
            }

            $this->pdo->commit();
            return true;

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return false;
        }
    }
}
