<?php
require_once __DIR__ . "/../models/AppointmentModel.php";
require_once __DIR__ . "/../models/LichLamViecModel.php";
require_once __DIR__ . "/../config.php";

class AppointmentController {

    public function index() {
        $pdo = getPDO();
        $model = new AppointmentModel($pdo);

        $appointments = $model->getAll();

        // Lấy danh sách nhân viên để hiển thị trong dropdown phân công
        $staffs = $pdo->query("SELECT MaNhanVien, HoTen, ChucVu 
                               FROM thongtinnhanvien 
                               WHERE TrangThai = 'DangLam'")
                      ->fetchAll(PDO::FETCH_ASSOC);

        $viewFile = __DIR__ . "/../views/appointments_list.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function confirm() {
        $pdo = getPDO();
        $model = new AppointmentModel($pdo);
        $model->updateStatus($_GET['id'], "DaXacNhan");
        header("Location: index.php?page=appointments");
    }

    public function cancel() {
        $pdo = getPDO();
        $model = new AppointmentModel($pdo);
        $model->updateStatus($_GET['id'], "DaHuy");
        header("Location: index.php?page=appointments");
    }

    public function detail() {
        $pdo = getPDO();
        $model = new AppointmentModel($pdo);
        $appointment = $model->getById($_GET['id']);
        $details = $model->getDetail($_GET['id']);

        $viewFile = __DIR__ . "/../views/appointments_detail.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function assign() {
    $pdo = getPDO();
    $model = new AppointmentModel($pdo);
    $lichlam = new LichLamViecModel($pdo);

    if (!isset($_POST['MaLichHen']) || !isset($_POST['MaNhanVien'])) {
        echo "<script>alert('Thiếu dữ liệu phân công!');</script>";
        return;
    }

    $maLichHen = $_POST['MaLichHen'];
    $maNhanVien = $_POST['MaNhanVien'];
    $stmt = $pdo->prepare("UPDATE lichhen SET MaNhanVien = ? WHERE MaLichHen = ?");
    $stmt->execute([$maNhanVien, $maLichHen]);
    $info = $model->getById($maLichHen);
    if ($info && $maNhanVien) {
        $lichlam->insert([
            'MaNhanVien' => $maNhanVien,
            'NgayLam' => date('Y-m-d', strtotime($info['NgayGioHen'])),
            'CaLam' => $this->getCaLam($info['NgayGioHen']),
            'TrangThai' => 'Đang làm',
            'MaLichHen' => $maLichHen,
            'GhiChu' => 'Phân công từ lịch hẹn #' . $maLichHen
        ]);
    }
    $appointments = $model->getAll();
    $staffs = $pdo->query("SELECT MaNhanVien, HoTen, ChucVu 
                           FROM thongtinnhanvien 
                           WHERE TrangThai = 'DangLam'")
                  ->fetchAll(PDO::FETCH_ASSOC);

    echo "<script>alert('Phân công nhân viên thành công!');</script>";
    $viewFile = __DIR__ . "/../views/appointments_list.php";
    include __DIR__ . "/../views/layout.php";
}


    private function getCaLam($datetime) {
        $hour = (int) date('H', strtotime($datetime));
        if ($hour >= 6 && $hour < 12) return 'Sáng';
        if ($hour >= 12 && $hour < 18) return 'Chiều';
        return 'Tối';
    }
}
