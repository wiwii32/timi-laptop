
<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class BaiVietModel extends BaseModel
{
    protected $table = "bai_viet";
    protected $primaryKey = "maBV";

    // Lấy tất cả bài viết, mới nhất lên đầu
    public function getAllBaiViet()
    {
        $sql = "SELECT *
                FROM bai_viet
                ORDER BY maBV DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tìm kiếm bài viết theo tiêu đề
    public function timKiemBaiViet($tuKhoa)
    {
        $sql = "SELECT *
                FROM bai_viet
                WHERE tieuDe LIKE :tuKhoa
                ORDER BY maBV DESC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "tuKhoa" => "%" . $tuKhoa . "%"
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy bài viết theo trạng thái
    public function getBaiVietHienThi()
    {
        $sql = "SELECT *
                FROM bai_viet
                WHERE trangThai = 'hien'
                ORDER BY maBV DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cập nhật trạng thái bài viết
    public function capNhatTrangThai($maBV, $trangThai)
    {
        $sql = "UPDATE bai_viet
                SET trangThai = :trangThai
                WHERE maBV = :maBV";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "trangThai" => $trangThai,
            "maBV" => $maBV
        ]);
    }
// Lấy bài viết hiển thị ở khách
public function getBaiVietFooter()
{
    $sql = "SELECT maBV, tieuDe, moTaNgan, hinhAnh, ngayTao
            FROM bai_viet
            WHERE trangThai = 'hien'
            ORDER BY ngayTao DESC
            LIMIT 5";

    $stmt = $this->pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
