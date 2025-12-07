<?php
require_once __DIR__ . "/../models/KhachHangModel.php";

class KhachHangController {

    public function index() {
        $pdo = getPDO();
        $model = new KhachHangModel($pdo);

        $limit = 5;
        $page  = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
        $offset = ($page - 1) * $limit;

        $customers = $model->getAllPaginated($limit, $offset);
        $totalCustomers = $model->countAll();
        $totalPages = ceil($totalCustomers / $limit);

        $viewFile = __DIR__ . "/../views/khachhang_list.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function block() {
        $pdo = getPDO();
        $model = new KhachHangModel($pdo);

        $id = $_GET['id'];
        $model->updateStatus($id, 'BiChan');
        header("Location: index.php?page=khachhang");
    }

    public function unblock() {
        $pdo = getPDO();
        $model = new KhachHangModel($pdo);

        $id = $_GET['id'];
        $model->updateStatus($id, 'HoatDong');
        header("Location: index.php?page=khachhang");
    }
}
