<?php
class OrderModel {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Lấy tất cả đơn hàng (giữ nguyên)
    public function getAll() {
        $sql = "SELECT * FROM donhang ORDER BY NgayDat DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // ⭐ LẤY ĐƠN HÀNG THEO TRANG (PHÂN TRANG)
    public function getPaginated($limit, $offset) {
        $sql = "SELECT * FROM donhang 
                ORDER BY NgayDat DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ⭐ ĐẾM TỔNG SỐ ĐƠN (PHÂN TRANG)
    public function countAll() {
        return $this->pdo->query("SELECT COUNT(*) FROM donhang")->fetchColumn();
    }

    // Lấy chi tiết 1 đơn hàng (giữ nguyên)
    public function getDetail($id) {
        $sql = "SELECT cd.*, sp.TenSanPham
                FROM chitietdonhang cd
                JOIN sanpham sp ON cd.MaSanPham = sp.MaSanPham
                WHERE cd.MaDonHang = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy đơn hàng theo ID (giữ nguyên)
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM donhang WHERE MaDonHang = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Hủy đơn hàng (giữ nguyên)
    public function cancel($id) {
        $stmt = $this->pdo->prepare("UPDATE donhang SET TrangThai = 'DaHuy' WHERE MaDonHang = ?");
        return $stmt->execute([$id]);
    }
}
