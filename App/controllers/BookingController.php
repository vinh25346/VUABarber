<?php
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dotenv\Dotenv;

class BookingController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;

        $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
        $dotenv->safeLoad();
    }

    //Đặt lịch mới
    public function create() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user'])) {
            echo "<script>alert('Bạn cần đăng nhập trước khi đặt lịch!');
                  window.location.href='index.php?controller=auth';</script>";
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo "<script>alert('Phương thức gửi không hợp lệ!'); history.back();</script>";
            exit;
        }

        $maNguoiDung  = $_SESSION['user']['id'];
        $hoTen        = trim($_POST['HoTen'] ?? '');
        $soDienThoai  = trim($_POST['SoDienThoai'] ?? '');
        $ngayGioHen   = $_POST['NgayGioHen'] ?? '';
        $ghiChu       = trim($_POST['GhiChu'] ?? '');
        $maDichVuList = $_POST['MaDichVu'] ?? [];

        if (!$hoTen || !$soDienThoai || !$ngayGioHen || empty($maDichVuList)) {
            echo "<script>alert('Vui lòng nhập đủ thông tin & chọn ít nhất 1 dịch vụ!');
                  history.back();</script>";
            exit;
        }

        $model = new BookingModel($this->pdo);
        $ok = $model->create($maNguoiDung, $hoTen, $soDienThoai, $maDichVuList, $ngayGioHen, $ghiChu);

        if ($ok) {
            $this->sendBookingEmail($hoTen, $soDienThoai, $ngayGioHen, $maDichVuList, $ghiChu);
            echo "<script>alert('Đặt lịch thành công! Email thông báo đã được gửi.');
                  window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('❌Lỗi khi lưu lịch hẹn!'); history.back();</script>";
        }
        exit;
    }

    //Gửi email khi đặt lịch
    private function sendBookingEmail($hoTen, $soDienThoai, $ngayGioHen, $maDichVuList, $ghiChu) {
        try {
            $ids = array_map('intval', $maDichVuList);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $this->pdo->prepare("SELECT TenDichVu, Gia FROM dichvu WHERE MaDichVu IN ($placeholders)");
            $stmt->execute($ids);
            $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $tongTien = 0;
            $rows = '';
            foreach ($services as $sv) {
                $tongTien += $sv['Gia'];
                $rows .= "<tr><td>{$sv['TenDichVu']}</td><td style='text-align:right;'>"
                    . number_format($sv['Gia'], 0, ',', '.') . " ₫</td></tr>";
            }

            $tongTienFmt = number_format($tongTien, 0, ',', '.') . " ₫";
            $ngayFmt = date('d/m/Y H:i', strtotime($ngayGioHen));

            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = $_ENV['MAIL_HOST'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['MAIL_USERNAME'];
            $mail->Password   = $_ENV['MAIL_PASSWORD'];
            $mail->SMTPSecure = $_ENV['MAIL_ENCRYPTION'];
            $mail->Port       = $_ENV['MAIL_PORT'];
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            $mail->setFrom($_ENV['MAIL_USERNAME'], 'VUABarber');
            $mail->addAddress($_ENV['MAIL_TO']);
            $mail->isHTML(true);
            $mail->Subject = '💈 LỊCH HẸN MỚI tại VUABarber';

            $mail->Body = "
                <h3 style='color:#0d6efd;'>💈 LỊCH HẸN MỚI</h3>
                <p><b>Khách hàng:</b> {$hoTen}</p>
                <p><b>SĐT:</b> {$soDienThoai}</p>
                <p><b>Thời gian:</b> {$ngayFmt}</p>
                <p><b>Ghi chú:</b> " . ($ghiChu ?: '(Không có)') . "</p>
                <table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse;width:100%;margin-top:10px;'>
                    <thead><tr><th>Dịch vụ</th><th>Giá</th></tr></thead>
                    <tbody>{$rows}</tbody>
                    <tfoot><tr><td align='right'><b>Tổng:</b></td>
                    <td align='right'><b style='color:#198754;'>{$tongTienFmt}</b></td></tr></tfoot>
                </table>
                <p style='font-size:12px;color:#777;'>Email tự động từ hệ thống VUABarber.</p>
            ";
            $mail->AltBody = "Khách hàng: {$hoTen}\nSĐT: {$soDienThoai}\nThời gian: {$ngayFmt}\nTổng: {$tongTienFmt}";
            $mail->send();
        } catch (Exception $e) {
            error_log("Email error: " . $e->getMessage());
        }
    }

    //Xem chi tiết lịch hẹn
    public function getDetail() {
        header('Content-Type: application/json');
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu mã lịch hẹn!']);
            exit;
        }

        $stmt = $this->pdo->prepare("
            SELECT lh.HoTen, lh.SoDienThoai, lh.NgayGioHen, lh.GhiChu, ct.MaDichVu, dv.TenDichVu, ct.DonGia 
            FROM lichhen lh
            JOIN lichhen_chitiet ct ON lh.MaLichHen = ct.MaLichHen
            JOIN dichvu dv ON ct.MaDichVu = dv.MaDichVu
            WHERE lh.MaLichHen = ?
        ");
        $stmt->execute([$id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($rows) echo json_encode(['status' => 'success', 'data' => $rows]);
        else echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy lịch hẹn!']);
        exit;
    }

    //Cập nhật lịch hẹn
    public function update() {
        header('Content-Type: application/json');
        $id = $_POST['MaLichHen'] ?? 0;
        $ngay = $_POST['NgayGioHen'] ?? '';
        $ghichu = $_POST['GhiChu'] ?? '';
        $maDichVuList = $_POST['MaDichVu'] ?? [];
        $tongTien = $_POST['TongTien'] ?? 0;

        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu mã lịch hẹn!']);
            exit;
        }

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("UPDATE lichhen SET NgayGioHen=?, GhiChu=?, TongTien=? WHERE MaLichHen=?");
            $stmt->execute([$ngay, $ghichu, $tongTien, $id]);

            $this->pdo->prepare("DELETE FROM lichhen_chitiet WHERE MaLichHen=?")->execute([$id]);

            if (!empty($maDichVuList)) {
                $stmtDV = $this->pdo->prepare("SELECT MaDichVu, Gia FROM dichvu WHERE MaDichVu IN (" . implode(',', array_fill(0, count($maDichVuList), '?')) . ")");
                $stmtDV->execute($maDichVuList);
                $dvs = $stmtDV->fetchAll(PDO::FETCH_ASSOC);

                $stmtCT = $this->pdo->prepare("INSERT INTO lichhen_chitiet (MaLichHen, MaDichVu, DonGia) VALUES (?, ?, ?)");
                foreach ($dvs as $dv) {
                    $stmtCT->execute([$id, $dv['MaDichVu'], $dv['Gia']]);
                }
            }

            $this->pdo->commit();
            echo json_encode(['status' => 'success', 'message' => 'Cập nhật lịch hẹn thành công!']);
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Update error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => '❌ Cập nhật thất bại!']);
        }
        exit;
    }

    //Xóa lịch hẹn hoàn toàn
    public function delete() {
        header('Content-Type: application/json');
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Thiếu mã lịch hẹn!']);
            exit;
        }

        try {
            $this->pdo->beginTransaction();
            $this->pdo->prepare("DELETE FROM lichhen_chitiet WHERE MaLichHen=?")->execute([$id]);
            $this->pdo->prepare("DELETE FROM lichhen WHERE MaLichHen=?")->execute([$id]);
            $this->pdo->commit();

            echo json_encode(['status' => 'success', 'message' => 'Lịch hẹn đã được xóa thành công!']);
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Delete error: " . $e->getMessage());
            echo json_encode(['status' => 'error', 'message' => '❌ Không thể xóa lịch hẹn!']);
        }
        exit;
    }

    //Lấy danh sách dịch vụ
    public function getServices() {
        header('Content-Type: application/json');
        $stmt = $this->pdo->query("SELECT MaDichVu, TenDichVu, Gia FROM dichvu WHERE TrangThai = 1");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $rows]);
        exit;
    }

    public function index() { echo 'Trang đặt lịch'; }
    public function success() { include __DIR__.'/../views/home/datlich_success.php'; }
    public function fail() { include __DIR__.'/../views/home/datlich_fail.php'; }
}
