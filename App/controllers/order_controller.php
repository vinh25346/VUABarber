<?php
require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json; charset=utf-8');

class OrderController {
    public function getDetail() {
        global $pdo;

        $id = $_GET['id'] ?? 0;
        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu mã đơn hàng']);
            return;
        }

        $sql = "SELECT ct.*, sp.TenSanPham 
                FROM chitietdonhang ct
                JOIN sanpham sp ON ct.MaSanPham = sp.MaSanPham
                WHERE ct.MaDonHang = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($rows) {
            echo json_encode(['status' => 'success', 'data' => $rows]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy chi tiết đơn hàng!']);
        }
    }
    public function update() {
        global $pdo;

        $id = $_POST['id'] ?? 0;
        $hoTen = $_POST['HoTen'] ?? '';
        $soDienThoai = $_POST['SoDienThoai'] ?? '';
        $diaChi = $_POST['DiaChiGiaoHang'] ?? '';
        $ghiChu = $_POST['GhiChu'] ?? '';

        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu mã đơn hàng']);
            return;
        }

        $sql = "UPDATE donhang 
                SET HoTen = ?, SoDienThoai = ?, DiaChiGiaoHang = ?, GhiChu = ?
                WHERE MaDonHang = ?";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([$hoTen, $soDienThoai, $diaChi, $ghiChu, $id]);

        echo json_encode([
            'status' => $ok ? 'success' : 'error',
            'message' => $ok ? 'Cập nhật đơn hàng thành công!' : '❌ Cập nhật thất bại!'
        ]);
    }

    public function cancel() {
        global $pdo;

        $id = $_GET['id'] ?? 0;
        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu mã đơn hàng']);
            return;
        }

        $sql = "UPDATE donhang SET TrangThai = 'DaHuy' WHERE MaDonHang = ?";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([$id]);

        echo json_encode([
            'status' => $ok ? 'success' : 'error',
            'message' => $ok ? 'Đơn hàng đã được hủy thành công!' : '❌ Hủy thất bại!'
        ]);
    }
}
?>
