<?php
session_start();
require_once __DIR__ . "/App/config/config.php";

$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? 'index';

switch ($controller) {

    // ============================================
    // 🟢 AUTH CONTROLLER (ĐĂNG NHẬP, ĐĂNG KÝ, OAUTH)
    // ============================================
    case 'auth':
        require_once __DIR__ . "/App/controllers/AuthController.php";
        $auth = new AuthController($pdo);

        switch ($action) {
            case 'register':
                $auth->register();
                break;

            case 'login':
                $auth->login();
                break;

            case 'logout':
                $auth->logout();
                break;

            // ✅ Google OAuth
            case 'googleLogin':
                $auth->googleLogin();
                break;

            case 'googleCallback':
                $auth->googleCallback();
                break;

            // ✅ Facebook OAuth
            case 'facebookLogin':
                require_once __DIR__ . "/App/config/facebook_config.php";
                header("Location: " . $facebookLoginUrl);
                exit;

            case 'facebookCallback':
                $auth->facebookCallback();
                break;
            
            case 'sendResetCode':
                $auth->sendResetCode();
                break;
            case 'verifyResetCode':
                $auth->verifyResetCode();
                break;
            case 'resetPassword':
                $auth->resetPassword();
                break;


            default:
                $auth->index();
                break;
        }
        break;

    // ============================================
    // 🟠 BOOKING CONTROLLER (ĐẶT LỊCH)
    // ============================================
    case 'booking':
        require_once __DIR__ . "/App/controllers/BookingController.php";
        $booking = new BookingController($pdo);

        switch ($action) {
            case 'create':           // Xử lý form POST từ popup
                $booking->create();
                break;
            
            case 'getDetail':
                $booking->getDetail();
                break;
            
            case 'getServices':       // ✅ thêm dòng này
                $booking->getServices();
                break;

            case 'update':
            $booking->update();
            break;

            case 'delete':
            $booking->delete();
            break;

            case 'success':
                $booking->success();
                break;

            case 'fail':
                $booking->fail();
                break;

            default: 
                $booking->index();
                break;
        }
        break;
    case 'order':
        require_once __DIR__ . "/App/controllers/order_controller.php";
        $order = new OrderController();

        switch ($action) {
            case 'getDetail':    // Xem chi tiết đơn hàng
                $order->getDetail();
                break;

            case 'update':       // Cập nhật đơn hàng
                $order->update();
                break;

            case 'cancel':       // Hủy đơn hàng
                $order->cancel();
                break;

            default:
                echo json_encode(['status' => 'error', 'message' => 'Hành động không hợp lệ!']);
                break;
        }
        break;
    
    case 'user':
    require_once __DIR__ . "/App/controllers/UserController.php";
    $userController = new UserController($pdo);

    switch ($action) {
        case 'getProfile':
            $userController->getProfile();
            break;

        case 'updateProfile':
            $userController->updateProfile();
            break;

        case 'changePassword': // ✅ THÊM DÒNG NÀY
            $userController->changePassword();
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Hành động không hợp lệ']);
            break;
    }
    break;


    default:
        echo "❌ Không tìm thấy controller!";
        break;
}
