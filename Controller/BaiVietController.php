
<?php

require_once __DIR__ . "/../APP/Controller.php";

class BaiVietController extends Controller
{
    private $baiVietModel;

    public function __construct()
    {
        $this->baiVietModel = $this->model("BaiVietModel");
    }

    // Hiển thị danh sách bài viết
    public function index()
    {
        $this->checkRole("admin");

        $tuKhoa = $_GET["tuKhoa"] ?? "";

        if ($tuKhoa != "") {
            $danhSach = $this->baiVietModel->timKiemBaiViet($tuKhoa);
        } else {
            $danhSach = $this->baiVietModel->getAllBaiViet();
        }

        $this->view("baiviet/index", [
            "danhSach" => $danhSach,
            "tuKhoa" => $tuKhoa
        ]);
    }

    // Hiển thị form thêm bài viết
    public function them()
    {
        $this->checkRole("admin");

        $this->view("baiviet/them");
    }

    // Xử lý thêm bài viết
    public function luu()
    {
        $this->checkRole("admin");

        $hinhAnh = null;

        if (
            isset($_FILES["hinhAnh"]) &&
            $_FILES["hinhAnh"]["error"] == 0
        ) {
            $tenHinh = time() . "_" . basename($_FILES["hinhAnh"]["name"]);

            move_uploaded_file(
                $_FILES["hinhAnh"]["tmp_name"],
                __DIR__ . "/../uploads/" . $tenHinh
            );

            $hinhAnh = "uploads/" . $tenHinh;
        }

        $data = [
            "tieuDe" => $_POST["tieuDe"],
            "moTaNgan" => $_POST["moTaNgan"],
            "noiDung" => $_POST["noiDung"],
            "hinhAnh" => $hinhAnh,
            "loai" => $_POST["loai"],
            "trangThai" => $_POST["trangThai"]
        ];

        $this->baiVietModel->insert($data);

        header("Location: /TiMiShop/index.php?url=BaiViet/index");
        exit;
    }

    // Hiển thị form sửa bài viết
    public function sua($id)
    {
        $this->checkRole("admin");

        $baiViet = $this->baiVietModel->getById($id);

        if (!$baiViet) {
            $this->thongBao("Bài viết không tồn tại.");
            return;
        }

        $this->view("baiviet/sua", [
            "baiViet" => $baiViet
        ]);
    }

    // Xử lý cập nhật bài viết
    public function capNhat($id)
    {
        $this->checkRole("admin");

        $baiViet = $this->baiVietModel->getById($id);

        if (!$baiViet) {
            $this->thongBao("Bài viết không tồn tại.");
            return;
        }

        // Mặc định giữ ảnh cũ
        $hinhAnh = $baiViet["hinhAnh"];

        // Nếu chọn ảnh mới
        if (
            isset($_FILES["hinhAnh"]) &&
            $_FILES["hinhAnh"]["error"] == 0
        ) {
            $tenHinh = time() . "_" . basename($_FILES["hinhAnh"]["name"]);

            move_uploaded_file(
                $_FILES["hinhAnh"]["tmp_name"],
                __DIR__ . "/../uploads/" . $tenHinh
            );

            $hinhAnh = "uploads/" . $tenHinh;
        }

        $data = [
            "tieuDe" => $_POST["tieuDe"],
            "moTaNgan" => $_POST["moTaNgan"],
            "noiDung" => $_POST["noiDung"],
            "hinhAnh" => $hinhAnh,
            "loai" => $_POST["loai"],
            "trangThai" => $_POST["trangThai"]
        ];

        $this->baiVietModel->update($id, $data);

        header("Location: /TiMiShop/index.php?url=BaiViet/index");
        exit;
    }

    // Xóa bài viết
    public function xoa($id)
    {
        $this->checkRole("admin");

        $baiViet = $this->baiVietModel->getById($id);

        if (!$baiViet) {
            $this->thongBao("Bài viết không tồn tại.");
            return;
        }

        $this->baiVietModel->delete($id);

        header("Location: /TiMiShop/index.php?url=BaiViet/index");
        exit;
    }

    // Ẩn / hiện bài viết
    public function doiTrangThai($id)
    {
        $this->checkRole("admin");

        $baiViet = $this->baiVietModel->getById($id);

        if (!$baiViet) {
            $this->thongBao("Bài viết không tồn tại.");
            return;
        }

        $trangThai = ($baiViet["trangThai"] == "hien")
            ? "an"
            : "hien";

        $this->baiVietModel->capNhatTrangThai($id, $trangThai);

        header("Location: /TiMiShop/index.php?url=BaiViet/index");
        exit;
    }
}
