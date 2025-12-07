<?php
require_once __DIR__ . "/../models/OrderModel.php";

class OrderController {

    public function index() {
        $pdo = getPDO();
        $model = new OrderModel($pdo);

        // ===== THÊM PHÂN TRANG =====
        $limit = 10;  // số đơn hàng trên 1 trang
        $page  = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        if ($page < 1) $page = 1;

        $offset = ($page - 1) * $limit;

        // Lấy dữ liệu theo phân trang
        $orders = $model->getPaginated($limit, $offset);

        // Tổng số trang
        $totalOrders = $model->countAll();
        $totalPages  = ceil($totalOrders / $limit);
        // ===== HẾT PHÂN TRANG =====

        // không thay đổi gì nữa
        $viewFile = __DIR__ . "/../views/orders_list.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function detail() {
        $pdo = getPDO();
        $model = new OrderModel($pdo);

        $id = $_GET['id'];
        $order = $model->getById($id);
        $details = $model->getDetail($id);

        $viewFile = __DIR__ . "/../views/orders_detail.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function cancel() {
        $pdo = getPDO();
        $model = new OrderModel($pdo);

        $model->cancel($_GET['id']);

        header("Location: index.php?page=orders");
    }
}
