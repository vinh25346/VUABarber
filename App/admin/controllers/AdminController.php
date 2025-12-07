<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../models/AdminModel.php";
require_once __DIR__ . "/../models/DashboardModel.php";

class AdminController {

    public function loginPage() {
        include __DIR__ . "/../views/login.php";
    }

    public function checkLogin() {
        $pdo = getPDO();
        $model = new AdminModel($pdo);

        $admin = $model->checkLogin($_POST['username'], $_POST['password']);

        if ($admin) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['fullname'];
            header("Location: index.php?page=dashboard");
            exit;
        }

        header("Location: index.php?page=login&error=1");
        exit;
    }

    public function dashboard() {

        $pdo = getPDO();
        $dash = new DashboardModel($pdo);

        $stats = [
            "todayAppointments" => $dash->countTodayAppointments(),
            "customers"         => $dash->countCustomers(),
            "orders"            => $dash->countOrders(),
            "products"          => $dash->countProducts()
        ];
        $viewFile = __DIR__ . "/../views/dashboard.php";

        include __DIR__ . "/../views/layout.php";
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}

