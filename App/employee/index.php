<?php
require_once __DIR__ . "/config/config.php";
require_once __DIR__ . "/controllers/EmployeeController.php";

$controller = new EmployeeController();
$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'login':
        $controller->loginPage();
        break;

    case 'check_login':
        $controller->checkLogin();
        break;

    case 'dashboard':
        $controller->dashboard();
        break;

    case 'thongtin':
        $controller->thongtin();
        break;

    case 'lichlamviec':
        $controller->lichlamviec();
        break;
    case "edit_thongtin":
        $controller->editThongTin();
        break;

    case "update_thongtin":
        $controller->updateThongTin();
        break;
    case "lichhen":
        $controller->lichhen();
        break;

    case "hoan_thanh_lichhen":
        $controller->hoanThanhLichHen();
        break;

    case 'logout':
        $controller->logout();
        break;

    default:
        $controller->loginPage();
        break;
}
