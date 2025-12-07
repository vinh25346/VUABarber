<?php
class BookingModel {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function create($maNguoiDung, $hoTen, $soDienThoai, array $maDichVuList, $ngayGioHen, $ghiChu) {
        if (empty($maDichVuList)) return false;

        try {
            $placeholders = implode(',', array_fill(0, count($maDichVuList), '?'));
            $stmt = $this->pdo->prepare("SELECT MaDichVu, Gia FROM dichvu WHERE MaDichVu IN ($placeholders)");
            $stmt->execute($maDichVuList);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!$rows) return false;

            $giaTheoDV = [];
            $tongTien = 0;
            foreach ($rows as $r) {
                $giaTheoDV[(int)$r['MaDichVu']] = (float)$r['Gia'];
                $tongTien += (float)$r['Gia'];
            }

            $this->pdo->beginTransaction();

            $sqlLH = "INSERT INTO lichhen (MaNguoiDung, MaNhanVien, HoTen, SoDienThoai, NgayGioHen, TrangThai, TongTien, GhiChu)
                      VALUES (?, NULL, ?, ?, ?, 'ChoXacNhan', ?, ?)";
            $stmtLH = $this->pdo->prepare($sqlLH);
            $stmtLH->execute([$maNguoiDung, $hoTen, $soDienThoai, $ngayGioHen, $tongTien, $ghiChu]);

            $maLichHen = (int)$this->pdo->lastInsertId();

            $sqlCT = "INSERT INTO lichhen_chitiet (MaLichHen, MaDichVu, DonGia) VALUES (?, ?, ?)";
            $stmtCT = $this->pdo->prepare($sqlCT);

            foreach ($maDichVuList as $maDV) {
                $donGia = $giaTheoDV[(int)$maDV] ?? 0;
                $stmtCT->execute([$maLichHen, $maDV, $donGia]);
            }

            $this->pdo->commit();
            return true;

        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log("BookingModel error: ".$e->getMessage());
            return false;
        }
    }
}
