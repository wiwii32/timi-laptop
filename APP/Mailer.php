<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/../vendor/autoload.php";

class Mailer
{
    // Hàm gửi email bằng nhiều tài khoản Gmail
    private static function guiMailNhieuTaiKhoan(
        $emailNhan,
        $hoTen,
        $tieuDe,
        $noiDung,
        $noiDungVanBan
    ) {
        $config = require __DIR__ . "/mail_config.php";

        $danhSachTaiKhoan = $config["accounts"] ?? [];

        if (empty($danhSachTaiKhoan)) {
            error_log("Mailer: Không tìm thấy tài khoản Gmail.");
            return false;
        }

        foreach ($danhSachTaiKhoan as $taiKhoan) {
            if (
                empty($taiKhoan["email"]) ||
                empty($taiKhoan["password"])
            ) {
                continue;
            }

            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host = "smtp.gmail.com";
                $mail->SMTPAuth = true;

                $mail->Username = $taiKhoan["email"];
                $mail->Password = $taiKhoan["password"];

                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                $mail->CharSet = "UTF-8";

                $mail->setFrom($taiKhoan["email"], "TiMi Shop");
                $mail->addAddress($emailNhan, $hoTen);

                $mail->isHTML(true);
                $mail->Subject = $tieuDe;
                $mail->Body = $noiDung;
                $mail->AltBody = $noiDungVanBan;

                $mail->send();

                error_log(
                    "Mailer: Gửi email thành công bằng " .
                    $taiKhoan["email"]
                );

                return true;

            } catch (Throwable $e) {
                error_log(
                    "Mailer: Tài khoản " .
                    $taiKhoan["email"] .
                    " gửi thất bại: " .
                    $e->getMessage()
                );

                error_log("SMTP Error: " . $mail->ErrorInfo);
            }
        }

        error_log("Mailer: Tất cả tài khoản Gmail đều gửi thất bại.");

        return false;
    }

    // Email thông báo xác nhận nhận hàng
    public static function guiEmailXacNhan($emailNhan, $hoTen, $maDH)
    {
        $tenKhach = htmlspecialchars($hoTen, ENT_QUOTES, "UTF-8");

        $noiDung = "
            <h2>TiMi Shop - Xác nhận nhận hàng</h2>
            <p>Xin chào <b>{$tenKhach}</b>,</p>
            <p>
                TiMi Shop xác nhận bạn đã nhận được đơn hàng
                <b>#{$maDH}</b>.
            </p>
            <p>Cảm ơn bạn đã tin tưởng và mua sắm tại TiMi Shop!</p>
        ";

        $noiDungVanBan =
            "TiMi Shop xác nhận bạn đã nhận được đơn hàng #{$maDH}.";

        return self::guiMailNhieuTaiKhoan(
            $emailNhan,
            $hoTen,
            "Xac nhan nhan hang - TiMi Shop",
            $noiDung,
            $noiDungVanBan
        );
    }

    // Email yêu cầu khách xác nhận đơn hàng
    public static function guiEmailXacNhanDonHang(
        $emailNhan,
        $hoTen,
        $maDH,
        $link
    ) {
        $tenKhach = htmlspecialchars($hoTen, ENT_QUOTES, "UTF-8");
        $linkAnToan = htmlspecialchars($link, ENT_QUOTES, "UTF-8");

        $noiDung = "
            <div style='font-family:Arial,sans-serif;padding:20px'>
                <h2 style='color:#0d6efd'>TiMi Shop</h2>

                <p>Xin chào <b>{$tenKhach}</b>,</p>

                <p>
                    Cảm ơn bạn đã đặt hàng tại TiMi Shop.
                    Đơn hàng <b>#{$maDH}</b> của bạn đã được tạo thành công.
                </p>

                <p>Vui lòng nhấn nút bên dưới để xác nhận đơn hàng:</p>

                <p style='margin:25px 0'>
                    <a href='{$linkAnToan}'
                       style='background:#0d6efd;color:white;padding:12px 24px;text-decoration:none;border-radius:6px;display:inline-block'>
                        Xác nhận đơn hàng
                    </a>
                </p>

                <p>Liên kết có hiệu lực trong <b>24 giờ</b>.</p>

                <p>Trân trọng,<br>TiMi Shop</p>
            </div>
        ";

        $noiDungVanBan =
            "Xin chào {$hoTen}, vui lòng xác nhận đơn hàng #{$maDH} " .
            "bằng liên kết sau: {$link}. Liên kết có hiệu lực trong 24 giờ.";

        return self::guiMailNhieuTaiKhoan(
            $emailNhan,
            $hoTen,
            "Vui long xac nhan don hang - TiMi Shop",
            $noiDung,
            $noiDungVanBan
        );
    }

    // Email yêu cầu khách xác nhận đã nhận hàng
    public static function guiEmailXacNhanDaNhanHang(
        $emailNhan,
        $hoTen,
        $maDH,
        $link
    ) {
        $tenKhach = htmlspecialchars($hoTen, ENT_QUOTES, "UTF-8");
        $linkAnToan = htmlspecialchars($link, ENT_QUOTES, "UTF-8");

        $noiDung = "
            <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:20px;color:#333'>
                <h2 style='color:#198754'>TiMi Shop</h2>

                <p>Xin chào <b>{$tenKhach}</b>,</p>

                <p>Đơn hàng <b>#{$maDH}</b> của bạn đã được giao.</p>

                <p>
                    Nếu bạn đã nhận được hàng,
                    vui lòng nhấn nút bên dưới để xác nhận:
                </p>

                <div style='text-align:center;margin:30px 0'>
                    <a href='{$linkAnToan}'
                       style='background:#198754;color:white;padding:14px 24px;text-decoration:none;border-radius:6px;display:inline-block'>
                        Xác nhận đã nhận được hàng
                    </a>
                </div>

                <p>
                    Liên kết có hiệu lực trong <b>7 ngày</b>
                    và chỉ sử dụng được một lần.
                </p>

                <p>Cảm ơn bạn đã mua sắm tại TiMi Shop!</p>
            </div>
        ";

        $noiDungVanBan =
            "Xin chào {$hoTen}, đơn hàng #{$maDH} đã được giao. " .
            "Nếu đã nhận hàng, vui lòng xác nhận tại: {$link}. " .
            "Liên kết có hiệu lực trong 7 ngày.";

        return self::guiMailNhieuTaiKhoan(
            $emailNhan,
            $hoTen,
            "Xac nhan da nhan hang - TiMi Shop",
            $noiDung,
            $noiDungVanBan
        );
    }
}
