<?php
session_start();
$_SESSION['checkout'] = [
    'HoTen' => $_POST['HoTen'] ?? '',
    'SoDienThoai' => $_POST['SoDienThoai'] ?? '',
    'DiaChiGiaoHang' => $_POST['DiaChiGiaoHang'] ?? '',
    'GhiChu' => $_POST['GhiChu'] ?? ''
];
echo "OK";
