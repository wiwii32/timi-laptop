<?php

require_once __DIR__ . "/../APP/Controller.php";

class BannerController extends Controller
{
    private $bannerModel;

    public function __construct()
    {
        $this->bannerModel = $this->model("BannerModel");
    }

    // Hiển thị danh sách banner
    public function index()
    {
        $this->checkRole("admin");

        $danhSach = $this->bannerModel->getAllBanner();

        $this->view("banner/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Hiển thị form thêm banner
    public function them()
    {
        $this->checkRole("admin");

        $this->view("banner/them");
    }

    // Xử lý upload ảnh
    private function xuLyUploadAnh($batBuoc = false)
    {
        if (!isset($_FILES["hinhAnh"])) {
            return $batBuoc ? false : null;
        }

        if ($_FILES["hinhAnh"]["error"] === UPLOAD_ERR_NO_FILE) {
            return $batBuoc ? false : null;
        }

        if ($_FILES["hinhAnh"]["error"] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Kiểm tra định dạng ảnh thực tế
        $thongTinAnh = getimagesize($_FILES["hinhAnh"]["tmp_name"]);

        if ($thongTinAnh === false) {
            return false;
        }

        $mime = $thongTinAnh["mime"];

        $dinhDangAnh = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        if (!isset($dinhDangAnh[$mime])) {
            return false;
        }

        // Tạo tên ảnh duy nhất
        $tenHinh = "banner_" . date("YmdHis") . "_" .
            bin2hex(random_bytes(4)) . "." . $dinhDangAnh[$mime];

        $thuMuc = __DIR__ . "/../uploads/";

        if (!is_dir($thuMuc)) {
            mkdir($thuMuc, 0777, true);
        }

        $duongDan = $thuMuc . $tenHinh;

        if (!move_uploaded_file(
            $_FILES["hinhAnh"]["tmp_name"],
            $duongDan
        )) {
            return false;
        }

        return "uploads/" . $tenHinh;
    }

    // Xử lý thêm banner
    public function luu()
    {
        $this->checkRole("admin");

        $hinhAnh = $this->xuLyUploadAnh(true);

        if ($hinhAnh === false) {
            $this->thongBao("Vui lòng chọn ảnh hợp lệ (JPG, PNG hoặc WEBP).");
            return;
        }

        $data = [
            "tieuDe" => trim($_POST["tieuDe"] ?? ""),
            "moTa" => trim($_POST["moTa"] ?? ""),
            "hinhAnh" => $hinhAnh,
            "lienKet" => trim($_POST["lienKet"] ?? ""),
            "loai" => $_POST["loai"] ?? "slide",
            "thuTu" => (int) ($_POST["thuTu"] ?? 0),
            "trangThai" => $_POST["trangThai"] ?? "hien"
        ];

        $this->bannerModel->insert($data);

        header("Location: /TiMiShop/index.php?url=Banner/index");
        exit;
    }

    // Hiển thị form sửa banner
    public function sua($id)
    {
        $this->checkRole("admin");

        $banner = $this->bannerModel->getById($id);

        if (!$banner) {
            $this->thongBao("Banner không tồn tại.");
            return;
        }

        $this->view("banner/sua", [
            "banner" => $banner
        ]);
    }

    // Xử lý cập nhật banner
    public function capNhat($id)
    {
        $this->checkRole("admin");

        $banner = $this->bannerModel->getById($id);

        if (!$banner) {
            $this->thongBao("Banner không tồn tại.");
            return;
        }

        // Mặc định giữ ảnh cũ
        $hinhAnh = $banner["hinhAnh"];

        // Nếu admin chọn ảnh mới thì upload ảnh mới
        $anhMoi = $this->xuLyUploadAnh(false);

        if ($anhMoi === false) {
            $this->thongBao("Ảnh không hợp lệ. Vui lòng chọn JPG, PNG hoặc WEBP.");
            return;
        }

        if ($anhMoi !== null) {
            $hinhAnh = $anhMoi;
        }

        $data = [
            "tieuDe" => trim($_POST["tieuDe"] ?? ""),
            "moTa" => trim($_POST["moTa"] ?? ""),
            "hinhAnh" => $hinhAnh,
            "lienKet" => trim($_POST["lienKet"] ?? ""),
            "loai" => $_POST["loai"] ?? "slide",
            "thuTu" => (int) ($_POST["thuTu"] ?? 0),
            "trangThai" => $_POST["trangThai"] ?? "hien"
        ];

        $this->bannerModel->update($id, $data);

        header("Location: /TiMiShop/index.php?url=Banner/index");
        exit;
    }

    // Xóa banner
    public function xoa($id)
    {
        $this->checkRole("admin");

        $banner = $this->bannerModel->getById($id);

        if (!$banner) {
            $this->thongBao("Banner không tồn tại.");
            return;
        }

        $this->bannerModel->delete($id);

        header("Location: /TiMiShop/index.php?url=Banner/index");
        exit;
    }

    // Ẩn hoặc hiện banner
    public function doiTrangThai($id)
    {
        $this->checkRole("admin");

        $banner = $this->bannerModel->getById($id);

        if (!$banner) {
            $this->thongBao("Banner không tồn tại.");
            return;
        }

        $trangThaiMoi = $banner["trangThai"] === "hien"
            ? "an"
            : "hien";

        $this->bannerModel->update($id, [
            "trangThai" => $trangThaiMoi
        ]);

        header("Location: /TiMiShop/index.php?url=Banner/index");
        exit;
    }
}
