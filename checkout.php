<?php
session_start();
require_once __DIR__ . "/App/config/config.php";

if (!isset($_SESSION['user'])) {
    die("Bạn cần đăng nhập để thanh toán.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Yêu cầu không hợp lệ.");
}

$MaNguoiDung = $_SESSION['user']['id'];
$HoTen = $_POST['HoTen'] ?? '';
$SoDienThoai = $_POST['SoDienThoai'] ?? '';
$DiaChi = $_POST['DiaChiGiaoHang'] ?? '';
$PhuongThuc = $_POST['PhuongThucThanhToan'] ?? 'COD';
$GhiChu = $_POST['GhiChu'] ?? '';

if (isset($_SESSION['buy_now'])) {
    $cart = $_SESSION['buy_now'];
    unset($_SESSION['buy_now']);
} else {
    $cart = $_SESSION['cart'] ?? [];
}

if (empty($cart)) {
    die("Giỏ hàng trống hoặc dữ liệu mua ngay không tồn tại.");
}

$subtotal = 0;
foreach ($cart as $sp) {
    $subtotal += $sp['gia'] * $sp['soluong'];
}
$VAT = $subtotal * 0.10;
$TongTien = $subtotal + $VAT;

$TrangThai = ($PhuongThuc === "COD") ? "ChoXacNhan" : "DaThanhToan";

$sql = "INSERT INTO donhang 
        (MaNguoiDung, HoTen, SoDienThoai, NgayDat, TongTien, TrangThai, 
         PhuongThucThanhToan, DiaChiGiaoHang, GhiChu)
        VALUES (?, ?, ?, NOW(), ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    $MaNguoiDung,
    $HoTen,
    $SoDienThoai,
    $TongTien,
    $TrangThai,
    $PhuongThuc,
    $DiaChi,
    $GhiChu
]);
$MaDonHang = $pdo->lastInsertId();

$sql_ct = "INSERT INTO chitietdonhang 
           (MaDonHang, MaSanPham, SoLuong, DonGia)
           VALUES (?, ?, ?, ?)";
$stmt_ct = $pdo->prepare($sql_ct);

foreach ($cart as $MaSanPham => $sp) {
    $stmt_ct->execute([
        $MaDonHang,
        $MaSanPham,
        $sp['soluong'],
        $sp['gia']
    ]);
    $pdo->prepare("UPDATE sanpham SET SoLuong = SoLuong - ? WHERE MaSanPham = ?")
        ->execute([$sp['soluong'], $MaSanPham]);
}

unset($_SESSION['cart']);

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    $env = parse_ini_file($envPath);
    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    try {
        $mail->isSMTP();
        $mail->Host = $env['MAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $env['MAIL_USERNAME'];
        $mail->Password = $env['MAIL_PASSWORD'];
        $mail->SMTPSecure = $env['MAIL_ENCRYPTION'];
        $mail->Port = $env['MAIL_PORT'];
        $mail->setFrom($env['MAIL_USERNAME'], 'VUABarber Website');
        $mail->addAddress($env['MAIL_TO'], 'VUA Barber');
        $mail->Subject = "🛍️ ĐƠN HÀNG MỚI từ khách hàng: {$HoTen}";

        $productRows = '';
        foreach ($cart as $item) {
            $productRows .= "
                <tr>
                    <td style='padding:8px;border:1px solid #ddd;'>{$item['ten']}</td>
                    <td style='padding:8px;border:1px solid #ddd;text-align:right;'>"
                . number_format($item['gia']) . " đ</td>
                    <td style='padding:8px;border:1px solid #ddd;text-align:center;'>{$item['soluong']}</td>
                    <td style='padding:8px;border:1px solid #ddd;text-align:right;'>"
                . number_format($item['gia'] * $item['soluong']) . " đ</td>
                </tr>
            ";
        }

        $mail->isHTML(true);
        $mail->Body = "
            <div style='font-family:Arial,sans-serif;color:#333;'>
                <h2 style='color:#198754;'>🧾 ĐƠN HÀNG MỚI</h2>
                <p><strong>Khách hàng:</strong> {$HoTen}</p>
                <p><strong>SĐT:</strong> {$SoDienThoai}</p>
                <p><strong>Địa chỉ:</strong> {$DiaChi}</p>
                <p><strong>Phương thức thanh toán:</strong> {$PhuongThuc}</p>
                <p><strong>Ghi chú:</strong> " . ($GhiChu ?: '(Không có)') . "</p>
                <table style='width:100%;border-collapse:collapse;margin-top:15px;'>
                    <thead>
                        <tr style='background:#f2f2f2;'>
                            <th style='padding:8px;border:1px solid #ddd;'>Sản phẩm</th>
                            <th style='padding:8px;border:1px solid #ddd;'>Đơn giá</th>
                            <th style='padding:8px;border:1px solid #ddd;'>SL</th>
                            <th style='padding:8px;border:1px solid #ddd;'>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>{$productRows}</tbody>
                    <tfoot>
                        <tr>
                            <td colspan='3' style='text-align:right;padding:8px;border:1px solid #ddd;'><strong>Tổng cộng:</strong></td>
                            <td style='padding:8px;border:1px solid #ddd;text-align:right;color:green;'><strong>"
            . number_format($TongTien) . " đ</strong></td>
                        </tr>
                    </tfoot>
                </table>
                <p style='margin-top:15px;font-size:13px;color:#777;'>Email tự động từ hệ thống VUABarber.</p>
            </div>
        ";
        $mail->send();
    } catch (Exception $e) {
        error_log("❌ Gửi mail thất bại: " . $mail->ErrorInfo);
    }
}

header("Location: index.php?page=success&donhang=$MaDonHang");
exit;
