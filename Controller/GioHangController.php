<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../APP/Controller.php";
require_once __DIR__ . "/../APP/Mailer.php";

class GioHangController extends Controller
{
    private $gioHangModel;
    private $donHangModel;

    public function __construct()
    {
        $this->gioHangModel = $this->model("GioHangModel");
        $this->donHangModel = $this->model("DonHangModel");
    }

    // =========================
    // KIỂM TRA ĐĂNG NHẬP
    // =========================

    private function kiemTraDangNhap()
    {
        if (!isset($_SESSION["maND"])) {
            header(
                "Location: /TiMiShop/index.php?url=NguoiDung/login"
            );
            exit;
        }
    }

    // =========================
    // HIỂN THỊ GIỎ HÀNG
    // =========================

    public function index()
    {
        $this->kiemTraDangNhap();

        $maND = $_SESSION["maND"];

        // Lấy giỏ hàng của khách hàng
        $gioHang = $this->gioHangModel->getGioHang($maND);

        if (!$gioHang) {
            $maGH = $this->gioHangModel->taoGioHang($maND);
            $gioHang = ["maGH" => $maGH];
        }

        // Lấy danh sách sản phẩm trong giỏ hàng
        $danhSach = $this->gioHangModel->getChiTietGioHang(
            $gioHang["maGH"]
        );

        // Tính tổng tiền
        $tongTien = 0;

        foreach ($danhSach as $sanPham) {
            $donGia = $sanPham["gia"];

            if ($sanPham["giaGiam"] > 0) {
                $donGia = $sanPham["giaGiam"];
            }

            $tongTien += $donGia * $sanPham["soLuong"];
        }

        // Lấy mã sản phẩm đang có trong giỏ hàng
        $danhSachMaSP = [];

        foreach ($danhSach as $sanPham) {
            $danhSachMaSP[] = $sanPham["maSP"];
        }

        // Lấy sản phẩm liên quan
        $sanPhamModel = $this->model("SanPhamModel");

        $sanPhamLienQuan = $sanPhamModel->getSanPhamLienQuan(
            $danhSachMaSP
        );

        // Gửi dữ liệu sang View
        $this->view("giohang/index", [
            "danhSach" => $danhSach,
            "tongTien" => $tongTien,
            "sanPhamLienQuan" => $sanPhamLienQuan
        ]);
    }

    // =========================
    // THÊM SẢN PHẨM VÀO GIỎ
    // =========================

    public function them($maSP)
    {
        $this->kiemTraDangNhap();

        $maND = $_SESSION["maND"];

        $gioHang = $this->gioHangModel->getGioHang($maND);

        if (!$gioHang) {

            $maGH = $this->gioHangModel->taoGioHang($maND);

        } else {

            $maGH = $gioHang["maGH"];
        }
// ấy số lượng sản phẩm người dùng gửi lên từ form, nếu không có thì mặc định là 1
        $soLuong = isset($_POST["soLuong"])
            ? (int) $_POST["soLuong"]
            : 1;

        if ($soLuong <= 0) {
            $soLuong = 1;
        }

        $sanPham = $this->model("SanPhamModel")
                        ->getById($maSP);

        if (!$sanPham) {

            $this->thongBao(
                "Sản phẩm không tồn tại."
            );

            exit;
        }

        if ($sanPham["soLuong"] <= 0) {

            $this->thongBao(
                "Sản phẩm đã hết hàng."
            );

            exit;
        }

        $chiTiet = $this->gioHangModel->getChiTiet(
            $maGH,
            $maSP
        );

        if ($chiTiet) {

            $soLuongMoi =
                $chiTiet["soLuong"] + $soLuong;
                
// Nếu số lượng sản phẩm thêm vào mà lớn hơn kho thì thông báo

            if ($soLuongMoi > $sanPham["soLuong"]) {

                $this->thongBao(
                    "Số lượng sản phẩm trong giỏ vượt quá tồn kho."
                );

                exit;
            }


            $this->gioHangModel->capNhatSoLuong(
                $chiTiet["maCTGH"],
                $soLuongMoi
            );

        } else {

            if ($soLuong > $sanPham["soLuong"]) {

                $this->thongBao(
                    "Số lượng mua vượt quá tồn kho."
                );

                exit;
            }

            $this->gioHangModel->themSanPham(
                $maGH,
                $maSP,
                $soLuong
            );
        }

        header(
            "Location: /TiMiShop/index.php?url=GioHang/index"
        );

        exit;
    }

    // =========================
    // CẬP NHẬT SỐ LƯỢNG
    // =========================

    public function capNhat($maCTGH)
    {
        $this->kiemTraDangNhap();

        if (!isset($_POST["soLuong"])) {

            $this->thongBao(
                "Không nhận được số lượng."
            );

            return;
        }

        $soLuong = (int) $_POST["soLuong"];

        if ($soLuong <= 0) {

            $this->gioHangModel->xoaSanPham(
                $maCTGH
            );

            header(
                "Location: /TiMiShop/index.php?url=GioHang/index"
            );

            exit;
        }

        $chiTiet =
            $this->gioHangModel
                ->getChiTietTheoMaCT($maCTGH);

        if (!$chiTiet) {

            $this->thongBao(
                "Sản phẩm không tồn tại trong giỏ hàng."
            );

            return;
        }

        $sanPham =
            $this->model("SanPhamModel")
                 ->getById($chiTiet["maSP"]);

        if (!$sanPham) {

            $this->thongBao(
                "Sản phẩm không tồn tại."
            );

            return;
        }

        if ($soLuong > $sanPham["soLuong"]) {

            $this->thongBao(
                "Số lượng vượt quá tồn kho. Chỉ còn " .
                $sanPham["soLuong"] .
                " sản phẩm."
            );

            return;
        }

        $this->gioHangModel->capNhatSoLuong(
            $maCTGH,
            $soLuong
        );

        header(
            "Location: /TiMiShop/index.php?url=GioHang/index"
        );

        exit;
    }

    // =========================
    // XÓA SẢN PHẨM KHỎI GIỎ
    // =========================

    public function xoa($maCTGH)
    {
        $this->kiemTraDangNhap();

        $this->gioHangModel->xoaSanPham(
            $maCTGH
        );

        header(
            "Location: /TiMiShop/index.php?url=GioHang/index"
        );

        exit;
    }
// Kiểm tra mã giảm giá và tính số tiền được giảm
private function tinhTienGiamTheoMa($maCode, $tongTien)
{
    $maCode = trim($maCode);

    if ($maCode === "") {
        return [
            "hopLe" => true,
            "tienGiam" => 0,
            "maGiam" => null,
            "thongBao" => ""
        ];
    }

    $pdo = $this->donHangModel->getPDO();

    $sql = "SELECT * FROM ma_giam
            WHERE maCode = :maCode
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["maCode" => $maCode]);

    $maGiam = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$maGiam) {
        return [
            "hopLe" => false,
            "tienGiam" => 0,
            "maGiam" => null,
            "thongBao" => "Mã giảm giá không tồn tại."
        ];
    }

    $thoiGianHienTai = date("Y-m-d H:i:s");

    if ($maGiam["trangThai"] !== "hoat_dong") {
        $thongBao = "Mã giảm giá hiện không hoạt động.";
    } elseif ($thoiGianHienTai < $maGiam["ngayBatDau"]) {
        $thongBao = "Mã giảm giá chưa đến thời gian sử dụng.";
    } elseif ($thoiGianHienTai > $maGiam["ngayKetThuc"]) {
        $thongBao = "Mã giảm giá đã hết hạn.";
    } elseif (
        $maGiam["soLuong"] !== null &&
        (int) $maGiam["daDung"] >= (int) $maGiam["soLuong"]
    ) {
        $thongBao = "Mã giảm giá đã hết lượt sử dụng.";
    } elseif (
        $tongTien < (float) $maGiam["donToiThieu"]
    ) {
        $thongBao = "Đơn hàng chưa đạt giá trị tối thiểu để sử dụng mã.";
    } else {
        $thongBao = "";
    }

    if ($thongBao !== "") {
        return [
            "hopLe" => false,
            "tienGiam" => 0,
            "maGiam" => null,
            "thongBao" => $thongBao
        ];
    }

    // Tính số tiền giảm
    if ($maGiam["loaiGiam"] === "phan_tram") {
        $tienGiam = $tongTien
            * (float) $maGiam["giaTriGiam"] / 100;

        // Áp dụng mức giảm tối đa nếu có
        if ($maGiam["giamToiDa"] !== null) {
            $tienGiam = min(
                $tienGiam,
                (float) $maGiam["giamToiDa"]
            );
        }
    } else {
        // Giảm theo số tiền cố định
        $tienGiam = (float) $maGiam["giaTriGiam"];
    }

    // Không để tiền giảm vượt quá tiền hàng
    $tienGiam = min($tienGiam, $tongTien);
    $tienGiam = max(0, round($tienGiam));

    return [
        "hopLe" => true,
        "tienGiam" => $tienGiam,
        "maGiam" => $maGiam,
        "thongBao" => "Áp dụng mã giảm giá thành công."
    ];
}

    // =========================
    // TRANG XÁC NHẬN ĐẶT HÀNG
    // =========================

    public function xacNhan()
    {
        $this->kiemTraDangNhap();

        $maND = $_SESSION["maND"];

        $nguoiDungModel =
            $this->model("NguoiDungModel");

        $nguoiDung =
            $nguoiDungModel->getById($maND);

        if (
            !isset($_POST["chon"]) ||
            !is_array($_POST["chon"]) ||
            count($_POST["chon"]) == 0
        ) {

            $this->thongBao(
                "Vui lòng chọn ít nhất một sản phẩm."
            );

            exit;
        }

        $danhSach = [];

        $tongTien = 0;

        foreach ($_POST["chon"] as $maCTGH) {

            $maCTGH = (int) $maCTGH;

            $sanPham =
                $this->gioHangModel
                     ->getChiTietTheoMaCT($maCTGH);

            if (!$sanPham) {
                continue;
            }

            $donGia = $sanPham["gia"];

            if ($sanPham["giaGiam"] > 0) {
                $donGia = $sanPham["giaGiam"];
            }

            $thanhTien =
                $donGia * $sanPham["soLuong"];

            $sanPham["donGia"] = $donGia;

            $sanPham["thanhTien"] =
                $thanhTien;

            $danhSach[] = $sanPham;

            $tongTien += $thanhTien;
        }

        if (count($danhSach) == 0) {

            $this->thongBao(
                "Không tìm thấy sản phẩm được chọn."
            );

            exit;
        }

        $maCode = trim($_POST["maCode"] ?? "");

        $ketQuaMa = $this->tinhTienGiamTheoMa(
            $maCode,
            $tongTien
        );

        $tienGiam = $ketQuaMa["tienGiam"];
        $phiShip = 30000;
        $tongThanhToan = $tongTien - $tienGiam + $phiShip;
        $danhSachMaGiam = $this->layMaGiamHopLe($tongTien);

        $thongBaoMaGiam = $ketQuaMa["thongBao"];

        $this->view("thanhtoan/xacnhan", [
            "danhSach" => $danhSach,
            "tongTien" => $tongTien,
            "tienGiam" => $tienGiam,
            "phiShip" => $phiShip,
            "tongThanhToan" => $tongThanhToan,
            "nguoiDung" => $nguoiDung,
            "danhSachMaGiam" => $danhSachMaGiam,
            "maCode" => $maCode,
            "thongBaoMaGiam" => $thongBaoMaGiam
        ]);
    }

    // =========================
    // ĐẶT HÀNG COD / VNPAY
    // =========================

    public function datHang()
    {
        $this->kiemTraDangNhap();

        // 1. Kiểm tra danh sách sản phẩm được chọn
        if (
            !isset($_POST["chon"]) ||
            !is_array($_POST["chon"]) ||
            empty($_POST["chon"])
        ) {
            $this->thongBao("Vui lòng chọn ít nhất một sản phẩm.");
            exit;
        }

        $maND = (int) $_SESSION["maND"];

        $tenNguoiNhan = trim($_POST["tenNguoiNhan"] ?? "");
        $sdt = trim($_POST["sdt"] ?? "");
        $diaChi = trim($_POST["diaChi"] ?? "");
        $ghiChu = trim($_POST["ghiChu"] ?? "");
        $phuongThucTT = $_POST["phuongThucTT"] ?? "truc_tiep";

        // 2. Kiểm tra thông tin nhận hàng
        if ($tenNguoiNhan === "" || $sdt === "" || $diaChi === "") {
            $this->thongBao("Vui lòng nhập đầy đủ thông tin nhận hàng.");
            exit;
        }

        // 3. Chỉ chấp nhận hai phương thức thanh toán
        if (!in_array($phuongThucTT, ["truc_tiep", "vnpay"], true)) {
            $this->thongBao("Phương thức thanh toán không hợp lệ.");
            exit;
        }

        // 4. Lấy lại sản phẩm từ giỏ hàng và tính tiền phía máy chủ
        $danhSach = [];
        $tongTien = 0;
        $maCTDaChon = [];

        foreach ($_POST["chon"] as $maCTGH) {
            $maCTGH = (int) $maCTGH;

            if ($maCTGH <= 0 || isset($maCTDaChon[$maCTGH])) {
                continue;
            }

            $maCTDaChon[$maCTGH] = true;

            $sanPham = $this->gioHangModel->getChiTietTheoMaCT($maCTGH);

            if (!$sanPham) {
                continue;
            }

            $soLuong = (int) $sanPham["soLuong"];
            $tonKho = (int) $sanPham["tonKho"];

            if ($soLuong <= 0) {
                $this->thongBao("Số lượng sản phẩm không hợp lệ.");
                exit;
            }

            if ($soLuong > $tonKho) {
                $this->thongBao(
                    "Sản phẩm " . $sanPham["tenSP"] .
                    " không đủ số lượng. Hiện chỉ còn " . $tonKho . " sản phẩm."
                );
                exit;
            }

            $donGia = (float) $sanPham["gia"];

            if ((float) $sanPham["giaGiam"] > 0) {
                $donGia = (float) $sanPham["giaGiam"];
            }

            $sanPham["maCTGH"] = $maCTGH;
            $sanPham["donGia"] = $donGia;
            $sanPham["thanhTien"] = $donGia * $soLuong;

            $danhSach[] = $sanPham;
            $tongTien += $sanPham["thanhTien"];
        }

        if (empty($danhSach)) {
            $this->thongBao("Không tìm thấy sản phẩm hợp lệ trong giỏ hàng.");
            exit;
        }

       // 5. Kiểm tra mã giảm giá và tính tổng tiền
        $maCode = trim($_POST["maCode"] ?? "");

        $ketQuaMa = $this->tinhTienGiamTheoMa(
            $maCode,
            $tongTien
        );

        if (!$ketQuaMa["hopLe"]) {
            $this->thongBao($ketQuaMa["thongBao"]);
            exit;
        }

        $maGiam = $ketQuaMa["maGiam"];
        $tienGiam = $ketQuaMa["tienGiam"];

        $phiShip = 30000;
        $tongThanhToan = $tongTien - $tienGiam + $phiShip;

        // Phương thức trong bảng thanh_toan
        $phuongThucThanhToan = ($phuongThucTT === "vnpay")
            ? "truc_tuyen"
            : "truc_tiep";

        $pdo = $this->donHangModel->getPDO();

        try {
            // 6. Bắt đầu transaction
            $pdo->beginTransaction();

            // 7. Tạo đơn hàng
            $maDH = $this->donHangModel->taoDonHang([
                "maND" => $maND,
                "tenNguoiNhan" => $tenNguoiNhan,
                "sdt" => $sdt,
                "diaChi" => $diaChi,
                "tienHang" => $tongTien,
                "tienGiam" => $tienGiam,
                "phiShip" => $phiShip,
                "tongTien" => $tongThanhToan,
                "phuongThucTT" => $phuongThucThanhToan,
                "trangThaiTT" => "chua_thanh_toan",
                "trangThai" => "cho_xac_nhan",
                "ghiChu" => $ghiChu
            ]);

            if (!$maDH) {
                throw new Exception("Không thể tạo đơn hàng.");
            }

            // 8. Thêm chi tiết đơn hàng, trừ kho và xóa khỏi giỏ
            foreach ($danhSach as $sanPham) {
                $themChiTiet = $this->donHangModel->themChiTiet([
                    "maDH" => $maDH,
                    "maSP" => $sanPham["maSP"],
                    "tenSP" => $sanPham["tenSP"],
                    "gia" => $sanPham["donGia"],
                    "soLuong" => $sanPham["soLuong"],
                    "thanhTien" => $sanPham["thanhTien"]
                ]);

                if (!$themChiTiet) {
                    throw new Exception("Không thể thêm chi tiết đơn hàng.");
                }

                $truKho = $this->donHangModel->truTonKho(
                    $sanPham["maSP"],
                    $sanPham["soLuong"]
                );

                if (!$truKho) {
                    throw new Exception(
                        "Không thể trừ tồn kho. Vui lòng thử lại."
                    );
                }

                $xoaGioHang = $this->donHangModel->xoaKhoiGioHang(
                    $sanPham["maCTGH"]
                );

                if (!$xoaGioHang) {
                    throw new Exception("Không thể xóa sản phẩm khỏi giỏ hàng.");
                }
            }

            // 9. Tạo bản ghi thanh toán
            // Cần bổ sung phương thức này trong DonHangModel.
            $taoThanhToan = $this->donHangModel->taoBanGhiThanhToan(
                $maDH,
                $tongThanhToan,
                $phuongThucThanhToan
            );

            if (!$taoThanhToan) {
                throw new Exception("Không thể tạo bản ghi thanh toán.");
            }
            // Cập nhật lượt sử dụng mã giảm giá
            if ($maGiam !== null) {
                $sql = "UPDATE ma_giam
                        SET daDung = COALESCE(daDung, 0) + 1
                        WHERE maMG = :maMG
                        AND trangThai = 'hoat_dong'
                        AND ngayBatDau <= NOW()
                        AND ngayKetThuc >= NOW()
                        AND (
                            soLuong IS NULL
                            OR COALESCE(daDung, 0) < soLuong
                        )";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    "maMG" => $maGiam["maMG"]
                ]);

                if ($stmt->rowCount() !== 1) {
                    throw new Exception(
                        "Mã giảm giá đã hết lượt hoặc không còn hợp lệ."
                    );
                }
            }
            // 10. Hoàn tất transaction
            $pdo->commit();

            
            // 11. Điều hướng theo phương thức thanh toán
            if ($phuongThucTT === "vnpay") {
                header(
                    "Location: /TiMiShop/index.php?url=Vnpay/thanhToan&maDH=" .
                    (int) $maDH
                );
                exit;
            }

            // COD: gửi email xác nhận sau khi tạo đơn thành công
            $guiMail = $this->guiEmailXacNhanDonHang($maDH);

            if (!$guiMail) {
                $_SESSION["thongBaoEmail"] =
                    "Đơn hàng đã được tạo nhưng hệ thống chưa gửi được email xác nhận.";
            } else {
                $_SESSION["thongBaoEmail"] =
                    "Đơn hàng đã được tạo. Vui lòng kiểm tra email để xác nhận đơn hàng.";
            }

            // Chuyển đến trang đặt hàng thành công
            header(
                "Location: /TiMiShop/index.php?url=GioHang/thanhCong&maDH=" .
                (int) $maDH
            );
            exit;


        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            // Ghi lỗi chi tiết vào log máy chủ, tránh hiện thông tin nội bộ
            error_log("Lỗi đặt hàng TiMiShop: " . $e->getMessage());

            $this->thongBao(
                "Đặt hàng thất bại. Vui lòng kiểm tra lại thông tin và thử lại."
            );
            exit;
        }
    }

    // =========================
    // ĐẶT HÀNG THÀNH CÔNG
    // =========================

    public function thanhCong()
    {
        $this->kiemTraDangNhap();

        $maDH =
            $_GET["maDH"] ?? null;

        $this->view(
            "giohang/thanhcong",
            [
                "maDH" => $maDH
            ]
        );
    }
    // Lấy các mã giảm giá đủ điều kiện cho đơn hàng
    private function layMaGiamHopLe($tongTien)
    {
        $pdo = $this->donHangModel->getPDO();

        $sql = "SELECT *
                FROM ma_giam
                WHERE trangThai = 'hoat_dong'
                AND ngayBatDau <= NOW()
                AND ngayKetThuc >= NOW()
                AND (
                    soLuong IS NULL
                    OR COALESCE(daDung, 0) < soLuong
                )
                AND COALESCE(donToiThieu, 0) <= :tongTien
                ORDER BY giaTriGiam DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            "tongTien" => $tongTien
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // Gửi email yêu cầu khách xác nhận đơn hàng
    private function guiEmailXacNhanDonHang($maDH)
    {
        try {
            // Lấy thông tin khách hàng
            $thongTin = $this->donHangModel
                ->getThongTinEmailTheoDonHang($maDH);

            if (!$thongTin || empty($thongTin["email"])) {
                error_log("Không tìm thấy email đơn hàng: " . $maDH);
                return false;
            }

            // Tạo token và lưu mã băm vào database
            $token = $this->donHangModel->taoTokenXacNhan($maDH);

            if (!$token) {
                error_log("Không thể tạo token đơn hàng: " . $maDH);
                return false;
            }

            // Tạo đường dẫn xác nhận
            $link = "http://localhost/TiMiShop/index.php"
                . "?url=DonHang/xacNhanDonHangQuaEmail"
                . "&token=" . urlencode($token);

            // Gửi email
            return Mailer::guiEmailXacNhanDonHang(
                $thongTin["email"],
                $thongTin["hoTen"],
                $maDH,
                $link
            );

        } catch (Throwable $e) {
            error_log(
                "Lỗi gửi email xác nhận đơn hàng #" . $maDH .
                ": " . $e->getMessage()
            );

            return false;
        }
    }

}
?>
