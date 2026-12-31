<?php

require_once __DIR__ . "/../APP/Controller.php";
require_once __DIR__ . "/../Models/QuanLyKhuyenMaiModel.php";

class QuanLyKhuyenMaiController extends Controller
{
    private $khuyenMaiModel;

    public function __construct()
    {
        $this->khuyenMaiModel = new QuanLyKhuyenMaiModel();
    }

    // Hiển thị danh sách khuyến mãi
    public function index()
    {
        $khuyenMai = $this->khuyenMaiModel->getAllKhuyenMai();

        require_once __DIR__ . "/../View/khuyenmai/index.php";
    }

    // Hiển thị form thêm và xử lý thêm
    public function them()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $data = $this->layDuLieuForm();

            $loi = $this->kiemTraDuLieu($data);

            if ($loi !== "") {
                $_SESSION["loiKhuyenMai"] = $loi;
                $_SESSION["duLieuKhuyenMai"] = $data;

                header("Location: index.php?url=QuanLyKhuyenMai/them");
                exit;
            }

            if ($this->khuyenMaiModel->kiemTraMaCode($data["maCode"])) {
                $_SESSION["loiKhuyenMai"] = "Mã khuyến mãi đã tồn tại.";
                $_SESSION["duLieuKhuyenMai"] = $data;

                header("Location: index.php?url=QuanLyKhuyenMai/them");
                exit;
            }

            if ($this->khuyenMaiModel->themKhuyenMai($data)) {
                $_SESSION["thongBaoKhuyenMai"] = "Thêm mã khuyến mãi thành công.";
                header("Location: index.php?url=QuanLyKhuyenMai/index");
                exit;
            }

            $_SESSION["loiKhuyenMai"] = "Không thể thêm mã khuyến mãi.";
            header("Location: index.php?url=QuanLyKhuyenMai/them");
            exit;
        }

        require_once __DIR__ . "/../View/khuyenmai/them.php";
    }

    // Hiển thị form sửa và xử lý cập nhật
    public function sua($maMG = null)
    {
        $maMG = (int) ($maMG ?? $_GET["id"] ?? 0);
        $khuyenMai = $this->khuyenMaiModel->getKhuyenMaiById($maMG);

        if (!$khuyenMai) {
            $_SESSION["loiKhuyenMai"] = "Không tìm thấy mã khuyến mãi.";
            header("Location: index.php?url=QuanLyKhuyenMai/index");
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $data = $this->layDuLieuForm();

            $loi = $this->kiemTraDuLieu($data);

            if ($loi !== "") {
                $_SESSION["loiKhuyenMai"] = $loi;
                $_SESSION["duLieuKhuyenMai"] = $data;

                header("Location: index.php?url=QuanLyKhuyenMai/sua/" . $maMG);
                exit;
            }

            if ($this->khuyenMaiModel->kiemTraMaCode($data["maCode"], $maMG)) {
                $_SESSION["loiKhuyenMai"] = "Mã khuyến mãi đã tồn tại.";
                $_SESSION["duLieuKhuyenMai"] = $data;

                header("Location: index.php?url=QuanLyKhuyenMai/sua/" . $maMG);
                exit;
            }

            if ($this->khuyenMaiModel->capNhatKhuyenMai($maMG, $data)) {
                $_SESSION["thongBaoKhuyenMai"] = "Cập nhật mã khuyến mãi thành công.";
                header("Location: index.php?url=QuanLyKhuyenMai/index");
                exit;
            }

            $_SESSION["loiKhuyenMai"] = "Không thể cập nhật mã khuyến mãi.";
            header("Location: index.php?url=QuanLyKhuyenMai/sua/" . $maMG);
            exit;
        }

        require_once __DIR__ . "/../View/khuyenmai/sua.php";
    }

    // Ngừng áp dụng mã khuyến mãi
    public function ngung($maMG = null)
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?url=QuanLyKhuyenMai/index");
            exit;
        }

        $maMG = (int) ($maMG ?? $_POST["maMG"] ?? 0);

        if ($maMG <= 0 || !$this->khuyenMaiModel->getKhuyenMaiById($maMG)) {
            $_SESSION["loiKhuyenMai"] = "Mã khuyến mãi không hợp lệ.";
        } elseif ($this->khuyenMaiModel->ngungKhuyenMai($maMG)) {
            $_SESSION["thongBaoKhuyenMai"] = "Đã ngừng mã khuyến mãi.";
        } else {
            $_SESSION["loiKhuyenMai"] = "Không thể ngừng mã khuyến mãi.";
        }

        header("Location: index.php?url=QuanLyKhuyenMai/index");
        exit;
    }

    // Lấy dữ liệu gửi từ form
    private function layDuLieuForm()
    {
        return [
            "maCode"      => trim($_POST["maCode"] ?? ""),
            "tenMa"       => trim($_POST["tenMa"] ?? ""),
            "loaiGiam"    => $_POST["loaiGiam"] ?? "",
            "giaTriGiam"  => $_POST["giaTriGiam"] ?? "",
            "donToiThieu" => $_POST["donToiThieu"] ?? "0",
            "giamToiDa"   => $_POST["giamToiDa"] ?? "",
            "soLuong"     => $_POST["soLuong"] ?? "",
            "ngayBatDau"  => $_POST["ngayBatDau"] ?? "",
            "ngayKetThuc" => $_POST["ngayKetThuc"] ?? "",
            "trangThai"   => $_POST["trangThai"] ?? "hoat_dong"
        ];
    }

    // Kiểm tra dữ liệu trước khi lưu
    private function kiemTraDuLieu($data)
    {
        if ($data["maCode"] === "") {
            return "Vui lòng nhập mã khuyến mãi.";
        }

        if (!in_array($data["loaiGiam"], ["phan_tram", "so_tien"], true)) {
            return "Loại giảm giá không hợp lệ.";
        }

        if (!is_numeric($data["giaTriGiam"]) || (float) $data["giaTriGiam"] <= 0) {
            return "Giá trị giảm phải lớn hơn 0.";
        }

        if (
            $data["loaiGiam"] === "phan_tram"
            && (float) $data["giaTriGiam"] > 100
        ) {
            return "Mức giảm theo phần trăm không được vượt quá 100%.";
        }

        if (!is_numeric($data["donToiThieu"]) || (float) $data["donToiThieu"] < 0) {
            return "Đơn tối thiểu không hợp lệ.";
        }

        if ($data["giamToiDa"] !== "" &&
            (!is_numeric($data["giamToiDa"]) || (float) $data["giamToiDa"] <= 0)) {
            return "Mức giảm tối đa phải lớn hơn 0.";
        }

        if ($data["soLuong"] !== "" &&
            (!ctype_digit((string) $data["soLuong"]) || (int) $data["soLuong"] <= 0)) {
            return "Số lượng mã phải là số nguyên dương hoặc để trống nếu không giới hạn.";
        }

        if (!in_array($data["trangThai"], ["hoat_dong", "ngung"], true)) {
            return "Trạng thái không hợp lệ.";
        }

        $batDau = strtotime($data["ngayBatDau"]);
        $ketThuc = strtotime($data["ngayKetThuc"]);

        if ($batDau === false || $ketThuc === false) {
            return "Vui lòng nhập thời gian khuyến mãi hợp lệ.";
        }

        if ($ketThuc <= $batDau) {
            return "Ngày kết thúc phải sau ngày bắt đầu.";
        }

        if (
            $data["loaiGiam"] === "phan_tram"
            && $data["giamToiDa"] === ""
        ) {
            // Không bắt buộc mức giảm tối đa.
            // Để trống nghĩa là không giới hạn mức giảm tối đa.
        }

        return "";
    }
}
