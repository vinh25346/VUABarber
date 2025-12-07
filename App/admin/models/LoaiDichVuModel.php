<?php
class LoaiDichVuModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM loaidichvu ORDER BY MaLoai DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM loaidichvu WHERE MaLoai = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data) {
        $sql = "INSERT INTO loaidichvu (TenLoai, MoTa) VALUES (:TenLoai, :MoTa)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $sql = "UPDATE loaidichvu SET TenLoai = :TenLoai, MoTa = :MoTa WHERE MaLoai = :MaLoai";
        $stmt = $this->pdo->prepare($sql);
        $data['MaLoai'] = $id;
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM loaidichvu WHERE MaLoai = ?");
        return $stmt->execute([$id]);
    }
}
