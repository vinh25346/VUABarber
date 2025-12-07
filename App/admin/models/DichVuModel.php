<?php
class DichVuModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllPaginated($limit, $offset) {
        $sql = "SELECT dv.*, ldv.TenLoai 
                FROM dichvu dv 
                JOIN loaidichvu ldv ON dv.MaLoai = ldv.MaLoai
                ORDER BY dv.MaDichVu DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll() {
        $sql = "SELECT COUNT(*) FROM dichvu";
        return $this->pdo->query($sql)->fetchColumn();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM dichvu WHERE MaDichVu = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getLoaiDichVu() {
        return $this->pdo->query("SELECT * FROM loaidichvu")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($data) {
        $sql = "INSERT INTO dichvu (TenDichVu, MoTa, HinhAnh, Gia, ThoiLuong, TrangThai, MaLoai)
                VALUES (:TenDichVu, :MoTa, :HinhAnh, :Gia, :ThoiLuong, :TrangThai, :MaLoai)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $sql = "UPDATE dichvu 
                SET TenDichVu = :TenDichVu, MoTa = :MoTa, HinhAnh = :HinhAnh, Gia = :Gia, 
                    ThoiLuong = :ThoiLuong, TrangThai = :TrangThai, MaLoai = :MaLoai
                WHERE MaDichVu = :MaDichVu";
        $stmt = $this->pdo->prepare($sql);
        $data['MaDichVu'] = $id;
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM dichvu WHERE MaDichVu = ?");
        return $stmt->execute([$id]);
    }
}
