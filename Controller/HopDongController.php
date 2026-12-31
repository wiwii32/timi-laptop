
<?php
require_once __DIR__ . "/../APP/Controller.php";

class HopDongController extends Controller
{
    private $hopDongModel;
    private $thuMucHopDong;

    public function __construct()
    {
        $this->hopDongModel = $this->model("HopDongModel");
        $this->thuMucHopDong = __DIR__ . "/../uploads/hop_dong/";

        if (!is_dir($this->thuMucHopDong)) {
            mkdir($this->thuMucHopDong, 0775, true);
        }
    }

    // Upload file hợp đồng
    private function uploadHopDong()
    {
        if (!isset($_FILES["fileHopDong"]) || $_FILES["fileHopDong"]["error"] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES["fileHopDong"];

        if ($file["error"] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Giới hạn dung lượng 10MB
        if ($file["size"] > 10 * 1024 * 1024) {
            return false;
        }

        $duoiFile = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

        $dinhDangChoPhep = [
            "pdf" => ["application/pdf"],
            "doc" => ["application/msword"],
            "docx" => [
                "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "application/zip",
                "application/x-zip-compressed"
            ]
        ];

        if (!isset($dinhDangChoPhep[$duoiFile])) {
            return false;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file["tmp_name"]);
        finfo_close($finfo);

        if (!in_array($mimeType, $dinhDangChoPhep[$duoiFile])) {
            return false;
        }

        $tenFile = "hopdong_" . bin2hex(random_bytes(8)) . "." . $duoiFile;
        $duongDan = $this->thuMucHopDong . $tenFile;

        if (!move_uploaded_file($file["tmp_name"], $duongDan)) {
            return false;
        }

        return "uploads/hop_dong/" . $tenFile;
    }

    // Xóa file cũ
    private function xoaFileCu($duongDan)
    {
        if (empty($duongDan)) {
            return;
        }

        $duongDanDayDu = __DIR__ . "/../" . $duongDan;

        if (is_file($duongDanDayDu)) {
            unlink($duongDanDayDu);
        }
    }

    // Danh sách hợp đồng
    public function index()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $danhSach = $this->hopDongModel->getAllHopDong();

        $this->view("hopdong/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Form thêm hợp đồng
    public function them()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $danhSachNCC = $this->hopDongModel->getNhaCungCap();

        $this->view("hopdong/them", [
            "danhSachNCC" => $danhSachNCC
        ]);
    }

    // Lưu hợp đồng mới
    public function luu()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $maNCC = $_POST["maNCC"] ?? "";
        $soHopDong = trim($_POST["soHopDong"] ?? "");
        $tenHopDong = trim($_POST["tenHopDong"] ?? "");
        $ngayBatDau = $_POST["ngayBatDau"] ?? "";

        if ($maNCC === "" || $soHopDong === "" || $tenHopDong === "" || $ngayBatDau === "") {
            echo "<script>alert('Vui lòng nhập đầy đủ thông tin bắt buộc'); history.back();</script>";
            exit;
        }

        $fileHopDong = $this->uploadHopDong();

        if ($fileHopDong === false) {
            echo "<script>alert('File không hợp lệ hoặc vượt quá 10MB. Chỉ chấp nhận PDF, DOC, DOCX'); history.back();</script>";
            exit;
        }

        $data = [
            "maNCC" => $maNCC,
            "soHopDong" => $soHopDong,
            "tenHopDong" => $tenHopDong,
            "ngayKy" => !empty($_POST["ngayKy"]) ? $_POST["ngayKy"] : null,
            "ngayBatDau" => $ngayBatDau,
            "ngayKetThuc" => !empty($_POST["ngayKetThuc"]) ? $_POST["ngayKetThuc"] : null,
            "giaTri" => $_POST["giaTri"] ?? 0,
            "fileHopDong" => $fileHopDong,
            "trangThai" => $_POST["trangThai"] ?? "cho_hieu_luc",
            "ghiChu" => trim($_POST["ghiChu"] ?? "")
        ];

        if (!$this->hopDongModel->insert($data)) {
            if ($fileHopDong) {
                $this->xoaFileCu($fileHopDong);
            }

            echo "<script>alert('Không thể lưu hợp đồng'); history.back();</script>";
            exit;
        }

        header("Location: /TiMiShop/index.php?url=HopDong/index");
        exit;
    }

    // Form sửa hợp đồng
    public function sua($maHD = null)
    {
        $this->checkRole(["admin", "nhanvien"]);

        $maHD = $maHD ?? ($_GET["id"] ?? 0);
        $hopDong = $this->hopDongModel->getById($maHD);

        if (!$hopDong) {
            echo "<script>alert('Không tìm thấy hợp đồng'); window.location.href='/TiMiShop/index.php?url=HopDong/index';</script>";
            exit;
        }

        $danhSachNCC = $this->hopDongModel->getNhaCungCap();

        $this->view("hopdong/sua", [
            "hopDong" => $hopDong,
            "danhSachNCC" => $danhSachNCC
        ]);
    }

    // Cập nhật hợp đồng
    public function capNhat()
    {
        $this->checkRole(["admin", "nhanvien"]);

        $maHD = $_POST["maHD"] ?? 0;
        $hopDongCu = $this->hopDongModel->getById($maHD);

        if (!$hopDongCu) {
            header("Location: /TiMiShop/index.php?url=HopDong/index");
            exit;
        }

        $soHopDong = trim($_POST["soHopDong"] ?? "");
        $tenHopDong = trim($_POST["tenHopDong"] ?? "");
        $ngayBatDau = $_POST["ngayBatDau"] ?? "";

        if (empty($_POST["maNCC"]) || $soHopDong === "" || $tenHopDong === "" || $ngayBatDau === "") {
            echo "<script>alert('Vui lòng nhập đầy đủ thông tin bắt buộc'); history.back();</script>";
            exit;
        }

        $fileMoi = $this->uploadHopDong();

        if ($fileMoi === false) {
            echo "<script>alert('File không hợp lệ hoặc vượt quá 10MB. Chỉ chấp nhận PDF, DOC, DOCX'); history.back();</script>";
            exit;
        }

        $data = [
            "maNCC" => $_POST["maNCC"],
            "soHopDong" => $soHopDong,
            "tenHopDong" => $tenHopDong,
            "ngayKy" => !empty($_POST["ngayKy"]) ? $_POST["ngayKy"] : null,
            "ngayBatDau" => $ngayBatDau,
            "ngayKetThuc" => !empty($_POST["ngayKetThuc"]) ? $_POST["ngayKetThuc"] : null,
            "giaTri" => $_POST["giaTri"] ?? 0,
            "fileHopDong" => $fileMoi ?? $hopDongCu["fileHopDong"],
            "trangThai" => $_POST["trangThai"] ?? "cho_hieu_luc",
            "ghiChu" => trim($_POST["ghiChu"] ?? "")
        ];

        if (!$this->hopDongModel->update($maHD, $data)) {
            if ($fileMoi) {
                $this->xoaFileCu($fileMoi);
            }

            echo "<script>alert('Không thể cập nhật hợp đồng'); history.back();</script>";
            exit;
        }

        // Chỉ xóa file cũ sau khi cập nhật thành công
        if ($fileMoi && !empty($hopDongCu["fileHopDong"])) {
            $this->xoaFileCu($hopDongCu["fileHopDong"]);
        }

        header("Location: /TiMiShop/index.php?url=HopDong/index");
        exit;
    }
}
