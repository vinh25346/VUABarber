<?php
session_start();
require_once(__DIR__ . "/config.php");
require_once(__DIR__ . "/../App/config/config.php");

if (!empty($_GET)) {
    $inputData = [];

    foreach ($_GET as $key => $value) {
        if (substr($key, 0, 4) == "vnp_") {
            $inputData[$key] = $value;
        }
    }

    $vnp_SecureHash = $inputData['vnp_SecureHash'];
    unset($inputData['vnp_SecureHash']);
    ksort($inputData);

    $hashData = '';
    $i = 0;
    foreach ($inputData as $key => $value) {
        if ($i == 1) {
            $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
        } else {
            $hashData .= urlencode($key) . "=" . urlencode($value);
            $i = 1;
        }
    }

    $checkHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

    if ($checkHash === $vnp_SecureHash) {
        $vnp_ResponseCode = $inputData['vnp_ResponseCode'];

        if ($vnp_ResponseCode == '00') {
            $MaNguoiDung = $_SESSION['user']['id'] ?? null;
            $checkout = $_SESSION['checkout'] ?? [];

            $HoTen = $checkout['HoTen'] ?? 'Khách vãng lai';
            $SoDienThoai = $checkout['SoDienThoai'] ?? '';
            $DiaChiGiaoHang = $checkout['DiaChiGiaoHang'] ?? '';
            $GhiChu = $checkout['GhiChu'] ?? '';

            $TongTien = ($inputData['vnp_Amount'] / 100);
            $PhuongThuc = "VNPAY";
            $TrangThai = "DaThanhToan";

            $stmt = $pdo->prepare("INSERT INTO donhang 
                (MaNguoiDung, HoTen, SoDienThoai, TongTien, TrangThai, PhuongThucThanhToan, DiaChiGiaoHang, GhiChu)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$MaNguoiDung, $HoTen, $SoDienThoai, $TongTien, $TrangThai, $PhuongThuc, $DiaChiGiaoHang, $GhiChu]);

            $MaDonHang = $pdo->lastInsertId();

            $cart = $_SESSION['buy_now'] ?? $_SESSION['cart'] ?? [];

            if (!empty($cart)) {
                $stmt_ct = $pdo->prepare("INSERT INTO chitietdonhang (MaDonHang, MaSanPham, SoLuong, DonGia) VALUES (?, ?, ?, ?)");
                foreach ($cart as $MaSP => $sp) {
                    $stmt_ct->execute([
                        $MaDonHang,
                        $MaSP,
                        $sp['soluong'],
                        $sp['gia']
                    ]);

                    $pdo->prepare("UPDATE sanpham SET SoLuong = SoLuong - ? WHERE MaSanPham = ?")
                        ->execute([$sp['soluong'], $MaSP]);
                }
            }

            unset($_SESSION['cart']);
            unset($_SESSION['checkout']);
            unset($_SESSION['buy_now']);

            echo "<div style='text-align:center; margin-top:80px; font-family:Arial'>
                    <h2 style='color:green;'>✅ Giao dịch thành công!</h2>
                    <p><strong>Tên khách hàng:</strong> {$HoTen}</p>
                    <p><strong>Số điện thoại:</strong> {$SoDienThoai}</p>
                    <p><strong>Địa chỉ:</strong> {$DiaChiGiaoHang}</p>
                    <p><strong>Số tiền:</strong> " . number_format($TongTien) . " VNĐ</p>
                    <p><strong>Phương thức:</strong> {$PhuongThuc}</p>
                    <a href='../index.php?page=home' 
                       style='display:inline-block;margin-top:20px;padding:10px 20px;background:#0066B3;color:white;text-decoration:none;border-radius:6px;'>
                       Quay lại trang chủ</a>
                  </div>";
        } else {
            echo "<h3 style='color:red;text-align:center;margin-top:50px;'>❌ Giao dịch thất bại hoặc bị hủy!</h3>";
        }
    } else {
        echo "<h3 style='color:red;text-align:center;margin-top:50px;'>❌ Sai chữ ký (checksum không hợp lệ)!</h3>";
    }
} else {
    echo "<h3 style='color:red;text-align:center;margin-top:50px;'>⚠ Không có dữ liệu trả về từ VNPay!</h3>";
}
