<?php
class TinTucModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllPaginated($limit, $offset) {
        $stmt = $this->pdo->prepare("SELECT * FROM tintuc ORDER BY NgayDang DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll() {
        return $this->pdo->query("SELECT COUNT(*) FROM tintuc")->fetchColumn();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM tintuc WHERE MaTinTuc = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data) {
        $stmt = $this->pdo->prepare("INSERT INTO tintuc (TieuDe, NoiDung, HinhAnh, NgayDang) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$data['TieuDe'], $data['NoiDung'], $data['HinhAnh'], $data['NgayDang']]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE tintuc SET TieuDe = ?, NoiDung = ?, HinhAnh = ? WHERE MaTinTuc = ?");
        return $stmt->execute([$data['TieuDe'], $data['NoiDung'], $data['HinhAnh'], $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tintuc WHERE MaTinTuc = ?");
        return $stmt->execute([$id]);
    }
}
