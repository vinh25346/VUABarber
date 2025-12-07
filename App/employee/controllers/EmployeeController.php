<?php
require_once __DIR__ . "/../models/EmployeeModel.php";

class EmployeeController {
    private $model;

    public function __construct() {
        $pdo = getPDO();
        $this->model = new EmployeeModel($pdo);
    }

    public function loginPage() {
        include __DIR__ . "/../views/login.php";
    }

    public function checkLogin() {
        $email = trim($_POST['email']);
        $matkhau = trim($_POST['matkhau']);

        $nhanvien = $this->model->checkLogin($email, $matkhau);

        if ($nhanvien) {
            $_SESSION['employee'] = $nhanvien;
            header("Location: index.php?page=dashboard");
            exit;
        } else {
            echo "<script>
                alert('❌ Email hoặc mật khẩu không đúng!');
                window.location='index.php?page=login';
            </script>";
            exit;
        }
    }

    public function dashboard() {
        $viewFile = __DIR__ . "/../views/dashboard.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function thongtin() {
        if (!isset($_SESSION['employee'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $nv = $this->model->getById($_SESSION['employee']['MaNhanVien']);
        $viewFile = __DIR__ . "/../views/thongtin.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function lichlamviec() {
        if (!isset($_SESSION['employee'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $lich = $this->model->getLichLam($_SESSION['employee']['MaNhanVien']);
        $viewFile = __DIR__ . "/../views/lichlamviec.php";
        include __DIR__ . "/../views/layout.php";
    }
    public function editThongTin() {
    if (!isset($_SESSION['employee'])) {
        header("Location: index.php?page=login");
        exit;
    }

    $nv = $this->model->getById($_SESSION['employee']['MaNhanVien']);
    $viewFile = __DIR__ . "/../views/thongtin_edit.php";
    include __DIR__ . "/../views/layout.php";
}

public function updateThongTin() {
    if (!isset($_SESSION['employee'])) {
        header("Location: index.php?page=login");
        exit;
    }

    $id = $_SESSION['employee']['MaNhanVien'];

    $data = [
        'HoTen' => $_POST['HoTen'],
        'Email' => $_POST['Email'],
        'SoDienThoai' => $_POST['SoDienThoai'],
        'DiaChi' => $_POST['DiaChi'],
        'GioiTinh' => $_POST['GioiTinh'],
        'NgaySinh' => $_POST['NgaySinh']
    ];

    $this->model->updateThongTin($id, $data);

    echo "<script>
        alert('✅ Cập nhật thông tin cá nhân thành công!');
        window.location='index.php?page=thongtin';
    </script>";
    exit;
}
    public function lichhen() {
    if (!isset($_SESSION['employee'])) {
        header("Location: index.php?page=login");
        exit;
    }

    $lichhen = $this->model->getLichHenByNhanVien($_SESSION['employee']['MaNhanVien']);
    $viewFile = __DIR__ . "/../views/lichhen.php";
    include __DIR__ . "/../views/layout.php";
}

public function hoanThanhLichHen() {
    if (!isset($_SESSION['employee'])) {
        header("Location: index.php?page=login");
        exit;
    }

    if (isset($_GET['id'])) {
        $this->model->hoanThanhLichHen($_GET['id']);
        echo "<script>
            alert('✅ Lịch hẹn đã được đánh dấu hoàn thành!');
            window.location='index.php?page=lichhen';
        </script>";
        exit;
    }
}

    public function logout() {
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}
?>
