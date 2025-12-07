<?php
class UserModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    //ĐĂNG KÝ NGƯỜI DÙNG MỚI
    public function register($hoTen, $tenDangNhap, $email, $matKhau) {
        $stmt = $this->pdo->prepare("SELECT * FROM nguoidung WHERE TenDangNhap = ? OR Email = ?");
        $stmt->execute([$tenDangNhap, $email]);
        if ($stmt->rowCount() > 0) {
            return "Tên đăng nhập hoặc email đã được sử dụng!";
        }
        $sql = "INSERT INTO nguoidung (TenDangNhap, MatKhau, HoTen, Email, VaiTro, NgayTao)
                VALUES (?, ?, ?, ?, 'KhachHang', NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$tenDangNhap, $matKhau, $hoTen, $email]);

        return true;
    }

    //ĐĂNG NHẬP
    public function login($taiKhoan, $matKhau) {
        $sql = "SELECT * FROM nguoidung WHERE Email = ? OR TenDangNhap = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$taiKhoan, $taiKhoan]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $matKhau === $user['MatKhau']) {
            return $user;
        }
        return false;
    }

    //TÌM NGƯỜI DÙNG THEO EMAIL
    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM nguoidung WHERE Email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //LẤY THÔNG TIN TỪ BẢNG THONGTINKHACHHANG
    public function getProfileFromThongTinKhachHang($id) {
        $sql = "SELECT MaNguoiDung, HoTen, Email, SoDienThoai, GioiTinh, NgaySinh, DiaChi, NgayTao
                FROM thongtinkhachhang
                WHERE MaNguoiDung = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    //CẬP NHẬT THÔNG TIN KHÁCH HÀNG
    public function updateProfile($id, $data) {
        $sql = "UPDATE thongtinkhachhang 
                SET HoTen = :HoTen, Email = :Email, SoDienThoai = :SoDienThoai,
                    GioiTinh = :GioiTinh, NgaySinh = :NgaySinh, DiaChi = :DiaChi, NgayCapNhat = NOW()
                WHERE MaNguoiDung = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':HoTen' => $data['HoTen'],
            ':Email' => $data['Email'],
            ':SoDienThoai' => $data['SoDienThoai'],
            ':GioiTinh' => $data['GioiTinh'],
            ':NgaySinh' => $data['NgaySinh'],
            ':DiaChi' => $data['DiaChi'],
            ':id' => $id
        ]);
    }

    //LẤY NGƯỜI DÙNG THEO ID
    public function getUserById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM nguoidung WHERE MaNguoiDung = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CẬP NHẬT MẬT KHẨU
    public function updatePassword($id, $newPass) {
        $stmt = $this->pdo->prepare("UPDATE nguoidung SET MatKhau = ? WHERE MaNguoiDung = ?");
        return $stmt->execute([$newPass, $id]);
    }

    //ĐỔI MẬT KHẨU
    public function changePassword($id, $oldPass, $newPass) {
        $user = $this->getUserById($id);

        if (!$user) {
            return "Không tìm thấy người dùng!";
        }

        if ($user['MatKhau'] !== $oldPass) {
            return "Mật khẩu hiện tại không đúng!";
        }

        $this->updatePassword($id, $newPass);
        return true;
    }
}
?>
