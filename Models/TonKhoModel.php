<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class TonKhoModel extends BaseModel
{
    protected $table = "san_pham";
    protected $primaryKey = "maSP";

    // Lấy danh sách sản phẩm trong kho
    public function getAllTonKho()
    {
        $sql = "SELECT san_pham.*, danh_muc.tenDM
                FROM san_pham
                INNER JOIN danh_muc
                    ON san_pham.maDM = danh_muc.maDM
                ORDER BY san_pham.maSP DESC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách sản phẩm
    public function getSanPham()
    {
        $sql = "SELECT * FROM san_pham";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy nhà cung cấp có hợp đồng còn hiệu lực
    public function getNhaCungCap()
    {
        $sql = "SELECT ncc.maNCC, ncc.tenNCC
                FROM nha_cung_cap ncc
                WHERE ncc.trangThai = 'hoat_dong'
                AND EXISTS (
                    SELECT 1
                    FROM hop_dong hd
                    WHERE hd.maNCC = ncc.maNCC
                    AND hd.trangThai = 'dang_hieu_luc'
                    AND hd.ngayBatDau <= CURDATE()
                    AND (
                        hd.ngayKetThuc IS NULL
                        OR hd.ngayKetThuc >= CURDATE()
                    )
                )
                ORDER BY ncc.tenNCC ASC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kiểm tra nhà cung cấp có hợp đồng còn hiệu lực không
    public function kiemTraHopDongHieuLuc($maNCC)
    {
        $sql = "SELECT COUNT(*)
                FROM nha_cung_cap ncc
                INNER JOIN hop_dong hd
                    ON ncc.maNCC = hd.maNCC
                WHERE ncc.maNCC = :maNCC
                AND ncc.trangThai = 'hoat_dong'
                AND hd.trangThai = 'dang_hieu_luc'
                AND hd.ngayBatDau <= CURDATE()
                AND (
                    hd.ngayKetThuc IS NULL
                    OR hd.ngayKetThuc >= CURDATE()
                )";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "maNCC" => $maNCC
        ]);

        return $stmt->fetchColumn() > 0;
    }

    // Kiểm tra nhà cung cấp có được phép cung cấp sản phẩm này không
    public function kiemTraDanhMucNhaCungCap($maNCC, $maSP)
    {
        $sql = "SELECT COUNT(*)
                FROM nha_cung_cap ncc

                INNER JOIN hop_dong hd
                    ON ncc.maNCC = hd.maNCC

                INNER JOIN nha_cung_cap_danh_muc nccdm
                    ON ncc.maNCC = nccdm.maNCC

                INNER JOIN san_pham sp
                    ON nccdm.maDM = sp.maDM

                WHERE ncc.maNCC = :maNCC
                AND sp.maSP = :maSP

                AND ncc.trangThai = 'hoat_dong'

                AND hd.trangThai = 'dang_hieu_luc'
                AND hd.ngayBatDau <= CURDATE()
                AND (
                    hd.ngayKetThuc IS NULL
                    OR hd.ngayKetThuc >= CURDATE()
                )";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "maNCC" => $maNCC,
            "maSP" => $maSP
        ]);

        return $stmt->fetchColumn() > 0;
    }

    // Nhập kho
    public function nhapKho($data)
    {
        try {
            $this->pdo->beginTransaction();

            // Kiểm tra nhà cung cấp có được phép cung cấp sản phẩm không
            if (!$this->kiemTraDanhMucNhaCungCap(
                $data["maNCC"],
                $data["maSP"]
            )) {
                throw new Exception(
                    "Nhà cung cấp không được phép cung cấp sản phẩm này hoặc hợp đồng không còn hiệu lực."
                );
            }

            // Thêm phiếu nhập
            $sql = "INSERT INTO phieu_nhap
                    (maSP, soLuongNhap, donGiaNhap, maNCC, maND, ghiChu)
                    VALUES
                    (:maSP, :soLuongNhap, :donGiaNhap, :maNCC, :maND, :ghiChu)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($data);

            // Cộng số lượng vào sản phẩm
            $sql = "UPDATE san_pham
                    SET soLuong = soLuong + :soLuongNhap
                    WHERE maSP = :maSP";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                "soLuongNhap" => $data["soLuongNhap"],
                "maSP" => $data["maSP"]
            ]);

            if ($stmt->rowCount() === 0) {
                throw new Exception("Không tìm thấy sản phẩm.");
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

    // Xuất kho
    public function xuatKho($data)
    {
        try {
            $this->pdo->beginTransaction();

            // Trừ số lượng trong kho
            $sql = "UPDATE san_pham
                    SET soLuong = soLuong - :soLuongXuat
                    WHERE maSP = :maSP
                    AND soLuong >= :soLuongXuat";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                "soLuongXuat" => $data["soLuongXuat"],
                "maSP" => $data["maSP"]
            ]);

            if ($stmt->rowCount() === 0) {
                throw new Exception("Không đủ số lượng tồn kho.");
            }

            // Thêm phiếu xuất
            $sql = "INSERT INTO phieu_xuat
                    (maSP, soLuongXuat, lyDoXuat, maND, ghiChu)
                    VALUES
                    (:maSP, :soLuongXuat, :lyDoXuat, :maND, :ghiChu)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($data);

            $this->pdo->commit();
            return true;

        } catch (Exception $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return false;
        }
    }

    // Lấy lịch sử nhập kho
    public function getLichSuNhap()
    {
        $sql = "SELECT phieu_nhap.*,
                       san_pham.tenSP,
                       nha_cung_cap.tenNCC,
                       nguoi_dung.hoTen
                FROM phieu_nhap

                INNER JOIN san_pham
                    ON phieu_nhap.maSP = san_pham.maSP

                INNER JOIN nguoi_dung
                    ON phieu_nhap.maND = nguoi_dung.maND

                LEFT JOIN nha_cung_cap
                    ON phieu_nhap.maNCC = nha_cung_cap.maNCC

                ORDER BY phieu_nhap.maPN DESC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy lịch sử xuất kho
    public function getLichSuXuat()
    {
        $sql = "SELECT phieu_xuat.*,
                       san_pham.tenSP,
                       nguoi_dung.hoTen
                FROM phieu_xuat

                INNER JOIN san_pham
                    ON phieu_xuat.maSP = san_pham.maSP

                INNER JOIN nguoi_dung
                    ON phieu_xuat.maND = nguoi_dung.maND

                ORDER BY phieu_xuat.maPX DESC";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
