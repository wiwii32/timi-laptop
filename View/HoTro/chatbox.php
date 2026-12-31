<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$laKhachHang = ($_SESSION["vaiTro"] ?? "") === "user";
$maND = (int) ($_SESSION["maND"] ?? 0);

?>

<?php if ($laKhachHang && $maND > 0): ?>

<style>
    #timi-chat-widget {
        display: block !important;
        position: fixed !important;
        right: 25px !important;
        bottom: 25px !important;
        z-index: 999999 !important;
        width: 58px;
        height: 58px;
        font-family: Arial, sans-serif;
    }

    #timi-chat-toggle {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        padding: 0;
        border: none;
        border-radius: 50%;
        background: #0d6efd !important;
        color: white !important;
        font-size: 25px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        transition: 0.2s;
    }

    #timi-chat-toggle:hover {
        background: #0b5ed7 !important;
        transform: scale(1.08);
    }

    #timi-chat-box {
        display: none;
        position: absolute;
        right: 0;
        bottom: 72px;
        width: 350px;
        height: 470px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        flex-direction: column;
    }

    #timi-chat-header {
        background: #0d6efd;
        color: white;
        padding: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    #timi-chat-header strong {
        font-size: 16px;
    }

    #timi-chat-header small {
        display: block;
        font-size: 12px;
        margin-top: 4px;
        opacity: 0.85;
    }

    #timi-chat-close {
        border: none;
        background: transparent;
        color: white;
        font-size: 23px;
        cursor: pointer;
    }

    #timi-chat-messages {
        flex: 1;
        padding: 15px;
        overflow-y: auto;
        background: #f5f7fb;
    }

    .timi-chat-message {
        display: flex;
        flex-direction: column;
        margin-bottom: 12px;
        max-width: 85%;
    }

    .timi-chat-message.mine {
        margin-left: auto;
        align-items: flex-end;
    }

    .timi-chat-message.other {
        margin-right: auto;
        align-items: flex-start;
    }

    .timi-chat-content {
        padding: 10px 13px;
        border-radius: 12px;
        font-size: 14px;
        line-height: 1.5;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .timi-chat-message.mine .timi-chat-content {
        background: #0d6efd;
        color: white;
        border-bottom-right-radius: 3px;
    }

    .timi-chat-message.other .timi-chat-content {
        background: white;
        color: #333;
        border-bottom-left-radius: 3px;
    }

    .timi-chat-time {
        color: #999;
        font-size: 10px;
        margin-top: 4px;
    }

    #timi-chat-form {
        display: flex;
        padding: 12px;
        border-top: 1px solid #eee;
        gap: 8px;
        background: white;
    }

    #timi-chat-input {
        flex: 1;
        min-width: 0;
        border: 1px solid #ddd;
        border-radius: 20px;
        padding: 10px 14px;
        outline: none;
        font-size: 13px;
    }

    #timi-chat-input:focus {
        border-color: #0d6efd;
    }

    #timi-chat-send {
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: #0d6efd;
        color: white;
        border-radius: 50%;
        width: 38px;
        height: 38px;
        cursor: pointer;
        flex-shrink: 0;
    }

    #timi-chat-send:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    #timi-chat-notice {
        text-align: center;
        font-size: 12px;
        color: #888;
        padding: 12px;
    }

    @media (max-width: 480px) {
        #timi-chat-widget {
            right: 15px !important;
            bottom: 15px !important;
        }

        #timi-chat-box {
            position: fixed;
            right: 10px;
            bottom: 85px;
            width: calc(100vw - 20px);
            height: min(470px, 70vh);
        }
    }
</style>

<div id="timi-chat-widget">

    <!-- Khung chat -->
    <div id="timi-chat-box">

        <div id="timi-chat-header">
            <div>
                <strong>TiMi Shop - Hỗ trợ</strong>
                <small>Chúng tôi luôn sẵn sàng hỗ trợ bạn</small>
            </div>

            <button type="button" id="timi-chat-close">
                &times;
            </button>
        </div>

        <div id="timi-chat-messages">
            <div id="timi-chat-notice">
                Xin chào! Bạn cần TiMi Shop hỗ trợ điều gì?
            </div>
        </div>

        <form id="timi-chat-form">
            <input
                type="text"
                id="timi-chat-input"
                placeholder="Nhập tin nhắn..."
                maxlength="2000"
                autocomplete="off"
                required
            >

            <button type="submit" id="timi-chat-send">
                <i class="bi bi-send-fill"></i>
            </button>
        </form>

    </div>

    <!-- Nút mở chatbox -->
    <button type="button" id="timi-chat-toggle">
        <i class="bi bi-chat-dots-fill"></i>
    </button>

</div>

<script>
(function () {

    const urlMoChat = "/TiMiShop/index.php?url=HoTro/moChat";
    const urlLayTinNhan = "/TiMiShop/index.php?url=HoTro/layTinNhan";
    const urlGuiTinNhan = "/TiMiShop/index.php?url=HoTro/guiTinNhan";

    const nutMo = document.getElementById("timi-chat-toggle");
    const nutDong = document.getElementById("timi-chat-close");
    const khungChat = document.getElementById("timi-chat-box");
    const khungTinNhan = document.getElementById("timi-chat-messages");
    const formChat = document.getElementById("timi-chat-form");
    const oNhap = document.getElementById("timi-chat-input");
    const nutGui = document.getElementById("timi-chat-send");

    if (
        !nutMo || !nutDong || !khungChat ||
        !khungTinNhan || !formChat || !oNhap || !nutGui
    ) {
        console.error("Không tìm thấy các thành phần chatbot!");
        return;
    }

    const maND = <?php echo $maND; ?>;

    let maSPCanTuVan = null;
    let maChat = null;
    let dangMo = false;
    let dangGui = false;
    let trangThaiChat = "dang_mo";
    let boHenGio = null;
    let danhSachHienThi = "";

    // Hiển thị thông báo
    function hienThongBao(noiDung) {
        khungTinNhan.innerHTML = "";

        const thongBao = document.createElement("div");
        thongBao.id = "timi-chat-notice";
        thongBao.textContent = noiDung;

        khungTinNhan.appendChild(thongBao);
    }

    // Mở cuộc trò chuyện và gửi mã sản phẩm nếu có
    async function moChat() {
        try {
            const formData = new FormData();

            if (maSPCanTuVan !== null) {
                formData.append("maSP", maSPCanTuVan);
            }

            const response = await fetch(urlMoChat, {
                method: "POST",
                body: formData,
                credentials: "same-origin"
            });

            const data = await response.json();

            if (!response.ok || !data.thanhCong) {
                hienThongBao(data.thongBao || "Không thể kết nối!");
                return false;
            }

            maChat = data.chat.maChat;
            trangThaiChat = data.chat.trangThai;

            return true;

        } catch (error) {
            console.error("Lỗi mở chat:", error);
            hienThongBao("Không thể kết nối máy chủ!");
            return false;
        }
    }

    // Hiển thị danh sách tin nhắn
    function hienTinNhan(danhSach) {
        const ganCuoi =
            khungTinNhan.scrollHeight -
            khungTinNhan.scrollTop -
            khungTinNhan.clientHeight < 60;

        khungTinNhan.innerHTML = "";

        if (!danhSach || danhSach.length === 0) {
            hienThongBao("Xin chào! Bạn cần TiMi Shop hỗ trợ điều gì?");
            return;
        }

        danhSach.forEach(function (tinNhan) {

            const laCuaToi =
                Number(tinNhan.maND) === Number(maND);

            const khung = document.createElement("div");
            khung.className = "timi-chat-message " +
                (laCuaToi ? "mine" : "other");

            const noiDung = document.createElement("div");
            noiDung.className = "timi-chat-content";
            noiDung.textContent = tinNhan.noiDung;

            const thoiGian = document.createElement("div");
            thoiGian.className = "timi-chat-time";
            thoiGian.textContent = tinNhan.ngayGui;

            khung.appendChild(noiDung);
            khung.appendChild(thoiGian);

            khungTinNhan.appendChild(khung);
        });

        if (ganCuoi) {
            khungTinNhan.scrollTop = khungTinNhan.scrollHeight;
        }
    }

    // Lấy tin nhắn mới
    async function layTinNhan() {
        if (!maChat || !dangMo) return;

        try {
            const response = await fetch(
                urlLayTinNhan + "&maChat=" + encodeURIComponent(maChat),
                {
                    credentials: "same-origin"
                }
            );

            const data = await response.json();

            if (!response.ok || !data.thanhCong) return;

            trangThaiChat = data.trangThai;

            const duLieu = JSON.stringify(data.danhSachTinNhan);

            if (duLieu !== danhSachHienThi) {
                danhSachHienThi = duLieu;
                hienTinNhan(data.danhSachTinNhan);
            }

            if (trangThaiChat === "da_dong") {
                oNhap.disabled = true;
                nutGui.disabled = true;
                oNhap.placeholder = "Cuộc trò chuyện đã đóng";
            } else {
                oNhap.disabled = false;
                nutGui.disabled = false;
                oNhap.placeholder = "Nhập tin nhắn...";
            }

        } catch (error) {
            console.error("Lỗi tải tin nhắn:", error);
        }
    }

    // Gửi tin nhắn
    formChat.addEventListener("submit", async function (e) {
        e.preventDefault();

        const noiDung = oNhap.value.trim();

        if (!noiDung || !maChat || dangGui) return;

        if (trangThaiChat !== "dang_mo") {
            alert("Cuộc trò chuyện đã đóng!");
            return;
        }

        dangGui = true;
        nutGui.disabled = true;

        const formData = new FormData();
        formData.append("maChat", maChat);
        formData.append("noiDung", noiDung);

        try {
            const response = await fetch(urlGuiTinNhan, {
                method: "POST",
                body: formData,
                credentials: "same-origin"
            });

            const data = await response.json();

            if (!response.ok || !data.thanhCong) {
                alert(data.thongBao || "Gửi tin nhắn thất bại!");
            } else {
                oNhap.value = "";
                danhSachHienThi = "";
                await layTinNhan();
            }

        } catch (error) {
            console.error("Lỗi gửi tin nhắn:", error);
            alert("Không thể gửi tin nhắn. Vui lòng thử lại!");
        } finally {
            dangGui = false;

            if (trangThaiChat === "dang_mo") {
                nutGui.disabled = false;
            }
        }
    });

    // Mở chatbox khi khách bấm tư vấn sản phẩm
    window.tuVanSanPham = function (maSP) {
        maSPCanTuVan = Number(maSP);

        if (!Number.isInteger(maSPCanTuVan) || maSPCanTuVan <= 0) {
            console.error("Mã sản phẩm không hợp lệ:", maSP);
            return;
        }

        // Dừng bộ hẹn giờ cũ nếu đang mở chat
        if (boHenGio) {
            clearInterval(boHenGio);
            boHenGio = null;
        }

        dangMo = false;

        // Nếu chatbox đang mở thì tải lại cuộc trò chuyện
        if (khungChat.style.display === "flex") {
            moChatVaTaiTinNhan();
        } else {
            nutMo.click();
        }
    };

    // Mở lại chat sau khi khách chọn sản phẩm cần tư vấn
    async function moChatVaTaiTinNhan() {
        khungChat.style.display = "flex";
        nutMo.style.display = "none";
        dangMo = true;

        const thanhCong = await moChat();

        if (thanhCong) {
            danhSachHienThi = "";
            await layTinNhan();

            boHenGio = setInterval(layTinNhan, 3000);
        } else {
            dangMo = false;
        }
    }

    // Mở chatbox bằng nút chat mặc định
    nutMo.addEventListener("click", async function () {

        khungChat.style.display = "flex";
        nutMo.style.display = "none";

        if (dangMo) return;

        dangMo = true;

        const thanhCong = await moChat();

        if (thanhCong) {
            danhSachHienThi = "";
            await layTinNhan();

            boHenGio = setInterval(layTinNhan, 3000);
        } else {
            dangMo = false;
        }
    });

    // Đóng chatbox
    function dongChat() {
        khungChat.style.display = "none";
        nutMo.style.display = "flex";

        dangMo = false;

        if (boHenGio) {
            clearInterval(boHenGio);
            boHenGio = null;
        }
    }

    nutDong.addEventListener("click", dongChat);

})();
</script>

<?php endif; ?>
