<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class QuanLyDonHangModel extends BaseModel
{
    protected $table = "don_hang";
    protected $primaryKey = "maDH";

    // Lấy danh sách đơn hàng kèm thông tin người đặt
    public function getDanhSachDonHang()
    {
        $sql = "SELECT don_hang.*,
                       nguoi_dung.hoTen,
                       nguoi_dung.email
                FROM don_hang
                LEFT JOIN nguoi_dung
                    ON don_hang.maND = nguoi_dung.maND
                ORDER BY don_hang.maDH DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết đơn hàng và thông tin người nhận
    public function getChiTietDonHang($maDH)
    {
        $sql = "SELECT don_hang.*,
                       nguoi_dung.hoTen,
                       nguoi_dung.email,
                       ct_don_hang.maCTDH,
                       ct_don_hang.maSP,
                       ct_don_hang.tenSP,
                       ct_don_hang.gia,
                       ct_don_hang.soLuong,
                       ct_don_hang.thanhTien
                FROM don_hang
                LEFT JOIN nguoi_dung
                    ON don_hang.maND = nguoi_dung.maND
                LEFT JOIN ct_don_hang
                    ON don_hang.maDH = ct_don_hang.maDH
                WHERE don_hang.maDH = :maDH
                ORDER BY ct_don_hang.maCTDH ASC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maDH" => $maDH
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 
    // Cập nhật trạng thái đơn hàng
    public function capNhatTrangThai($maDH, $trangThaiMoi)
    {
        try {
            $this->pdo->beginTransaction();

            // 1. Lấy và khóa đơn hàng
            $sql = "SELECT maDH, phuongThucTT, trangThai, trangThaiTT
                    FROM don_hang
                    WHERE maDH = :maDH
                    FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["maDH" => $maDH]);

            $donHang = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$donHang) {
                throw new Exception("Không tìm thấy đơn hàng.");
            }

            $trangThaiCu = $donHang["trangThai"];

            // 2. Không cập nhật đơn đã hủy hoặc đã giao
            if (in_array($trangThaiCu, ["da_huy", "da_giao"], true)) {
                throw new Exception(
                    "Đơn hàng đã kết thúc, không thể cập nhật."
                );
            }

            // 3. Kiểm tra đúng quy trình chuyển trạng thái
            $cacBuoc = [
                "cho_xac_nhan" => "da_xac_nhan",
                "da_xac_nhan" => "dang_giao",
                "dang_giao" => "da_giao"
            ];

            if (
                !isset($cacBuoc[$trangThaiCu]) ||
                $cacBuoc[$trangThaiCu] !== $trangThaiMoi
            ) {
                throw new Exception(
                    "Không thể chuyển sang trạng thái này."
                );
            }

            // 4. Nếu VNPAY thì phải thanh toán thành công trước
            if (
                $trangThaiMoi === "da_giao" &&
                $donHang["phuongThucTT"] === "truc_tuyen" &&
                $donHang["trangThaiTT"] !== "da_thanh_toan"
            ) {
                throw new Exception(
                    "Đơn hàng VNPAY chưa thanh toán thành công."
                );
            }

            // 5. Cập nhật trạng thái đơn hàng
            $sql = "UPDATE don_hang
                    SET trangThai = :trangThaiMoi,
                        ngaySua = NOW()
                    WHERE maDH = :maDH
                    AND trangThai = :trangThaiCu";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                "trangThaiMoi" => $trangThaiMoi,
                "maDH" => $maDH,
                "trangThaiCu" => $trangThaiCu
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new Exception(
                    "Cập nhật thất bại. Vui lòng tải lại trang."
                );
            }

            // 6. COD giao thành công thì cập nhật đã thanh toán
            // if (
            //     $trangThaiMoi === "da_giao" &&
            //     $donHang["phuongThucTT"] === "truc_tiep"
            // ) {
            //     $sql = "UPDATE don_hang
            //             SET trangThaiTT = 'da_thanh_toan'
            //             WHERE maDH = :maDH";

            //     $stmt = $this->pdo->prepare($sql);
            //     $stmt->execute(["maDH" => $maDH]);

            //     // Cập nhật bản ghi thanh toán COD nếu có
            //     $sql = "UPDATE thanh_toan
            //             SET trangThai = 'thanh_cong',
            //                 thoiGian = COALESCE(thoiGian, NOW())
            //             WHERE maDH = :maDH
            //             AND phuongThuc = 'truc_tiep'
            //             AND trangThai = 'cho_thanh_toan'";

            //     $stmt = $this->pdo->prepare($sql);
            //     $stmt->execute(["maDH" => $maDH]);
            // }

            $this->pdo->commit();

            return [
                "success" => true,
                "message" => $trangThaiMoi === "da_giao"
                    ? "Đơn hàng đã giao thành công."
                    : "Cập nhật trạng thái đơn hàng thành công."
            ];

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return [
                "success" => false,
                "message" => $e instanceof PDOException
                    ? "Có lỗi cơ sở dữ liệu xảy ra."
                    : $e->getMessage()
            ];
        }
    }


    // Lấy thông tin khách hàng theo đơn hàng để gửi email
    public function getThongTinEmailTheoDonHang($maDH)
    {
        $sql = "SELECT nd.hoTen, nd.email
                FROM don_hang dh
                INNER JOIN nguoi_dung nd ON dh.maND = nd.maND
                WHERE dh.maDH = :maDH
                AND dh.trangThai = 'da_giao'
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maDH" => $maDH]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tạo token để khách xác nhận đã nhận hàng qua email
    public function taoTokenXacNhanNhanHang($maDH)
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash("sha256", $token);

        $sql = "UPDATE don_hang
                SET tokenXacNhan = :token,
                    hanXacNhan = DATE_ADD(NOW(), INTERVAL 7 DAY)
                WHERE maDH = :maDH
                AND trangThai = 'da_giao'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "token" => $tokenHash,
            "maDH" => $maDH
        ]);

        if ($stmt->rowCount() !== 1) {
            return false;
        }

        return $token;
    }

}
?>
