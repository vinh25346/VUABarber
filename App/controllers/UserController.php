<?php
require_once __DIR__ . '/../models/UserModel.php';

class UserController {
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new UserModel($pdo);
    }

    public function getProfile() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        header('Content-Type: application/json');

        if (!isset($_SESSION['user'])) {
            echo json_encode(['status' => 'error', 'message' => 'Chưa đăng nhập']);
            exit;
        }

        $id = $_SESSION['user']['id'];
        $data = $this->userModel->getProfileFromThongTinKhachHang($id);

        if ($data) {
            echo json_encode(['status' => 'success', 'data' => $data]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy thông tin khách hàng']);
        }
        exit;
    }

    public function updateProfile() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        header('Content-Type: application/json');

        if (!isset($_SESSION['user'])) {
            echo json_encode(['status' => 'error', 'message' => 'Chưa đăng nhập']);
            exit;
        }

        $id = $_SESSION['user']['id'];
        $data = [
            'HoTen' => $_POST['HoTen'] ?? '',
            'Email' => $_POST['Email'] ?? '',
            'SoDienThoai' => $_POST['SoDienThoai'] ?? '',
            'GioiTinh' => $_POST['GioiTinh'] ?? '',
            'NgaySinh' => $_POST['NgaySinh'] ?? null,
            'DiaChi' => $_POST['DiaChi'] ?? ''
        ];

        $ok = $this->userModel->updateProfile($id, $data);

        echo json_encode([
            'status' => $ok ? 'success' : 'error',
            'message' => $ok ? 'Cập nhật thông tin thành công!' : 'Không thể cập nhật thông tin.'
        ]);
        exit;
    }

    public function changePassword() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        header('Content-Type: application/json');

        if (!isset($_SESSION['user'])) {
            echo json_encode(['status' => 'error', 'message' => 'Chưa đăng nhập']);
            exit;
        }

        $id = $_SESSION['user']['id'];
        $matKhauCu = $_POST['MatKhauCu'] ?? '';
        $matKhauMoi = $_POST['MatKhauMoi'] ?? '';

        $user = $this->userModel->getUserById($id);
        if (!$user) {
            echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy người dùng!']);
            exit;
        }

        if ($user['MatKhau'] !== $matKhauCu) {
            echo json_encode(['status' => 'error', 'message' => 'Mật khẩu cũ không đúng!']);
            exit;
        }

        $ok = $this->userModel->updatePassword($id, $matKhauMoi);

        echo json_encode([
            'status' => $ok ? 'success' : 'error',
            'message' => $ok ? 'Đổi mật khẩu thành công!' : 'Không thể cập nhật mật khẩu.'
        ]);
        exit;
    }
}
