<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Đọc file .env
$envPath = __DIR__ . '/.env';
if (!file_exists($envPath)) {
    die("<script>alert('Không tìm thấy file .env'); window.history.back();</script>");
}
$env = parse_ini_file($envPath);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Lấy dữ liệu form và lọc ký tự đặc biệt
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';      // Hiển thị tiếng Việt đúng
    $mail->Encoding = 'base64';    // Mã hóa để không bị lỗi dấu

    try {
        // Cấu hình SMTP
        $mail->isSMTP();
        $mail->Host = $env['MAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $env['MAIL_USERNAME'];
        $mail->Password = $env['MAIL_PASSWORD'];
        $mail->SMTPSecure = $env['MAIL_ENCRYPTION'];
        $mail->Port = $env['MAIL_PORT'];

        // Người gửi (nên dùng email của website để tránh bị chặn spam)
        $mail->setFrom($env['MAIL_USERNAME'], 'VUABarber Website');

        // Người nhận (email quản trị)
        $mailTo = trim($env['MAIL_TO']);
        if (!filter_var($mailTo, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Địa chỉ email người nhận không hợp lệ: {$mailTo}");
        }
        $mail->addAddress($mailTo, 'VUA Barber');

        // Nội dung email
        $mail->isHTML(true);
        $mail->Subject = "💈 Liên hệ mới từ website: " . $subject;
        $mail->Body = "
            <div style='font-family: Arial, sans-serif; color: #333;'>
                <h2 style='color:#007bff;'>📩 Thông tin khách hàng</h2>
                <p><strong>Họ tên:</strong> {$name}</p>
                <p><strong>Email:</strong> {$email}</p>
                <p><strong>Chủ đề:</strong> {$subject}</p>
                <p><strong>Nội dung:</strong><br>{$message}</p>
                <hr>
                <p style='font-size:13px;color:#777;'>Email được gửi tự động từ website VUABarber.vn</p>
            </div>
        ";

        // Gửi mail
        $mail->send();

        echo "<script>alert('✅ Gửi liên hệ thành công!'); window.history.back();</script>";
    } catch (Exception $e) {
        echo "<script>alert('❌ Không thể gửi mail. Lỗi: {$mail->ErrorInfo}'); window.history.back();</script>";
    }
}
?>
