<?php
session_start();

require_once __DIR__ . "/controllers/AdminController.php";
$controller = new AdminController();

$page = $_GET['page'] ?? "login";



if ($page === "login") {
    $controller->loginPage();
    exit;
}

if ($page === "check_login") {
    $controller->checkLogin();
    exit;
}

if ($page === "logout") {
    $controller->logout();
    exit;
}

// ================================
//  LAYOUT + ROUTER
// ================================
switch ($page) {

    case "dashboard":
        $controller->dashboard();
        break;

    // -----------------------------
    //       CRUD SẢN PHẨM
    // -----------------------------
    case "products":
    case "product_add":
    case "product_store":
    case "product_edit":
    case "product_update":
    case "product_delete":

        require_once "controllers/ProductController.php";
        $pc = new ProductController();

        if ($page === "products")       $pc->index();
        if ($page === "product_add")    $pc->create();
        if ($page === "product_store")  $pc->store();
        if ($page === "product_edit")   $pc->edit();
        if ($page === "product_update") $pc->update();
        if ($page === "product_delete") $pc->delete();
        break;

    case "appointments":
    case "appointment_confirm":
    case "appointment_cancel":
    case "appointment_detail":
    case "appointment_assign":

        require_once "controllers/AppointmentController.php";
        $ac = new AppointmentController();

        if ($page === "appointments")          $ac->index();
        if ($page === "appointment_confirm")   $ac->confirm();
        if ($page === "appointment_cancel")    $ac->cancel();
        if ($page === "appointment_detail")    $ac->detail();
        if ($page === "appointment_assign")    $ac->assign();
        break;
    
    case "orders":
    require_once "controllers/OrderController.php";
    $oc = new OrderController();
    $oc->index();
    break;

    case "order_detail":
        require_once "controllers/OrderController.php";
        $oc = new OrderController();
        $oc->detail();
        break;

    case "order_cancel":
        require_once "controllers/OrderController.php";
        $oc = new OrderController();
        $oc->cancel();
        break;

        case "dichvu":
        case "dichvu_add":
        case "dichvu_store":
        case "dichvu_edit":
        case "dichvu_update":
        case "dichvu_delete":
            require_once "controllers/DichVuController.php";
            $dv = new DichVuController();
            if ($page === "dichvu")         $dv->index();
            if ($page === "dichvu_add")     $dv->create();
            if ($page === "dichvu_store")   $dv->store();
            if ($page === "dichvu_edit")    $dv->edit();
            if ($page === "dichvu_update")  $dv->update();
            if ($page === "dichvu_delete")  $dv->delete();
            break;

        case "loaidichvu":
        case "loaidichvu_add":
        case "loaidichvu_store":
        case "loaidichvu_edit":
        case "loaidichvu_update":
        case "loaidichvu_delete":
            require_once "controllers/LoaiDichVuController.php";
            $ldv = new LoaiDichVuController();
            if ($page === "loaidichvu")         $ldv->index();
            if ($page === "loaidichvu_add")     $ldv->create();
            if ($page === "loaidichvu_store")   $ldv->store();
            if ($page === "loaidichvu_edit")    $ldv->edit();
            if ($page === "loaidichvu_update")  $ldv->update();
            if ($page === "loaidichvu_delete")  $ldv->delete();
            break;

        case "nhanvien":
        case "nhanvien_add":
        case "nhanvien_store":
        case "nhanvien_edit":
        case "nhanvien_update":
        case "nhanvien_delete":
            require_once "controllers/NhanVienController.php";
            $nv = new NhanVienController();
            if ($page === "nhanvien")         $nv->index();
            if ($page === "nhanvien_add")     $nv->create();
            if ($page === "nhanvien_store")   $nv->store();
            if ($page === "nhanvien_edit")    $nv->edit();
            if ($page === "nhanvien_update")  $nv->update();
            if ($page === "nhanvien_delete")  $nv->delete();
            break;

        case "khachhang":
        case "khachhang_block":
        case "khachhang_unblock":
            require_once "controllers/KhachHangController.php";
            $kh = new KhachHangController();
            if ($page === "khachhang")         $kh->index();
            if ($page === "khachhang_block")   $kh->block();
            if ($page === "khachhang_unblock") $kh->unblock();
            break;
        
        case "tintuc":
        case "tintuc_add":
        case "tintuc_store":
        case "tintuc_edit":
        case "tintuc_update":
        case "tintuc_delete":
            require_once "controllers/TinTucController.php";
            $tt = new TinTucController();
            if ($page === "tintuc")         $tt->index();
            if ($page === "tintuc_add")     $tt->create();
            if ($page === "tintuc_store")   $tt->store();
            if ($page === "tintuc_edit")    $tt->edit();
            if ($page === "tintuc_update")  $tt->update();
            if ($page === "tintuc_delete")  $tt->delete();
            break;
        
        case "baocao_doanhthu":
    require_once "controllers/BaoCaoController.php";
    $bc = new BaoCaoController();
    $bc->index();
    break;                                                                                          


    default:
        $controller->dashboard();
        break;
}
