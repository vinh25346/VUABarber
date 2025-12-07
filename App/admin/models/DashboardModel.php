<?php

class DashboardModel {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // 1. Lịch hẹn hôm nay
    public function countTodayAppointments() {
        $sql = "SELECT COUNT(*) as total FROM lichhen 
                WHERE DATE(NgayGioHen) = CURDATE()";
        return $this->pdo->query($sql)->fetch()['total'];
    }

    // 2. Tổng khách hàng
    public function countCustomers() {
        $sql = "SELECT COUNT(*) as total FROM nguoidung";
        return $this->pdo->query($sql)->fetch()['total'];
    }

    // 3. Đơn hàng
    public function countOrders() {
    $stmt = $this->pdo->query("SELECT COUNT(*) FROM donhang");
    return $stmt->fetchColumn();
    }


    // 4. Sản phẩm
    public function countProducts() {
        $sql = "SELECT COUNT(*) as total FROM sanpham";
        return $this->pdo->query($sql)->fetch()['total'];
    }
}
