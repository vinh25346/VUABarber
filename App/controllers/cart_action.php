<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $id = (int)$_POST['id'];
    $ten = $_POST['ten'] ?? '';
    $gia = (float)$_POST['gia'];
    $hinhanh = $_POST['hinhanh'] ?? '';
    $soluong = (int)$_POST['soluong'];

    if ($id <= 0 || $soluong <= 0) {
        echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
        exit;
    }

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['soluong'] += $soluong;
    } else {
        $_SESSION['cart'][$id] = [
            'id' => $id,
            'ten' => $ten,
            'gia' => $gia,
            'hinhanh' => $hinhanh,
            'soluong' => $soluong
        ];
    }
    $totalCount = 0;
    foreach ($_SESSION['cart'] as $item) {
        $totalCount += $item['soluong'];
    }

    echo json_encode(['success' => true, 'total' => $totalCount]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Yêu cầu không hợp lệ']);
