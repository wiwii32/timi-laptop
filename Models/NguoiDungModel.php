<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class NguoiDungModel extends BaseModel
{
    protected $table = "nguoi_dung";
    protected $primaryKey = "maND";

    // =========================
    // ĐĂNG NHẬP
    // =========================

    public function dangNhap($email, $matKhau)
    {
        $sql = "SELECT *
                FROM nguoi_dung
                WHERE email = :email
                AND matKhau = :matKhau
                AND trangThai = 'hoat_dong'";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "email" => $email,
            "matKhau" => $matKhau
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // =========================
    // KIỂM TRA EMAIL
    // =========================

    public function kiemTraEmail($email)
    {
        $sql = "SELECT *
                FROM nguoi_dung
                WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "email" => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // =========================
    // ĐĂNG KÝ
    // =========================

    public function dangKy($data)
    {
        $sql = "INSERT INTO nguoi_dung
                (
                    hoTen,
                    email,
                    matKhau,
                    sdt,
                    diaChi,
                    vaiTro,
                    trangThai
                )
                VALUES
                (
                    :hoTen,
                    :email,
                    :matKhau,
                    :sdt,
                    :diaChi,
                    'user',
                    'hoat_dong'
                )";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "hoTen" => $data["hoTen"],
            "email" => $data["email"],
            "matKhau" => $data["matKhau"],
            "sdt" => $data["sdt"],
            "diaChi" => $data["diaChi"]
        ]);
    }
    // =========================
    // LẤY THÔNG TIN TÀI KHOẢN
    // =========================
    public function getThongTinCaNhan($maND)
    {
        $sql = "SELECT maND, hoTen, email, sdt, diaChi
                FROM nguoi_dung
                WHERE maND = :maND";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maND" => $maND]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // =========================
    // KIỂM TRA EMAIL ĐÃ TỒN TẠI
    // =========================
    public function kiemTraEmailTrung($email, $maND)
    {
        $sql = "SELECT COUNT(*)
                FROM nguoi_dung
                WHERE email = :email
                AND maND != :maND";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "email" => $email,
            "maND" => $maND
        ]);

        return $stmt->fetchColumn() > 0;
    }

    // =========================
    // CẬP NHẬT THÔNG TIN CÁ NHÂN
    // =========================
    public function capNhatThongTin($data, $maND)
    {
        $sql = "UPDATE nguoi_dung
                SET hoTen = :hoTen,
                    email = :email,
                    sdt = :sdt,
                    diaChi = :diaChi
                WHERE maND = :maND";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "hoTen" => $data["hoTen"],
            "email" => $data["email"],
            "sdt" => $data["sdt"],
            "diaChi" => $data["diaChi"],
            "maND" => $maND
        ]);
    }
    
// =========================
// ĐỔI MẬT KHẨU KHÁCH HÀNG
// =========================
public function capNhatMatKhau($maND, $matKhauMoi)
{
    $sql = "UPDATE nguoi_dung
            SET matKhau = :matKhauMoi
            WHERE maND = :maND";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        "matKhauMoi" => $matKhauMoi,
        "maND" => $maND
    ]);
}
// =========================
// ĐẶT LẠI MẬT KHẨU
// =========================

public function datLaiMatKhau($email, $matKhauMoi)
{
    $sql = "UPDATE nguoi_dung
            SET matKhau = :matKhauMoi
            WHERE email = :email";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        "matKhauMoi" => $matKhauMoi,
        "email" => $email
    ]);
}

// =========================
// TÌM KIẾM VÀ THỐNG KÊ KHÁCH HÀNG
// =========================
public function getDanhSachKhachHangThongKe($tuKhoa = "")
{
    $sql = "SELECT 
                nd.maND,
                nd.hoTen,
                nd.email,
                nd.sdt,
                nd.diaChi,
                nd.trangThai,
                COALESCE(dh.soLuotMua, 0) AS soLuotMua,
                COALESCE(dh.tongChiTieu, 0) AS tongChiTieu

            FROM nguoi_dung nd

            LEFT JOIN (
                SELECT 
                    maND,

                    COUNT(
                        CASE 
                            WHEN trangThai IN ('da_giao', 'da_nhan_hang')
                            AND (
                                phuongThucTT = 'truc_tiep'
                                OR (
                                    phuongThucTT = 'truc_tuyen'
                                    AND trangThaiTT = 'da_thanh_toan'
                                )
                            )
                            THEN maDH
                        END
                    ) AS soLuotMua,

                    SUM(
                        CASE 
                            WHEN trangThai IN ('da_giao', 'da_nhan_hang')
                            AND (
                                phuongThucTT = 'truc_tiep'
                                OR (
                                    phuongThucTT = 'truc_tuyen'
                                    AND trangThaiTT = 'da_thanh_toan'
                                )
                            )
                            THEN tongTien
                            ELSE 0
                        END
                    ) AS tongChiTieu

                FROM don_hang
                GROUP BY maND

            ) dh ON nd.maND = dh.maND

            WHERE nd.vaiTro = 'user'
            AND (
                nd.hoTen LIKE :tuKhoa
                OR nd.email LIKE :tuKhoa
                OR nd.sdt LIKE :tuKhoa
                OR CAST(nd.maND AS CHAR) LIKE :tuKhoa
            )

            ORDER BY tongChiTieu DESC";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        "tuKhoa" => "%" . $tuKhoa . "%"
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
