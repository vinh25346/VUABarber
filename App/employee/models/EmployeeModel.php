<?php
require_once __DIR__ . "/../config/config.php";

class EmployeeModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function checkLogin($email, $matkhau) {
        $stmt = $this->pdo->prepare("SELECT * FROM thongtinnhanvien WHERE Email = ? AND MatKhau = ?");
        $stmt->execute([$email, $matkhau]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM thongtinnhanvien WHERE MaNhanVien = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getLichLam($maNV) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM lichlamviec 
            WHERE MaNhanVien = ? 
            ORDER BY NgayLam ASC
        ");
        $stmt->execute([$maNV]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM thongtinnhanvien WHERE Email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function updateThongTin($id, $data) {
    $sql = "UPDATE thongtinnhanvien 
            SET HoTen = :HoTen, 
                Email = :Email, 
                SoDienThoai = :SoDienThoai, 
                DiaChi = :DiaChi, 
                GioiTinh = :GioiTinh,
                NgaySinh = :NgaySinh
            WHERE MaNhanVien = :MaNhanVien";
    $stmt = $this->pdo->prepare($sql);
    $data['MaNhanVien'] = $id;
    return $stmt->execute($data);
}
    public function getLichHenByNhanVien($maNV) {
    $sql = "SELECT * FROM lichhen WHERE MaNhanVien = ? ORDER BY NgayGioHen DESC";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$maNV]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function hoanThanhLichHen($maLichHen) {
    $sql = "UPDATE lichhen SET TrangThai = 'HoanThanh' WHERE MaLichHen = ?";
    $stmt = $this->pdo->prepare($sql);
    return $stmt->execute([$maLichHen]);
}


}
?>
