<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$e = function ($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
};
?>

<?php require_once __DIR__ . "/../layouts/header.php"; ?>

<style>
    .ho-tro-container {
        display: grid;
        grid-template-columns: 350px minmax(0, 1fr);
        gap: 20px;
        height: 650px;
    }

    .danh-sach-chat,
    .khung-noi-dung-chat {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .chat-header {
        padding: 18px;
        border-bottom: 1px solid #eee;
    }

    .chat-header h5 {
        font-weight: 700;
        margin: 0;
    }

    .tim-kiem-chat {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
    }

    .chat-list {
        overflow-y: auto;
        flex: 1;
    }

    .chat-item {
        padding: 15px;
        border-bottom: 1px solid #f1f1f1;
        cursor: pointer;
        transition: .2s;
    }

    .chat-item:hover {
        background: #f5f8ff;
    }

    .chat-item.active {
        background: #eaf2ff;
        border-left: 4px solid #0d6efd;
    }

    .chat-item .ten-khach {
        font-weight: 600;
    }

    .chat-item .tin-nhan-cuoi {
        color: #777;
        font-size: 13px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        max-width: 260px;
    }

    .khung-tin-nhan {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding: 20px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .tin-nhan {
        max-width: 75%;
        display: flex;
        flex-direction: column;
    }

    .tin-nhan.khach {
        align-self: flex-start;
    }

    .tin-nhan.nhan-vien {
        align-self: flex-end;
        align-items: flex-end;
    }

    .noi-dung-tin {
        padding: 11px 15px;
        border-radius: 12px;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .tin-nhan.khach .noi-dung-tin {
        background: #fff;
        border: 1px solid #e5e7eb;
    }

    .tin-nhan.nhan-vien .noi-dung-tin {
        background: #0d6efd;
        color: white;
    }

    .thoi-gian-tin {
        font-size: 11px;
        color: #888;
        margin-top: 4px;
    }

    .khung-gui-tin {
        padding: 15px;
        border-top: 1px solid #eee;
        background: white;
    }

    .khung-trong {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #999;
        padding: 20px;
    }

    @media(max-width: 768px) {
        .ho-tro-container {
            grid-template-columns: 1fr;
            height: auto;
        }

        .danh-sach-chat {
            height: 300px;
        }

        .khung-noi-dung-chat {
            height: 550px;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <div class="page-title">Hỗ trợ trực tuyến</div>
        <div class="page-description">
            Quản lý và phản hồi tin nhắn của khách hàng
        </div>
    </div>
</div>

<div id="thongBao" class="alert d-none"></div>

<div class="ho-tro-container">

    <!-- DANH SÁCH CUỘC TRÒ CHUYỆN -->
    <div class="danh-sach-chat">

        <div class="chat-header d-flex justify-content-between align-items-center">
            <h5>
                <i class="bi bi-chat-dots me-2"></i>
                Cuộc trò chuyện
            </h5>

            <button class="btn btn-sm btn-outline-primary"
                    onclick="taiDanhSachChat()">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
        </div>

        <div class="tim-kiem-chat">
            <input type="text"
                   id="timKiemChat"
                   class="form-control"
                   placeholder="Tìm khách hàng...">
        </div>

        <div class="chat-list" id="danhSachChat">
            <div class="text-center text-muted py-4">
                Đang tải cuộc trò chuyện...
            </div>
        </div>

    </div>

    <!-- KHUNG CHAT -->
    <div class="khung-noi-dung-chat">

        <div class="chat-header d-flex justify-content-between align-items-center">
            <div>
                <h5 id="tenKhachHang">Chọn cuộc trò chuyện</h5>
                <small class="text-secondary" id="trangThaiChat">
                    Chưa chọn cuộc trò chuyện
                </small>
            </div>

            <button id="nutTrangThai"
                    class="btn btn-sm btn-outline-danger d-none"
                    onclick="doiTrangThaiChat()">
                <i class="bi bi-lock me-1"></i>
                Đóng chat
            </button>
        </div>

        <div class="khung-tin-nhan" id="khungTinNhan">
            <div class="khung-trong">
                <div>
                    <i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>
                    Chọn một cuộc trò chuyện để xem tin nhắn
                </div>
            </div>
        </div>

        <div class="khung-gui-tin">
            <form id="formGuiTin" class="d-flex gap-2">
                <input type="text"
                       id="noiDungTin"
                       class="form-control"
                       placeholder="Nhập nội dung tin nhắn..."
                       maxlength="2000"
                       autocomplete="off"
                       disabled>

                <button type="submit"
                        id="nutGuiTin"
                        class="btn btn-primary"
                        disabled>
                    <i class="bi bi-send"></i>
                    Gửi
                </button>
            </form>
        </div>

    </div>

</div>

<script>
const urlDanhSach = "/TiMiShop/index.php?url=QuanLyHoTro/danhSach";
const urlChiTiet = "/TiMiShop/index.php?url=QuanLyHoTro/chiTiet";
const urlLayTin = "/TiMiShop/index.php?url=QuanLyHoTro/layTinNhan";
const urlGuiTin = "/TiMiShop/index.php?url=QuanLyHoTro/guiTinNhan";
const urlTrangThai = "/TiMiShop/index.php?url=QuanLyHoTro/capNhatTrangThai";

let maChatDangChon = 0;
let trangThaiHienTai = "";
let danhSachChat = [];
let boDemTinNhan = null;

const danhSachElement = document.getElementById("danhSachChat");
const khungTinNhan = document.getElementById("khungTinNhan");
const tenKhachHang = document.getElementById("tenKhachHang");
const trangThaiChat = document.getElementById("trangThaiChat");
const noiDungTin = document.getElementById("noiDungTin");
const nutGuiTin = document.getElementById("nutGuiTin");
const nutTrangThai = document.getElementById("nutTrangThai");
const thongBao = document.getElementById("thongBao");

function hienThongBao(noiDung, loai = "danger") {
    thongBao.className = "alert alert-" + loai;
    thongBao.textContent = noiDung;

    setTimeout(() => {
        thongBao.classList.add("d-none");
    }, 3500);
}

async function goiAPI(url, options = {}) {
    const response = await fetch(url, {
        credentials: "same-origin",
        ...options
    });

    const data = await response.json();

    if (!response.ok || !data.thanhCong) {
        throw new Error(data.thongBao || "Có lỗi xảy ra!");
    }

    return data;
}

// Tải danh sách cuộc trò chuyện
async function taiDanhSachChat() {
    try {
        const data = await goiAPI(urlDanhSach);

        danhSachChat = data.danhSachChat || [];

        hienThiDanhSachChat();

    } catch (error) {
        hienThongBao(error.message);
    }
}

// Hiển thị danh sách
function hienThiDanhSachChat() {
    const tuKhoa = document.getElementById("timKiemChat")
        .value.toLowerCase().trim();

    const danhSachLoc = danhSachChat.filter(chat =>
        (chat.hoTen || "").toLowerCase().includes(tuKhoa)
    );

    if (danhSachLoc.length === 0) {
        danhSachElement.innerHTML = `
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                Chưa có cuộc trò chuyện nào
            </div>
        `;
        return;
    }

    danhSachElement.innerHTML = "";

    danhSachLoc.forEach(chat => {
        const item = document.createElement("div");

        item.className = "chat-item" +
            (Number(chat.maChat) === Number(maChatDangChon) ? " active" : "");

        const ten = document.createElement("div");
        ten.className = "ten-khach";
        ten.textContent = chat.hoTen || "Khách hàng";

        const trangThai = document.createElement("span");
        trangThai.className = chat.trangThai === "dang_mo"
            ? "badge text-bg-success"
            : "badge text-bg-secondary";
        trangThai.textContent = chat.trangThai === "dang_mo"
            ? "Đang mở"
            : "Đã đóng";

        const dongDau = document.createElement("div");
        dongDau.className = "d-flex justify-content-between gap-2 mb-1";
        dongDau.append(ten, trangThai);

        const tinNhan = document.createElement("div");
        tinNhan.className = "tin-nhan-cuoi";
        tinNhan.textContent = chat.tinNhanCuoi || "Chưa có tin nhắn";

        const thoiGian = document.createElement("small");
        thoiGian.className = "text-secondary";
        thoiGian.textContent = chat.ngayTinNhanCuoi || chat.ngayTao || "";

        item.append(dongDau, tinNhan, thoiGian);

        item.addEventListener("click", () => {
            moCuocTroChuyen(chat.maChat);
        });

        danhSachElement.appendChild(item);
    });
}

// Mở cuộc trò chuyện
async function moCuocTroChuyen(maChat) {
    try {
        maChatDangChon = Number(maChat);

        const data = await goiAPI(
            urlChiTiet + "&maChat=" + encodeURIComponent(maChat)
        );

        const chat = data.chat;

        tenKhachHang.textContent = chat.hoTen || "Khách hàng";

        trangThaiHienTai = chat.trangThai;

        capNhatGiaoDienTrangThai();

        hienThiTinNhan(data.danhSachTinNhan || []);

        noiDungTin.disabled = trangThaiHienTai !== "dang_mo";
        nutGuiTin.disabled = trangThaiHienTai !== "dang_mo";

        hienThiDanhSachChat();

        if (boDemTinNhan) {
            clearInterval(boDemTinNhan);
        }

        boDemTinNhan = setInterval(taiTinNhanMoi, 3000);

    } catch (error) {
        hienThongBao(error.message);
    }
}

// Hiển thị trạng thái
function capNhatGiaoDienTrangThai() {
    if (trangThaiHienTai === "dang_mo") {
        trangThaiChat.textContent = "Cuộc trò chuyện đang mở";

        nutTrangThai.innerHTML =
            '<i class="bi bi-lock me-1"></i> Đóng chat';

        nutTrangThai.className = "btn btn-sm btn-outline-danger";

        noiDungTin.disabled = false;
        nutGuiTin.disabled = false;

    } else {
        trangThaiChat.textContent = "Cuộc trò chuyện đã đóng";

        nutTrangThai.innerHTML =
            '<i class="bi bi-unlock me-1"></i> Mở lại chat';

        nutTrangThai.className = "btn btn-sm btn-outline-success";

        noiDungTin.disabled = true;
        nutGuiTin.disabled = true;
    }

    nutTrangThai.classList.remove("d-none");
}

// Hiển thị tin nhắn
function hienThiTinNhan(danhSach) {
    khungTinNhan.innerHTML = "";

    if (danhSach.length === 0) {
        const trong = document.createElement("div");
        trong.className = "khung-trong";
        trong.textContent = "Chưa có tin nhắn nào.";
        khungTinNhan.appendChild(trong);
        return;
    }

    danhSach.forEach(tin => {
        const laNhanVien = Number(tin.maND) !== Number(
            danhSachChat.find(chat =>
                Number(chat.maChat) === Number(maChatDangChon)
            )?.maND
        );

        const dong = document.createElement("div");
        dong.className = "tin-nhan " +
            (laNhanVien ? "nhan-vien" : "khach");

        const noiDung = document.createElement("div");
        noiDung.className = "noi-dung-tin";
        noiDung.textContent = tin.noiDung || "";

        const thoiGian = document.createElement("small");
        thoiGian.className = "thoi-gian-tin";
        thoiGian.textContent =
            (laNhanVien ? "Nhân viên / Admin · " : "Khách hàng · ") +
            (tin.ngayGui || "");

        dong.append(noiDung, thoiGian);
        khungTinNhan.appendChild(dong);
    });

    khungTinNhan.scrollTop = khungTinNhan.scrollHeight;
}

// Tải tin nhắn mới
async function taiTinNhanMoi() {
    if (!maChatDangChon) return;

    try {
        const data = await goiAPI(
            urlLayTin + "&maChat=" + encodeURIComponent(maChatDangChon)
        );

        hienThiTinNhan(data.danhSachTinNhan || []);

        trangThaiHienTai = data.trangThai;
        capNhatGiaoDienTrangThai();

    } catch (error) {
        console.error(error);
    }
}

// Gửi tin nhắn
document.getElementById("formGuiTin").addEventListener("submit", async function(e) {
    e.preventDefault();

    const noiDung = noiDungTin.value.trim();

    if (!maChatDangChon || !noiDung) return;

    const formData = new FormData();

    formData.append("maChat", maChatDangChon);
    formData.append("noiDung", noiDung);

    nutGuiTin.disabled = true;

    try {
        const data = await goiAPI(urlGuiTin, {
            method: "POST",
            body: formData
        });

        noiDungTin.value = "";

        await taiTinNhanMoi();
        await taiDanhSachChat();

    } catch (error) {
        hienThongBao(error.message);
    } finally {
        nutGuiTin.disabled = trangThaiHienTai !== "dang_mo";
        noiDungTin.focus();
    }
});

// Đóng / mở lại cuộc trò chuyện
async function doiTrangThaiChat() {
    if (!maChatDangChon) return;

    const trangThaiMoi = trangThaiHienTai === "dang_mo"
        ? "da_dong"
        : "dang_mo";

    const formData = new FormData();

    formData.append("maChat", maChatDangChon);
    formData.append("trangThai", trangThaiMoi);

    try {
        const data = await goiAPI(urlTrangThai, {
            method: "POST",
            body: formData
        });

        hienThongBao(data.thongBao, "success");

        trangThaiHienTai = trangThaiMoi;

        capNhatGiaoDienTrangThai();

        await taiDanhSachChat();

    } catch (error) {
        hienThongBao(error.message);
    }
}

// Tìm kiếm khách hàng
document.getElementById("timKiemChat")
    .addEventListener("input", hienThiDanhSachChat);

// Khởi chạy
taiDanhSachChat();
</script>

<?php require_once __DIR__ . "/../layouts/footer.php"; ?>
