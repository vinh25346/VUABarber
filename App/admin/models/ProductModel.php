<?php

class ProductModel {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Lấy toàn bộ sản phẩm
    public function getAll() {
        $sql = "SELECT * FROM sanpham ORDER BY MaSanPham DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    // Lấy 1 sản phẩm theo ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM sanpham WHERE MaSanPham = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Thêm sản phẩm
    public function insert($data) {
        $sql = "INSERT INTO sanpham (TenSanPham, MoTa, Gia, SoLuong, HinhAnh, TrangThai, SanPhamHot, DanhMuc)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['TenSanPham'],
            $data['MoTa'],
            $data['Gia'],
            $data['SoLuong'],
            $data['HinhAnh'],
            $data['TrangThai'],
            $data['SanPhamHot'],
            $data['DanhMuc'],
        ]);
    }

    // Cập nhật sản phẩm
    public function update($id, $data) {
        $sql = "UPDATE sanpham SET TenSanPham=?, MoTa=?, Gia=?, SoLuong=?, HinhAnh=?, TrangThai=?, SanPhamHot=?, DanhMuc=?
                WHERE MaSanPham=?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['TenSanPham'],
            $data['MoTa'],
            $data['Gia'],
            $data['SoLuong'],
            $data['HinhAnh'],
            $data['TrangThai'],
            $data['SanPhamHot'],
            $data['DanhMuc'],
            $id
        ]);
    }
    public function countAll() {
    $stmt = $this->pdo->query("SELECT COUNT(*) FROM sanpham");
    return $stmt->fetchColumn();
}
    public function getPaged($start, $limit) {
    $sql = "SELECT * FROM sanpham ORDER BY MaSanPham DESC LIMIT :start, :limit";
    $stmt = $this->pdo->prepare($sql);

    $stmt->bindValue(":start", $start, PDO::PARAM_INT);
    $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);

    $stmt->execute();
    return $stmt->fetchAll();
}


    // Xóa sản phẩm
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM sanpham WHERE MaSanPham = ?");
        return $stmt->execute([$id]);
    }
}
