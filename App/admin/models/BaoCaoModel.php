<?php
class BaoCaoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function tongDoanhThuDonHang() {
        $sql = "SELECT SUM(TongTien) AS tong FROM donhang WHERE TrangThai = 'DaThanhToan'";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchColumn() ?? 0;
    }

    public function tongDoanhThuLichHen() {
        $sql = "SELECT SUM(TongTien) AS tong FROM lichhen WHERE TrangThai = 'HoanThanh'";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchColumn() ?? 0;
    }

    public function doanhThuTheoNgay() {
        $sql = "
            SELECT DATE(NgayDat) AS Ngay, SUM(TongTien) AS DoanhThu
            FROM donhang
            WHERE TrangThai = 'DaThanhToan'
            GROUP BY DATE(NgayDat)
            UNION ALL
            SELECT DATE(NgayGioHen) AS Ngay, SUM(TongTien) AS DoanhThu
            FROM lichhen
            WHERE TrangThai = 'HoanThanh'
            GROUP BY DATE(NgayGioHen)
            ORDER BY Ngay ASC
        ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
