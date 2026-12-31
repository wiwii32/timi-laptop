<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class PhanHoiModel extends BaseModel
{
    public function __construct()
    {
        parent::__construct();
        $this->table = "phan_hoi_san_pham";
        $this->primaryKey = "maPH";
    }

    // 1. Khách hàng gửi phản hồi sản phẩm
    public function guiPhanHoi($maND, $maSP, $loaiPhanHoi, $noiDung)
    {
        $loaiHopLe = [
            "chat_luong",
            "thong_tin",
            "hinh_anh",
            "gia_ban",
            "khac"
        ];

        if (!in_array($loaiPhanHoi, $loaiHopLe, true)) {
            return false;
        }

        $sql = "INSERT INTO phan_hoi_san_pham
                    (maND, maSP, loaiPhanHoi, noiDung)
                VALUES
                    (:maND, :maSP, :loaiPhanHoi, :noiDung)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maND" => $maND,
            "maSP" => $maSP,
            "loaiPhanHoi" => $loaiPhanHoi,
            "noiDung" => $noiDung
        ]);
    }

    // 2. Lấy tất cả phản hồi cho trang quản lý
    public function getAllPhanHoi()
    {
        $sql = "SELECT
                    ph.*,
                    nd.hoTen,
                    nd.email,
                    sp.tenSP,
                    sp.hinhAnh
                FROM phan_hoi_san_pham ph
                JOIN nguoi_dung nd ON ph.maND = nd.maND
                JOIN san_pham sp ON ph.maSP = sp.maSP
                ORDER BY ph.ngayTao DESC";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Lấy chi tiết một phản hồi
    public function getPhanHoiTheoMa($maPH)
    {
        $sql = "SELECT
                    ph.*,
                    nd.hoTen,
                    nd.email,
                    sp.tenSP,
                    sp.hinhAnh,
                    sp.maSP
                FROM phan_hoi_san_pham ph
                JOIN nguoi_dung nd ON ph.maND = nd.maND
                JOIN san_pham sp ON ph.maSP = sp.maSP
                WHERE ph.maPH = :maPH";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maPH" => $maPH]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 4. Lấy phản hồi của một khách hàng
    public function getPhanHoiTheoNguoiDung($maND)
    {
        $sql = "SELECT
                    ph.*,
                    sp.tenSP,
                    sp.hinhAnh
                FROM phan_hoi_san_pham ph
                JOIN san_pham sp ON ph.maSP = sp.maSP
                WHERE ph.maND = :maND
                ORDER BY ph.ngayTao DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maND" => $maND]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 5. Lọc phản hồi theo trạng thái
    public function getPhanHoiTheoTrangThai($trangThai)
    {
        $trangThaiHopLe = [
            "cho_xu_ly",
            "da_xu_ly",
            "tu_choi"
        ];

        if (!in_array($trangThai, $trangThaiHopLe, true)) {
            return [];
        }

        $sql = "SELECT
                    ph.*,
                    nd.hoTen,
                    nd.email,
                    sp.tenSP,
                    sp.hinhAnh
                FROM phan_hoi_san_pham ph
                JOIN nguoi_dung nd ON ph.maND = nd.maND
                JOIN san_pham sp ON ph.maSP = sp.maSP
                WHERE ph.trangThai = :trangThai
                ORDER BY ph.ngayTao DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["trangThai" => $trangThai]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 6. Cập nhật trạng thái phản hồi
    public function capNhatTrangThai($maPH, $trangThai)
    {
        $trangThaiHopLe = [
            "cho_xu_ly",
            "da_xu_ly",
            "tu_choi"
        ];

        if (!in_array($trangThai, $trangThaiHopLe, true)) {
            return false;
        }

        $sql = "UPDATE phan_hoi_san_pham
                SET trangThai = :trangThai
                WHERE maPH = :maPH";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maPH" => $maPH,
            "trangThai" => $trangThai
        ]);
    }

    // 7. Thống kê số lượng phản hồi
    public function thongKePhanHoi()
    {
        $sql = "SELECT
                    COUNT(*) AS tongPhanHoi,
                    SUM(trangThai = 'cho_xu_ly') AS choXuLy,
                    SUM(trangThai = 'da_xu_ly') AS daXuLy,
                    SUM(trangThai = 'tu_choi') AS tuChoi
                FROM phan_hoi_san_pham";

        return $this->pdo->query($sql)->fetch(PDO::FETCH_ASSOC);
    }
}
