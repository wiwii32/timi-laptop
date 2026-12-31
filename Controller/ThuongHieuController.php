
<?php

require_once __DIR__ . "/../APP/Controller.php";

class ThuongHieuController extends Controller
{
    private $thuongHieuModel;

    public function __construct()
    {
        $this->thuongHieuModel = $this->model("ThuongHieuModel");
    }

    // Hiển thị danh sách thương hiệu
    public function index()
    {
        $this->checkRole("admin");

        $danhSach = $this->thuongHieuModel->getAll();

        $this->view("thuonghieu/index", [
            "danhSach" => $danhSach
        ]);
    }

    // Hiển thị form thêm
    public function them()
    {
        $this->checkRole("admin");

        $this->view("thuonghieu/them");
    }

    // Xử lý thêm
    public function luu()
    {
        $this->checkRole("admin");

        $data = [
            "tenTH" => trim($_POST["tenTH"]),
            "moTa" => trim($_POST["moTa"] ?? ""),
            "trangThai" => $_POST["trangThai"] ?? "dang_hoat_dong"
        ];

        $this->thuongHieuModel->insert($data);

        header("Location: /TiMiShop/index.php?url=ThuongHieu/index");
        exit;
    }

    // Hiển thị form sửa
    public function sua($id)
    {
        $this->checkRole("admin");

        $thuongHieu = $this->thuongHieuModel->getById($id);

        if (!$thuongHieu) {
            $this->thongBao("Không tìm thấy thương hiệu.");
            return;
        }

        $this->view("thuonghieu/sua", [
            "thuongHieu" => $thuongHieu
        ]);
    }

    // Xử lý cập nhật
    public function capNhat($id)
    {
        $this->checkRole("admin");

        $data = [
            "tenTH" => trim($_POST["tenTH"]),
            "moTa" => trim($_POST["moTa"] ?? ""),
            "trangThai" => $_POST["trangThai"]
        ];

        $this->thuongHieuModel->update($id, $data);

        header("Location: /TiMiShop/index.php?url=ThuongHieu/index");
        exit;
    }

    // Xóa thương hiệu
    public function xoa($id)
    {
        $this->checkRole("admin");

        // Kiểm tra thương hiệu có sản phẩm hay không
        if ($this->thuongHieuModel->coSanPham($id)) {
            $this->thongBao(
                "Không thể xóa thương hiệu vì vẫn còn sản phẩm thuộc thương hiệu này."
            );

            return;
        }

        $this->thuongHieuModel->delete($id);

        header("Location: /TiMiShop/index.php?url=ThuongHieu/index");
        exit;
    }
}
