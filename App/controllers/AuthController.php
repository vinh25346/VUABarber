<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new UserModel($pdo);
    }

    //HIỂN THỊ FORM
    public function index() {
        require __DIR__ . '/../views/layouts/login.php';
    }

    //ĐĂNG KÝ
    public function register() {
        header('Content-Type: application/json');

        $hoTen = trim($_POST['hoTen']);
        $tenDangNhap = trim($_POST['tenDangNhap']);
        $email = trim($_POST['email']);
        $matKhau = $_POST['matKhau'];

        $result = $this->userModel->register($hoTen, $tenDangNhap, $email, $matKhau);

        if ($result === true) {
            echo json_encode(['status' => 'success', 'message' => 'Đăng ký thành công! Vui lòng đăng nhập.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => $result]);
        }
        exit;
    }

    //ĐĂNG NHẬP
public function login() {
    header('Content-Type: application/json');

    $taiKhoan = trim($_POST['taiKhoan']);
    $matKhau = $_POST['matKhau'];

    $user = $this->userModel->login($taiKhoan, $matKhau);

    if ($user) {
        if (isset($user['TrangThai']) && $user['TrangThai'] === 'BiChan') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Tài khoản của bạn đã bị chặn! Vui lòng liên hệ quản trị viên để được hỗ trợ.'
            ]);
            exit;
        }

        $_SESSION['user'] = [
            'id' => $user['MaNguoiDung'],
            'ten' => $user['HoTen'],
            'vai_tro' => $user['VaiTro']
        ];

        echo json_encode(['status' => 'success', 'message' => 'Đăng nhập thành công!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Tên đăng nhập/email hoặc mật khẩu không đúng!']);
    }
    exit;
}


    //ĐĂNG XUẤT
    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }

    //ĐĂNG NHẬP GOOGLE
    public function googleLogin() {
        require_once __DIR__ . '/../config/google_config.php';
        header('Location: ' . $googleClient->createAuthUrl());
        exit;
    }

    public function googleCallback() {
        require_once __DIR__ . '/../config/google_config.php';

        if (!isset($_GET['code'])) {
            $_SESSION['error'] = "Không có mã xác thực từ Google!";
            header("Location: index.php?controller=auth");
            exit;
        }

        $token = $googleClient->fetchAccessTokenWithAuthCode($_GET['code']);
        if (isset($token['error'])) {
            $_SESSION['error'] = "Đăng nhập Google thất bại!";
            header("Location: index.php?controller=auth");
            exit;
        }

        $googleClient->setAccessToken($token['access_token']);
        $googleService = new \Google\Service\Oauth2($googleClient);
        $googleUser = $googleService->userinfo->get();

        $email = $googleUser->email ?? null;
        $name = $googleUser->name ?? 'Người dùng';

        if (!$email) {
            $_SESSION['error'] = "Không lấy được email từ Google!";
            header("Location: index.php?controller=auth");
            exit;
        }

        // Kiểm tra người dùng
        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            $randPass = bin2hex(random_bytes(4));
            $this->userModel->register($name, $email, $email, $randPass);
            $user = $this->userModel->findByEmail($email);
        }

        $_SESSION['user'] = [
            'id' => $user['MaNguoiDung'],
            'ten' => $user['HoTen'],
            'vai_tro' => $user['VaiTro']
        ];
        
        header("Location: index.php");
        exit;
    }

    //ĐĂNG NHẬP FACEBOOK
    public function facebookLogin() {
        require_once __DIR__ . '/../config/facebook_config.php';
        header('Location: ' . $facebookLoginUrl);
        exit;
    }

    public function facebookCallback() {
        require_once __DIR__ . '/../config/facebook_config.php';

        try {
            $helper = $fb->getRedirectLoginHelper();
            $accessToken = $helper->getAccessToken();

            if (!isset($accessToken)) {
                $_SESSION['error'] = "Đăng nhập Facebook thất bại!";
                header("Location: index.php?controller=auth");
                exit;
            }

            $response = $fb->get('/me?fields=id,name,email', $accessToken);
            $fbUser = $response->getGraphUser();

            $email = isset($fbUser['email']) ? $fbUser['email'] : ($fbUser['id'] . '@facebookuser.com');
            $name = $fbUser['name'] ?? 'Người dùng Facebook';

            $user = $this->userModel->findByEmail($email);
            if (!$user) {
                $randPass = bin2hex(random_bytes(4));
                $this->userModel->register($name, $email, $email, $randPass);
                $user = $this->userModel->findByEmail($email);
            }

            $_SESSION['user'] = [
                'id' => $user['MaNguoiDung'],
                'ten' => $user['HoTen'],
                'vai_tro' => $user['VaiTro']
            ];

            header("Location: index.php");
            exit;

        } catch (Exception $e) {
            $_SESSION['error'] = 'Lỗi: ' . $e->getMessage();
            header("Location: index.php?controller=auth");
            exit;
        }
    }
    //GỬI MÃ XÁC THỰC
public function sendResetCode() {
    header('Content-Type: application/json');
    session_start();
    ob_clean();


    require __DIR__ . '/../../vendor/autoload.php';
    global $pdo;

    $email = $_POST['email'] ?? '';
    if (!$email) {
        echo json_encode(['status' => 'error', 'message' => 'Vui lòng nhập email']);
        return;
    }

    $stmt = $pdo->prepare("SELECT * FROM nguoidung WHERE Email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy tài khoản với email này']);
        return;
    }

    $otp = rand(100000, 999999);
    $_SESSION['reset_email'] = $email;
    $_SESSION['reset_otp'] = $otp;
    $_SESSION['otp_expire'] = time() + 300;

    $env = parse_ini_file(__DIR__ . '/../../.env');

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    $mail->CharSet = 'UTF-8';

    try {
        $mail->isSMTP();
        $mail->Host       = $env['MAIL_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $env['MAIL_USERNAME'];
        $mail->Password   = $env['MAIL_PASSWORD'];
        $mail->SMTPSecure = $env['MAIL_ENCRYPTION'];
        $mail->Port       = $env['MAIL_PORT'];

        $mail->setFrom($env['MAIL_USERNAME'], 'VUABarber');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = "Mã xác thực đặt lại mật khẩu";
        $mail->Body = "
            <h3>Xin chào!</h3>
            <p>Mã xác thực đặt lại mật khẩu của bạn là:</p>
            <h2 style='color:#007bff;'>$otp</h2>
            <p>Mã này có hiệu lực trong 5 phút.</p>";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Mã xác thực đã được gửi đến email của bạn!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => '❌ Lỗi gửi email: ' . $mail->ErrorInfo]);
    }
}

//XÁC THỰC MÃ OTP
public function verifyResetCode() {
    header('Content-Type: application/json');
    session_start();
    ob_clean();

    $otp = $_POST['otp'] ?? '';
    if (!$otp) {
        echo json_encode(['status' => 'error', 'message' => 'Vui lòng nhập mã xác thực']);
        return;
    }

    if (!isset($_SESSION['reset_otp']) || time() > $_SESSION['otp_expire']) {
        echo json_encode(['status' => 'error', 'message' => 'Mã xác thực đã hết hạn']);
        return;
    }

    if ($otp != $_SESSION['reset_otp']) {
        echo json_encode(['status' => 'error', 'message' => 'Mã xác thực không chính xác']);
        return;
    }

    echo json_encode(['status' => 'success', 'message' => 'Mã xác thực hợp lệ']);
}

// ====================== ĐẶT LẠI MẬT KHẨU ======================
public function resetPassword() {
    header('Content-Type: application/json');
    session_start();
    ob_clean();
    global $pdo;

    $newPass = $_POST['password'] ?? '';
    $email = $_SESSION['reset_email'] ?? '';

    if (!$email || !$newPass) {
        echo json_encode(['status' => 'error', 'message' => 'Thiếu dữ liệu']);
        return;
    }
    $stmt = $pdo->prepare("UPDATE nguoidung SET MatKhau = ? WHERE Email = ?");
    $ok = $stmt->execute([$newPass, $email]);

    if ($ok) {
        unset($_SESSION['reset_email'], $_SESSION['reset_otp'], $_SESSION['otp_expire']);
        echo json_encode(['status' => 'success', 'message' => 'Đổi mật khẩu thành công!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => '❌ Lỗi khi cập nhật mật khẩu']);
    }
}


}
