<?php
class NhanVienModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT * FROM thongtinnhanvien ORDER BY MaNhanVien DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM thongtinnhanvien WHERE MaNhanVien = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data) {
        $sql = "INSERT INTO thongtinnhanvien 
                (HoTen, NgaySinh, GioiTinh, SoDienThoai, Email, DiaChi, ChucVu, Luong, NgayVaoLam, TrangThai)
                VALUES (:HoTen, :NgaySinh, :GioiTinh, :SoDienThoai, :Email, :DiaChi, :ChucVu, :Luong, :NgayVaoLam, :TrangThai)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }
    public function update($id, $data) {
        $sql = "UPDATE thongtinnhanvien 
                SET HoTen=:HoTen, NgaySinh=:NgaySinh, GioiTinh=:GioiTinh, SoDienThoai=:SoDienThoai,
                    Email=:Email, DiaChi=:DiaChi, ChucVu=:ChucVu, Luong=:Luong, 
                    NgayVaoLam=:NgayVaoLam, TrangThai=:TrangThai
                WHERE MaNhanVien=:MaNhanVien";
        $stmt = $this->pdo->prepare($sql);
        $data['MaNhanVien'] = $id;
        return $stmt->execute($data);
    }
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM thongtinnhanvien WHERE MaNhanVien = ?");
        return $stmt->execute([$id]);
    }
}
