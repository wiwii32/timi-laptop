<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class DonHangModel extends BaseModel
{
    protected $table = "don_hang";
    protected $primaryKey = "maDH";

    // Tạo đơn hàng
    public function taoDonHang($duLieu)
    {
        $sql = "INSERT INTO don_hang
                    (
                        maND,
                        tenNguoiNhan,
                        sdt,
                        diaChi,
                        tienHang,
                        tienGiam,
                        phiShip,
                        tongTien,
                        phuongThucTT,
                        trangThaiTT,
                        trangThai,
                        ghiChu
                    )
                VALUES
                    (
                        :maND,
                        :tenNguoiNhan,
                        :sdt,
                        :diaChi,
                        :tienHang,
                        :tienGiam,
                        :phiShip,
                        :tongTien,
                        :phuongThucTT,
                        :trangThaiTT,
                        :trangThai,
                        :ghiChu
                    )";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maND" => $duLieu["maND"],
            "tenNguoiNhan" => $duLieu["tenNguoiNhan"],
            "sdt" => $duLieu["sdt"],
            "diaChi" => $duLieu["diaChi"],
            "tienHang" => $duLieu["tienHang"],
            "tienGiam" => $duLieu["tienGiam"],
            "phiShip" => $duLieu["phiShip"],
            "tongTien" => $duLieu["tongTien"],
            "phuongThucTT" => $duLieu["phuongThucTT"],
            "trangThaiTT" => $duLieu["trangThaiTT"],
            "trangThai" => "cho_xac_nhan",
            "ghiChu" => $duLieu["ghiChu"] ?? null
        ]);

        return $this->pdo->lastInsertId();
    }

    // Thêm chi tiết đơn hàng
    public function themChiTiet($duLieu)
    {
        $sql = "INSERT INTO ct_don_hang
                    (
                        maDH,
                        maSP,
                        tenSP,
                        gia,
                        soLuong,
                        thanhTien
                    )
                VALUES
                    (
                        :maDH,
                        :maSP,
                        :tenSP,
                        :gia,
                        :soLuong,
                        :thanhTien
                    )";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maDH" => $duLieu["maDH"],
            "maSP" => $duLieu["maSP"],
            "tenSP" => $duLieu["tenSP"],
            "gia" => $duLieu["gia"],
            "soLuong" => $duLieu["soLuong"],
            "thanhTien" => $duLieu["thanhTien"]
        ]);
    }

    // Trừ tồn kho
    public function truTonKho($maSP, $soLuong)
    {
        $sql = "UPDATE san_pham
                SET soLuong = soLuong - :soLuong
                WHERE maSP = :maSP
                AND soLuong >= :soLuong";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maSP" => $maSP,
            "soLuong" => $soLuong
        ]);

        return $stmt->rowCount() > 0;
    }

    // Xóa sản phẩm đã mua khỏi giỏ
    public function xoaKhoiGioHang($maCTGH)
    {
        $sql = "DELETE FROM ct_gio_hang
                WHERE maCTGH = :maCTGH";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maCTGH" => $maCTGH
        ]);
    }

    // Lấy danh sách đơn hàng của người dùng
    public function getDonHangTheoNguoiDung($maND)
    {
        $sql = "SELECT *
                FROM don_hang
                WHERE maND = :maND
                ORDER BY maDH DESC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maND" => $maND
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết một đơn hàng của người dùng
    public function getChiTietDonHang($maDH, $maND)
    {
        $sql = "SELECT
                    dh.*,
                    ct.maCTDH,
                    ct.maSP,
                    ct.tenSP,
                    ct.gia,
                    ct.soLuong,
                    ct.thanhTien,
                    sp.hinhAnh AS hinhAnh
                FROM don_hang dh
                JOIN ct_don_hang ct ON dh.maDH = ct.maDH
                JOIN san_pham sp ON ct.maSP = sp.maSP
                WHERE dh.maDH = :maDH
                AND dh.maND = :maND
                ORDER BY ct.maCTDH ASC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maDH" => $maDH,
            "maND" => $maND
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Hủy đơn hàng và hoàn lại tồn kho
    public function huyDonHang($maDH, $maND, $lyDo)
    {
        try {
            $this->pdo->beginTransaction();

            // 1. Kiểm tra đơn hàng và khóa bản ghi
            $sql = "SELECT maDH, maND, trangThai
                    FROM don_hang
                    WHERE maDH = :maDH
                    AND maND = :maND
                    FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                "maDH" => $maDH,
                "maND" => $maND
            ]);

            $donHang = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$donHang) {
                throw new Exception("Không tìm thấy đơn hàng.");
            }

            // Chỉ được hủy đơn đang chờ xác nhận
            if (!in_array(
                $donHang["trangThai"],
                ["cho_xac_nhan", "Chờ xác nhận"],
                true
            )) {
                throw new Exception(
                    "Đơn hàng không còn ở trạng thái chờ xác nhận nên không thể hủy."
                );
            }

            // Kiểm tra lý do hủy
            $lyDo = trim($lyDo);

            if ($lyDo === "") {
                throw new Exception("Vui lòng chọn lý do hủy đơn.");
            }

            if (mb_strlen($lyDo) > 255) {
                throw new Exception(
                    "Lý do hủy không được vượt quá 255 ký tự."
                );
            }

            // 2. Lấy các sản phẩm trong đơn hàng
            $sql = "SELECT maSP, soLuong
                    FROM ct_don_hang
                    WHERE maDH = :maDH";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["maDH" => $maDH]);

            $chiTiet = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($chiTiet)) {
                throw new Exception(
                    "Không tìm thấy sản phẩm trong đơn hàng."
                );
            }

            // 3. Cập nhật trạng thái và lưu lý do hủy
            $sql = "UPDATE don_hang
                    SET trangThai = 'da_huy',
                        lyDoHuy = :lyDoHuy,
                        ngayHuy = NOW()
                    WHERE maDH = :maDH
                    AND maND = :maND
                    AND trangThai IN ('cho_xac_nhan', 'Chờ xác nhận')";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                "lyDoHuy" => $lyDo,
                "maDH" => $maDH,
                "maND" => $maND
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new Exception(
                    "Không thể hủy đơn hàng. Vui lòng tải lại trang."
                );
            }

            // 4. Hoàn lại số lượng sản phẩm vào kho
            $sql = "UPDATE san_pham
                    SET soLuong = soLuong + :soLuong
                    WHERE maSP = :maSP";

            $stmtHoanKho = $this->pdo->prepare($sql);

            foreach ($chiTiet as $sanPham) {
                $stmtHoanKho->execute([
                    "soLuong" => $sanPham["soLuong"],
                    "maSP" => $sanPham["maSP"]
                ]);

                if ($stmtHoanKho->rowCount() !== 1) {
                    throw new Exception(
                        "Không thể hoàn kho cho sản phẩm mã "
                        . $sanPham["maSP"]
                    );
                }
            }

            // 5. Hoàn tất tất cả thao tác
            $this->pdo->commit();

            return [
                "success" => true,
                "message" => "Hủy đơn hàng thành công."
            ];

        } catch (Throwable $e) {

            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return [
                "success" => false,
                "message" => $e instanceof PDOException
                    ? "Có lỗi cơ sở dữ liệu xảy ra. Vui lòng thử lại."
                    : $e->getMessage()
            ];
        }
    }

    // Tạo bản ghi thanh toán cho đơn hàng
    public function taoBanGhiThanhToan($maDH, $soTien, $phuongThuc)
    {
        $sql = "INSERT INTO thanh_toan
                    (maDH, maGiaoDich, phuongThuc, soTien, trangThai, thoiGian)
                VALUES
                    (:maDH, NULL, :phuongThuc, :soTien, 'cho_thanh_toan', NULL)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maDH" => $maDH,
            "phuongThuc" => $phuongThuc,
            "soTien" => $soTien
        ]);
    }

    // Lấy đơn hàng và bản ghi thanh toán VNPAY của người dùng
    public function getDonHangThanhToan($maDH, $maND)
    {
        $sql = "SELECT
                    dh.*,
                    tt.maTT,
                    tt.soTien AS soTienGiaoDich,
                    tt.trangThai AS trangThaiGiaoDich
                FROM don_hang dh
                INNER JOIN thanh_toan tt ON dh.maDH = tt.maDH
                WHERE dh.maDH = :maDH
                AND dh.maND = :maND
                AND tt.phuongThuc = 'truc_tuyen'
                ORDER BY tt.maTT DESC
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maDH" => $maDH,
            "maND" => $maND
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Xử lý kết quả giao dịch VNPAY
    public function xuLyKetQuaVnpay(
        $maDH,
        $thanhCong,
        $maGiaoDich,
        $soTienVnpay
    ) {
        try {
            $this->pdo->beginTransaction();

            // Khóa đơn hàng và bản ghi thanh toán để tránh xử lý đồng thời
            $sql = "SELECT
                        dh.*,
                        tt.maTT,
                        tt.soTien AS soTienGiaoDich,
                        tt.trangThai AS trangThaiGiaoDich
                    FROM don_hang dh
                    INNER JOIN thanh_toan tt ON dh.maDH = tt.maDH
                    WHERE dh.maDH = :maDH
                    AND tt.phuongThuc = 'truc_tuyen'
                    ORDER BY tt.maTT DESC
                    LIMIT 1
                    FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["maDH" => $maDH]);

            $donHang = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$donHang) {
                $this->pdo->rollBack();

                return [
                    "processed" => false,
                    "success" => false,
                    "code" => "01",
                    "message" => "Không tìm thấy đơn hàng VNPAY."
                ];
            }

            // Đối chiếu số tiền VNPAY trả về với đơn hàng trong database
            $soTienCanThanhToan = (int) round(
                (float) $donHang["tongTien"] * 100
            );

            if (
                (int) $soTienVnpay !== $soTienCanThanhToan ||
                abs(
                    (float) $donHang["soTienGiaoDich"]
                    - (float) $donHang["tongTien"]
                ) > 0.01
            ) {
                $this->pdo->rollBack();

                return [
                    "processed" => false,
                    "success" => false,
                    "code" => "04",
                    "message" => "Số tiền giao dịch không khớp."
                ];
            }

            // Nếu giao dịch đã được xử lý thì không cập nhật hoặc hoàn kho lần nữa
            if ($donHang["trangThaiGiaoDich"] !== "cho_thanh_toan") {
                $daThanhCong =
                    $donHang["trangThaiGiaoDich"] === "thanh_cong";

                $this->pdo->commit();

                return [
                    "processed" => true,
                    "success" => $daThanhCong,
                    "already" => true,
                    "code" => "00",
                    "message" => $daThanhCong
                        ? "Giao dịch đã được xác nhận."
                        : "Giao dịch đã được xử lý trước đó."
                ];
            }

            // Không ghi nhận thanh toán thành công cho đơn đã bị hủy
            if ($donHang["trangThai"] === "da_huy" && $thanhCong) {
                $this->pdo->rollBack();

                return [
                    "processed" => false,
                    "success" => false,
                    "code" => "99",
                    "message" =>
                        "Đơn hàng đã bị hủy. Cần kiểm tra giao dịch và xử lý hoàn tiền nếu cần."
                ];
            }

            if ($thanhCong) {
                // Thanh toán thành công
                $sql = "UPDATE thanh_toan
                        SET trangThai = 'thanh_cong',
                            maGiaoDich = :maGiaoDich,
                            thoiGian = NOW()
                        WHERE maTT = :maTT
                        AND trangThai = 'cho_thanh_toan'";

                $stmt = $this->pdo->prepare($sql);

                $stmt->execute([
                    "maGiaoDich" => $maGiaoDich,
                    "maTT" => $donHang["maTT"]
                ]);

                if ($stmt->rowCount() !== 1) {
                    throw new Exception(
                        "Không thể cập nhật giao dịch thanh toán."
                    );
                }

                $sql = "UPDATE don_hang
                        SET trangThaiTT = 'da_thanh_toan'
                        WHERE maDH = :maDH
                        AND trangThaiTT = 'chua_thanh_toan'";

                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(["maDH" => $maDH]);

                if ($stmt->rowCount() !== 1) {
                    throw new Exception(
                        "Không thể cập nhật trạng thái thanh toán đơn hàng."
                    );
                }

                $this->pdo->commit();

                return [
                    "processed" => true,
                    "success" => true,
                    "code" => "00",
                    "message" => "Thanh toán VNPAY thành công."
                ];
            }

            // Giao dịch thất bại hoặc bị hủy:
            // đánh dấu thất bại và hoàn kho nếu đơn chưa bị hủy trước đó
            $sql = "UPDATE thanh_toan
                    SET trangThai = 'that_bai',
                        maGiaoDich = :maGiaoDich
                    WHERE maTT = :maTT
                    AND trangThai = 'cho_thanh_toan'";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                "maGiaoDich" => $maGiaoDich ?: null,
                "maTT" => $donHang["maTT"]
            ]);

            if ($donHang["trangThai"] !== "da_huy") {
                $sql = "SELECT maSP, soLuong
                        FROM ct_don_hang
                        WHERE maDH = :maDH";

                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(["maDH" => $maDH]);

                $chiTiet = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($chiTiet)) {
                    throw new Exception(
                        "Không tìm thấy chi tiết đơn hàng để hoàn kho."
                    );
                }

                $sql = "UPDATE san_pham
                        SET soLuong = soLuong + :soLuong
                        WHERE maSP = :maSP";

                $stmtHoanKho = $this->pdo->prepare($sql);

                foreach ($chiTiet as $sanPham) {
                    $stmtHoanKho->execute([
                        "soLuong" => $sanPham["soLuong"],
                        "maSP" => $sanPham["maSP"]
                    ]);

                    if ($stmtHoanKho->rowCount() !== 1) {
                        throw new Exception(
                            "Không thể hoàn kho cho sản phẩm."
                        );
                    }
                }

                $sql = "UPDATE don_hang
                        SET trangThai = 'da_huy',
                            lyDoHuy = 'Thanh toán VNPAY thất bại hoặc bị hủy',
                            ngayHuy = NOW()
                        WHERE maDH = :maDH
                        AND trangThai = 'cho_xac_nhan'";

                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(["maDH" => $maDH]);
            }

            $this->pdo->commit();

            return [
                "processed" => true,
                "success" => false,
                "code" => "00",
                "message" =>
                    "Giao dịch thất bại hoặc bị hủy. Đơn hàng đã được xử lý."
            ];

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return [
                "processed" => false,
                "success" => false,
                "code" => "99",
                "message" => "Không thể xử lý giao dịch. Vui lòng kiểm tra lại."
            ];
        }
    }
// Khách hàng xác nhận đã nhận hàng
public function xacNhanDaNhanHang($maDH, $maND)
{
    try {
        $this->pdo->beginTransaction();

        // Kiểm tra đơn hàng thuộc về khách hàng
        $sql = "SELECT maDH, maND, trangThai, phuongThucTT
                FROM don_hang
                WHERE maDH = :maDH
                AND maND = :maND
                FOR UPDATE";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "maDH" => $maDH,
            "maND" => $maND
        ]);

        $donHang = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$donHang) {
            throw new Exception("Không tìm thấy đơn hàng.");
        }

        // Chỉ xác nhận đơn đã giao
        if ($donHang["trangThai"] !== "da_giao") {
            throw new Exception("Đơn hàng chưa được giao hoặc đã xác nhận trước đó.");
        }

        // Cập nhật trạng thái đơn hàng
        $sql = "UPDATE don_hang
                SET trangThai = 'da_nhan_hang',
                    ngaySua = NOW()
                WHERE maDH = :maDH
                AND maND = :maND
                AND trangThai = 'da_giao'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "maDH" => $maDH,
            "maND" => $maND
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new Exception("Không thể cập nhật trạng thái đơn hàng.");
        }

        // Nếu là COD thì cập nhật trạng thái thanh toán
        if ($donHang["phuongThucTT"] === "truc_tiep") {
            $sql = "UPDATE don_hang
                    SET trangThaiTT = 'da_thanh_toan'
                    WHERE maDH = :maDH";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["maDH" => $maDH]);

            // Cập nhật bản ghi thanh toán nếu có
            $sql = "UPDATE thanh_toan
                    SET trangThai = 'thanh_cong',
                        thoiGian = COALESCE(thoiGian, NOW())
                    WHERE maDH = :maDH
                    AND phuongThuc = 'truc_tiep'
                    AND trangThai = 'cho_thanh_toan'";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["maDH" => $maDH]);
        }

        $this->pdo->commit();

        return [
            "success" => true,
            "message" => "Xác nhận đã nhận hàng thành công."
        ];

    } catch (Throwable $e) {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        return [
            "success" => false,
            "message" => $e instanceof PDOException
                ? "Có lỗi cơ sở dữ liệu xảy ra. Vui lòng thử lại."
                : $e->getMessage()
        ];
    }
}
    
// Lấy thông tin khách hàng để gửi email xác nhận nhận hàng
    public function getThongTinEmailXacNhan($maDH, $maND)
    {
        $sql = "SELECT nd.hoTen, nd.email
                FROM don_hang dh
                JOIN nguoi_dung nd ON dh.maND = nd.maND
                WHERE dh.maDH = :maDH
                AND dh.maND = :maND";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "maDH" => $maDH,
            "maND" => $maND
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // Tạo token xác nhận đơn hàng qua email
    public function taoTokenXacNhan($maDH)
    {
        // Tạo token ngẫu nhiên 32 byte (64 ký tự hex)
        $token = bin2hex(random_bytes(32));

        // Chỉ lưu mã băm của token vào database
        $tokenHash = hash("sha256", $token);

        // Token có hiệu lực trong 24 giờ
        $sql = "UPDATE don_hang
                SET tokenXacNhan = :token,
                    hanXacNhan = DATE_ADD(NOW(), INTERVAL 24 HOUR)
                WHERE maDH = :maDH
                AND trangThai = 'cho_xac_nhan'";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "token" => $tokenHash,
            "maDH" => $maDH
        ]);

        if ($stmt->rowCount() !== 1) {
            return false;
        }

        // Trả token gốc để gửi vào email
        return $token;
    }

    // Xác nhận đơn hàng bằng token từ email
    public function xacNhanDonHangQuaEmail($token)
    {
        try {
            $tokenHash = hash("sha256", $token);

            $this->pdo->beginTransaction();

            // Tìm đơn hàng có token hợp lệ và chưa hết hạn
            $sql = "SELECT maDH, trangThai
                    FROM don_hang
                    WHERE tokenXacNhan = :token
                    AND hanXacNhan >= NOW()
                    AND trangThai = 'cho_xac_nhan'
                    FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["token" => $tokenHash]);

            $donHang = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$donHang) {
                throw new Exception(
                    "Liên kết xác nhận không hợp lệ, đã hết hạn hoặc đã được sử dụng."
                );
            }

            // Cập nhật trạng thái và xóa token sau khi xác nhận
            $sql = "UPDATE don_hang
                    SET trangThai = 'da_xac_nhan',
                        tokenXacNhan = NULL,
                        hanXacNhan = NULL,
                        ngaySua = NOW()
                    WHERE maDH = :maDH
                    AND trangThai = 'cho_xac_nhan'";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                "maDH" => $donHang["maDH"]
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new Exception(
                    "Không thể xác nhận đơn hàng."
                );
            }

            $this->pdo->commit();

            return [
                "success" => true,
                "message" => "Xác nhận đơn hàng thành công.",
                "maDH" => $donHang["maDH"]
            ];

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return [
                "success" => false,
                "message" => $e instanceof PDOException
                    ? "Có lỗi cơ sở dữ liệu xảy ra. Vui lòng thử lại."
                    : $e->getMessage()
            ];
        }
    }

    // Lấy thông tin khách hàng theo mã đơn hàng để gửi email
    public function getThongTinEmailTheoDonHang($maDH)
    {
        $sql = "SELECT
                    nd.hoTen,
                    nd.email
                FROM don_hang dh
                JOIN nguoi_dung nd ON dh.maND = nd.maND
                WHERE dh.maDH = :maDH
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "maDH" => $maDH
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // Khách xác nhận đã nhận hàng bằng token trong email
    public function xacNhanDaNhanHangQuaEmail($token)
    {
        try {
            $tokenHash = hash("sha256", $token);

            $this->pdo->beginTransaction();

            // Tìm và khóa đơn hàng có token hợp lệ
            $sql = "SELECT maDH, maND, trangThai, phuongThucTT
                    FROM don_hang
                    WHERE tokenXacNhan = :token
                    AND hanXacNhan >= NOW()
                    AND trangThai = 'da_giao'
                    FOR UPDATE";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["token" => $tokenHash]);

            $donHang = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$donHang) {
                throw new Exception(
                    "Liên kết không hợp lệ, đã hết hạn hoặc đơn hàng đã được xác nhận."
                );
            }

            // Chuyển trạng thái và xóa token để chỉ sử dụng một lần
            $sql = "UPDATE don_hang
                    SET trangThai = 'da_nhan_hang',
                        tokenXacNhan = NULL,
                        hanXacNhan = NULL,
                        ngaySua = NOW()
                    WHERE maDH = :maDH
                    AND trangThai = 'da_giao'";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["maDH" => $donHang["maDH"]]);

            if ($stmt->rowCount() !== 1) {
                throw new Exception(
                    "Không thể cập nhật trạng thái đơn hàng."
                );
            }

            // Nếu là COD thì cập nhật trạng thái thanh toán
            if ($donHang["phuongThucTT"] === "truc_tiep") {
                $sql = "UPDATE don_hang
                        SET trangThaiTT = 'da_thanh_toan'
                        WHERE maDH = :maDH";

                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(["maDH" => $donHang["maDH"]]);

                $sql = "UPDATE thanh_toan
                        SET trangThai = 'thanh_cong',
                            thoiGian = COALESCE(thoiGian, NOW())
                        WHERE maDH = :maDH
                        AND phuongThuc = 'truc_tiep'
                        AND trangThai = 'cho_thanh_toan'";

                $stmt = $this->pdo->prepare($sql);
                $stmt->execute(["maDH" => $donHang["maDH"]]);
            }

            $this->pdo->commit();

            return [
                "success" => true,
                "message" => "Xác nhận đã nhận hàng thành công. Cảm ơn bạn đã mua sắm tại TiMi Shop!",
                "maDH" => $donHang["maDH"]
            ];

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return [
                "success" => false,
                "message" => $e instanceof PDOException
                    ? "Có lỗi cơ sở dữ liệu xảy ra. Vui lòng thử lại."
                    : $e->getMessage()
            ];
        }
    }
    // Tạo token xác nhận đã nhận hàng qua email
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
