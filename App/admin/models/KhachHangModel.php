<?php
class KhachHangModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllPaginated($limit, $offset) {
        $sql = "SELECT * FROM nguoidung 
                WHERE VaiTro = 'KhachHang' 
                ORDER BY MaNguoiDung DESC 
                LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function countAll() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM nguoidung WHERE VaiTro = 'KhachHang'");
        return $stmt->fetchColumn();
    }
    public function updateStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE nguoidung SET TrangThai = ? WHERE MaNguoiDung = ?");
        return $stmt->execute([$status, $id]);
    }
}
