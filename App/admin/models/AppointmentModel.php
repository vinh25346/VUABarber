<?php
class AppointmentModel {

    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Lấy danh sách lịch hẹn
    public function getAll() {
    $sql = "SELECT lh.*, nv.HoTen AS TenNhanVien
            FROM lichhen lh
            LEFT JOIN thongtinnhanvien nv ON lh.MaNhanVien = nv.MaNhanVien
            ORDER BY lh.NgayGioHen DESC";
    return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}


    // Cập nhật trạng thái
    public function updateStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE lichhen SET TrangThai = ? WHERE MaLichHen = ?");
        return $stmt->execute([$status, $id]);
    }

    // Lấy chi tiết lịch hẹn
    public function getDetail($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM lichhen_chitiet WHERE MaLichHen = ?");
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    // Lấy 1 lịch hẹn
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM lichhen WHERE MaLichHen = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
