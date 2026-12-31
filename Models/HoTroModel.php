<?php

require_once __DIR__ . "/../APP/BaseModel.php";

class HoTroModel extends BaseModel
{
    public function __construct()
    {
        parent::__construct();
        $this->table = "ho_tro_chat";
        $this->primaryKey = "maChat";
    }

    // 1. Lấy cuộc trò chuyện đang mở của khách hàng
    public function getChatDangMo($maND)
    {
        $sql = "SELECT * FROM ho_tro_chat
                WHERE maND = :maND
                AND trangThai = 'dang_mo'
                ORDER BY ngayTao DESC
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maND" => $maND]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 2. Tạo cuộc trò chuyện mới
    public function taoChat($maND, $tieuDe = "Hỗ trợ khách hàng", $maSP = null)
    {
        $sql = "INSERT INTO ho_tro_chat (maND, tieuDe, maSP)
                VALUES (:maND, :tieuDe, :maSP)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ":maND" => $maND,
            ":tieuDe" => $tieuDe,
            ":maSP" => $maSP
        ]);

        return $this->pdo->lastInsertId();
    }

    // 3. Lấy thông tin một cuộc trò chuyện
    public function getChatTheoMa($maChat)
    {
        $sql = "SELECT ht.*, nd.hoTen, nd.email
                FROM ho_tro_chat ht
                JOIN nguoi_dung nd ON ht.maND = nd.maND
                WHERE ht.maChat = :maChat";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maChat" => $maChat]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 4. Lấy danh sách cuộc trò chuyện cho admin
    public function getDanhSachChat()
    {
        $sql = "SELECT 
                    ht.*,
                    nd.hoTen,
                    nd.email,
                    tn.noiDung AS tinNhanCuoi,
                    tn.ngayGui AS ngayTinNhanCuoi
                FROM ho_tro_chat ht
                JOIN nguoi_dung nd ON ht.maND = nd.maND
                LEFT JOIN tin_nhan_chat tn
                    ON tn.maTinNhan = (
                        SELECT MAX(tn2.maTinNhan)
                        FROM tin_nhan_chat tn2
                        WHERE tn2.maChat = ht.maChat
                    )
                ORDER BY COALESCE(tn.ngayGui, ht.ngayTao) DESC";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 5. Lấy danh sách tin nhắn trong cuộc trò chuyện
    public function getTinNhan($maChat)
    {
        $sql = "SELECT 
                    tn.*,
                    nd.hoTen,
                    nd.vaiTro
                FROM tin_nhan_chat tn
                JOIN nguoi_dung nd ON tn.maND = nd.maND
                WHERE tn.maChat = :maChat
                ORDER BY tn.ngayGui ASC, tn.maTinNhan ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["maChat" => $maChat]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 6. Gửi tin nhắn
    public function guiTinNhan($maChat, $maND, $noiDung)
    {
        $sql = "INSERT INTO tin_nhan_chat
                    (maChat, maND, noiDung)
                VALUES
                    (:maChat, :maND, :noiDung)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maChat" => $maChat,
            "maND" => $maND,
            "noiDung" => $noiDung
        ]);
    }

    // 7. Đánh dấu tin nhắn của người khác đã đọc
    public function danhDauDaDoc($maChat, $maND)
    {
        $sql = "UPDATE tin_nhan_chat
                SET daDoc = 1
                WHERE maChat = :maChat
                AND maND != :maND
                AND daDoc = 0";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maChat" => $maChat,
            "maND" => $maND
        ]);
    }

    // 8. Đếm tin nhắn chưa đọc
    public function demTinNhanChuaDoc($maChat, $maND)
    {
        $sql = "SELECT COUNT(*)
                FROM tin_nhan_chat
                WHERE maChat = :maChat
                AND maND != :maND
                AND daDoc = 0";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "maChat" => $maChat,
            "maND" => $maND
        ]);

        return $stmt->fetchColumn();
    }

    // 9. Cập nhật trạng thái cuộc trò chuyện
    public function capNhatTrangThai($maChat, $trangThai)
    {
        if (!in_array($trangThai, ["dang_mo", "da_dong"], true)) {
            return false;
        }

        $sql = "UPDATE ho_tro_chat
                SET trangThai = :trangThai
                WHERE maChat = :maChat";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "maChat" => $maChat,
            "trangThai" => $trangThai
        ]);
    }
    
    public function capNhatSanPham($maChat, $maSP)
    {
        $sql = "UPDATE ho_tro_chat
                SET maSP = :maSP
                WHERE maChat = :maChat";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ":maSP" => $maSP,
            ":maChat" => $maChat
        ]);
    }
}
