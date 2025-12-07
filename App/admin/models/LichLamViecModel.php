<?php
class LichLamViecModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Lấy tất cả lịch làm việc (có join tên nhân viên)
     */
    public function getAll() {
        $sql = "SELECT llv.*, nv.HoTen, nv.ChucVu 
                FROM lichlamviec llv
                JOIN thongtinnhanvien nv ON llv.MaNhanVien = nv.MaNhanVien
                ORDER BY llv.NgayLam DESC, llv.CaLam ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy lịch làm việc theo nhân viên
     */
    public function getByNhanVien($maNhanVien) {
        $sql = "SELECT * FROM lichlamviec WHERE MaNhanVien = ? ORDER BY NgayLam DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$maNhanVien]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thêm mới lịch làm việc (được dùng khi phân công)
     */
    public function insert($data) {
        $sql = "INSERT INTO lichlamviec (MaNhanVien, NgayLam, CaLam, TrangThai, MaLichHen, GhiChu)
                VALUES (:MaNhanVien, :NgayLam, :CaLam, :TrangThai, :MaLichHen, :GhiChu)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Cập nhật trạng thái lịch làm việc
     */
    public function updateTrangThai($id, $trangThai) {
        $sql = "UPDATE lichlamviec SET TrangThai = ? WHERE MaLichLam = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$trangThai, $id]);
    }

    /**
     * Xóa lịch làm việc
     */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM lichlamviec WHERE MaLichLam = ?");
        return $stmt->execute([$id]);
    }
}
