<!-- CỬA SỔ ĐĂNG NHẬP / ĐĂNG KÝ -->
<div id="authModal" class="auth-modal">
  <div class="auth-container" id="authContainer">

    <!-- Đăng ký -->
    <div class="form-container sign-up-container">
      <form id="registerForm">
        <h2 class="fw-bold mb-3 text-primary">Tạo tài khoản</h2>
        <p class="text-muted small mb-4">Tham gia cùng chúng tôi để trải nghiệm dịch vụ tuyệt vời</p>

        <!-- Đăng ký bằng MXH -->
        <div class="social-container mb-3">
          <a href="router.php?controller=auth&action=googleLogin"
             class="social google"
             title="Đăng ký bằng Google">
            <i class="bi bi-google"></i>
          </a>
          <a href="router.php?controller=auth&action=facebookLogin"
             class="social facebook"
             title="Đăng ký bằng Facebook">
            <i class="bi bi-facebook"></i>
          </a>
        </div>

        <div class="divider">hoặc</div>
        <input type="text" name="hoTen" placeholder="Họ và tên" required/>
        <input type="text" name="tenDangNhap" placeholder="Tên đăng nhập" required/>
        <input type="email" name="email" placeholder="Địa chỉ email" required/>

        <div class="password-group">
          <input type="password" name="matKhau" id="regPassword" placeholder="Mật khẩu" required/>
          <span class="show-pass" title="Hiện/Ẩn mật khẩu"><i class="bi bi-eye-slash"></i></span>
        </div>

        <div class="password-group">
          <input type="password" name="nhapLaiMatKhau" id="regConfirmPassword" placeholder="Nhập lại mật khẩu" required/>
          <span class="show-pass" title="Hiện/Ẩn mật khẩu"><i class="bi bi-eye-slash"></i></span>
        </div>

        <p class="auth-msg mt-2 small"></p>
        <button type="submit" class="btn-primary-modern">Đăng ký</button>
      </form>
    </div>

    <!-- Đăng nhập -->
    <div class="form-container sign-in-container">
      <form id="loginForm">
        <h2 class="fw-bold mb-3 text-primary">Chào mừng trở lại</h2>
        <p class="text-muted small mb-4">Đăng nhập để tiếp tục hành trình của bạn</p>

        <!-- Đăng nhập MXH -->
        <div class="social-container mb-3">
          <a href="router.php?controller=auth&action=googleLogin"
             class="social google"
             title="Đăng nhập bằng Google">
            <i class="bi bi-google"></i>
          </a>
          <a href="router.php?controller=auth&action=facebookLogin"
             class="social facebook"
             title="Đăng nhập bằng Facebook">
            <i class="bi bi-facebook"></i>
          </a>
        </div>

        <div class="divider">hoặc</div>
        <input type="text" name="taiKhoan" placeholder="Tên đăng nhập hoặc Email" required/>

        <div class="password-group">
          <input type="password" name="matKhau" id="loginPassword" placeholder="Mật khẩu" required/>
          <span class="show-pass" title="Hiện/Ẩn mật khẩu"><i class="bi bi-eye-slash"></i></span>
        </div>

        <a href="javascript:void(0)" id="forgotPasswordLink" class="small text-decoration-none mt-2 mb-3">Quên mật khẩu?</a>

        <p class="auth-msg mt-2 small"></p>
        <button type="submit" class="btn-primary-modern">Đăng nhập</button>
      </form>
    </div>

    <!-- Phần giao diện chuyển đổi -->
    <div class="overlay-container">
      <div class="overlay">
        <div class="overlay-panel overlay-left">
          <h2 class="fw-bold text-white">Chào mừng trở lại!</h2>
          <p class="small text-light">
            Nếu bạn đã có tài khoản, hãy đăng nhập để tiếp tục cùng chúng tôi.
          </p>
          <button class="ghost" id="signIn">Đăng nhập</button>
        </div>

        <div class="overlay-panel overlay-right">
          <h2 class="fw-bold text-white">Xin chào, bạn mới!</h2>
          <p class="small text-light">
            Bạn chưa có tài khoản? Hãy tạo ngay để khám phá những điều thú vị.
          </p>
          <button class="ghost" id="signUp">Đăng ký</button>
        </div>
      </div>
    </div>
    <!-- POPUP QUÊN MẬT KHẨU -->
<div id="forgotModal" class="modal" style="display:none;">
  <div class="modal-content p-4" style="max-width:400px;margin:auto;">
    <h5 class="text-center mb-3">Quên mật khẩu</h5>

    <!-- Bước 1 -->
    <div id="step1">
      <input id="resetEmail" type="email" class="form-control mb-2" placeholder="Nhập email của bạn">
      <button id="btnSendCode" class="btn btn-primary w-100">Gửi mã xác thực</button>
    </div>

    <!-- Bước 2 -->
    <div id="step2" style="display:none;">
      <input id="otpCode" type="text" class="form-control mb-2" placeholder="Nhập mã xác thực (6 số)">
      <button id="btnVerifyCode" class="btn btn-success w-100">Xác thực</button>
    </div>

    <!-- Bước 3 -->
    <div id="step3" style="display:none;">
      <input id="newPassword" type="password" class="form-control mb-2" placeholder="Nhập mật khẩu mới">
      <button id="btnResetPass" class="btn btn-warning w-100">Đặt lại mật khẩu</button>
    </div>
  </div>
</div>

  </div>
</div>

<script src="public/js/login.js"></script>
