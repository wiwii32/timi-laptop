
<?php
require_once __DIR__ . "/../APP/Controller.php";

class DanhGiaController extends Controller
{
    private $thuMucAnh = __DIR__ . "/../uploads/danh_gia/";

    private function chuyenVeSanPham($maSP)
    {
        header("Location: /TiMiShop/index.php?url=KhachHang/chiTiet/" . (int) $maSP);
        exit;
    }

    private function kiemTraDangNhap()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION["maND"])) {
            header("Location: /TiMiShop/index.php?url=NguoiDung/login");
            exit;
        }
    }

    // UPLOAD ẢNH ĐÁNH GIÁ
    // Trả về đường dẫn ảnh nếu thành công.
    // Trả về null nếu khách không chọn ảnh.
    // Trả về false nếu upload thất bại.
    private function uploadAnh()
    {
        if (
            !isset($_FILES["hinhAnh"]) ||
            $_FILES["hinhAnh"]["error"] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $file = $_FILES["hinhAnh"];

        if ($file["error"] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Giới hạn dung lượng 3MB
        if ($file["size"] > 3 * 1024 * 1024) {
            return false;
        }

        // Kiểm tra loại file thực tế
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file["tmp_name"]);

        $dinhDangChoPhep = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        if (!isset($dinhDangChoPhep[$mime])) {
            return false;
        }

        // Tạo thư mục nếu chưa tồn tại
        if (
            !is_dir($this->thuMucAnh) &&
            !mkdir($this->thuMucAnh, 0755, true)
        ) {
            return false;
        }

        // Tạo tên ảnh ngẫu nhiên, tránh trùng tên
        $tenAnh = bin2hex(random_bytes(16))
                . "." . $dinhDangChoPhep[$mime];

        $duongDan = $this->thuMucAnh . $tenAnh;

        if (!move_uploaded_file($file["tmp_name"], $duongDan)) {
            return false;
        }

        return "uploads/danh_gia/" . $tenAnh;
    }

    // XÓA FILE ẢNH CŨ
    private function xoaFileAnh($duongDan)
    {
        if (empty($duongDan)) {
            return;
        }

        $tenAnh = basename($duongDan);
        $file = $this->thuMucAnh . $tenAnh;

        if (is_file($file)) {
            unlink($file);
        }
    }

    // THÊM ĐÁNH GIÁ
    public function tao()
    {
        $this->kiemTraDangNhap();

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=KhachHang/index");
            exit;
        }

        $maND = (int) $_SESSION["maND"];
        $maSP = (int) ($_POST["maSP"] ?? 0);
        $soSao = (int) ($_POST["soSao"] ?? 0);
        $noiDung = trim($_POST["noiDung"] ?? "");

        if (
            $maSP <= 0 ||
            $soSao < 1 ||
            $soSao > 5 ||
            mb_strlen($noiDung) > 2000
        ) {
            $_SESSION["thongBaoDanhGia"] = "Thông tin đánh giá không hợp lệ.";
            $this->chuyenVeSanPham($maSP);
        }

        $danhGiaModel = $this->model("DanhGiaModel");

        // Kiểm tra đơn hàng đủ điều kiện đánh giá
        $donHangDuDieuKien = $danhGiaModel->getDonHangDuDieuKien(
            $maND,
            $maSP
        );

        if (empty($donHangDuDieuKien)) {
            $_SESSION["thongBaoDanhGia"] =
                "Bạn chưa có đơn hàng đủ điều kiện để đánh giá sản phẩm này.";

            $this->chuyenVeSanPham($maSP);
        }

        $maDH = (int) $donHangDuDieuKien[0]["maDH"];

        // Upload ảnh
        $hinhAnh = $this->uploadAnh();

        if ($hinhAnh === false) {
            $_SESSION["thongBaoDanhGia"] =
                "Ảnh không hợp lệ. Chỉ nhận JPG, PNG, WEBP và tối đa 3MB.";

            $this->chuyenVeSanPham($maSP);
        }

        try {
            $thanhCong = $danhGiaModel->themDanhGia(
                $maND,
                $maSP,
                $maDH,
                $soSao,
                $noiDung,
                $hinhAnh
            );

            if (!$thanhCong) {
                throw new Exception("Không thể thêm đánh giá.");
            }

            $_SESSION["thongBaoDanhGia"] =
                "Đánh giá đã được gửi và đang chờ kiểm duyệt.";

        } catch (Exception $e) {
            // Nếu lưu database thất bại thì xóa ảnh vừa upload
            $this->xoaFileAnh($hinhAnh);

            $_SESSION["thongBaoDanhGia"] =
                "Không thể gửi đánh giá. Vui lòng thử lại.";
        }

        $this->chuyenVeSanPham($maSP);
    }

    // SỬA ĐÁNH GIÁ
    public function sua()
    {
        $this->kiemTraDangNhap();

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=KhachHang/index");
            exit;
        }

        $maND = (int) $_SESSION["maND"];
        $maDG = (int) ($_POST["maDG"] ?? 0);
        $soSao = filter_var(
            $_POST["soSao"] ?? null,
            FILTER_VALIDATE_INT
        );
        $noiDung = trim($_POST["noiDung"] ?? "");

        $danhGiaModel = $this->model("DanhGiaModel");
        $danhGia = $danhGiaModel->getById($maDG);

        if (!$danhGia || (int) $danhGia["maND"] !== $maND) {
            $_SESSION["thongBaoDanhGia"] =
                "Bạn không có quyền sửa đánh giá này.";

            header("Location: /TiMiShop/index.php?url=KhachHang/index");
            exit;
        }

        $maSP = (int) $danhGia["maSP"];

        if (
            $soSao === false ||
            $soSao === null ||
            $soSao < 1 ||
            $soSao > 5 ||
            mb_strlen($noiDung) > 2000
        ) {
            $_SESSION["thongBaoDanhGia"] =
                "Dữ liệu sửa đánh giá không hợp lệ.";

            $this->chuyenVeSanPham($maSP);
        }

        // Upload ảnh mới nếu khách chọn
        $hinhAnh = $this->uploadAnh();

        if ($hinhAnh === false) {
            $_SESSION["thongBaoDanhGia"] =
                "Ảnh không hợp lệ. Chỉ nhận JPG, PNG, WEBP và tối đa 3MB.";

            $this->chuyenVeSanPham($maSP);
        }

        try {
            $thanhCong = $danhGiaModel->suaDanhGia(
                $maDG,
                $maND,
                $soSao,
                $noiDung,
                $hinhAnh
            );

            if (!$thanhCong) {
                throw new Exception("Không thể cập nhật đánh giá.");
            }

            // Nếu có ảnh mới thì xóa ảnh cũ
            if ($hinhAnh !== null) {
                $this->xoaFileAnh($danhGia["hinhAnh"] ?? null);
            }

            $_SESSION["thongBaoDanhGia"] =
                "Đã cập nhật đánh giá. Đánh giá đang chờ admin duyệt lại.";

        } catch (Exception $e) {
            // Cập nhật thất bại thì xóa ảnh mới vừa upload
            $this->xoaFileAnh($hinhAnh);

            $_SESSION["thongBaoDanhGia"] =
                "Không thể cập nhật đánh giá.";
        }

        $this->chuyenVeSanPham($maSP);
    }

    // XÓA ĐÁNH GIÁ
    public function xoa()
    {
        $this->kiemTraDangNhap();

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /TiMiShop/index.php?url=KhachHang/index");
            exit;
        }

        $maND = (int) $_SESSION["maND"];
        $maDG = (int) ($_POST["maDG"] ?? 0);

        $danhGiaModel = $this->model("DanhGiaModel");
        $danhGia = $danhGiaModel->getById($maDG);

        if (!$danhGia || (int) $danhGia["maND"] !== $maND) {
            $_SESSION["thongBaoDanhGia"] =
                "Bạn không có quyền xóa đánh giá này.";

            header("Location: /TiMiShop/index.php?url=KhachHang/index");
            exit;
        }

        $maSP = (int) $danhGia["maSP"];

        if ($danhGiaModel->xoaDanhGia($maDG, $maND)) {
            $this->xoaFileAnh($danhGia["hinhAnh"] ?? null);

            $_SESSION["thongBaoDanhGia"] = "Đã xóa đánh giá.";
        } else {
            $_SESSION["thongBaoDanhGia"] = "Không thể xóa đánh giá.";
        }

        $this->chuyenVeSanPham($maSP);
    }
}
