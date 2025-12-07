document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("authModal");
  const loginBtn = document.getElementById("loginBtn");
  const container = document.getElementById("authContainer");
  const signUpButton = document.getElementById("signUp");
  const signInButton = document.getElementById("signIn");

  // ====== Mở modal ======
  if (loginBtn) {
    loginBtn.addEventListener("click", (e) => {
      e.preventDefault();
      modal.style.display = "flex";
    });
  }

  modal.addEventListener("click", (e) => {
    if (e.target === modal || e.target.textContent === "✕") {
      modal.style.display = "none";
    }
  });

  // ====== Chuyển giữa đăng ký / đăng nhập ======
  if (signUpButton && signInButton) {
    signUpButton.addEventListener("click", () =>
      container.classList.add("right-panel-active")
    );
    signInButton.addEventListener("click", () =>
      container.classList.remove("right-panel-active")
    );
  }

  // ====== Hiện / ẩn mật khẩu ======
  document.querySelectorAll(".show-pass i").forEach((icon) => {
    icon.addEventListener("click", () => {
      const input = icon.closest(".password-group").querySelector("input");
      input.type = input.type === "password" ? "text" : "password";
      icon.classList.toggle("bi-eye");
      icon.classList.toggle("bi-eye-slash");
    });
  });

  // ====== Xử lý đăng ký AJAX ======
  const registerForm = document.getElementById("registerForm");
  if (registerForm) {
    registerForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const formData = new FormData(registerForm);
      const res = await fetch("router.php?controller=auth&action=register", {
        method: "POST",
        body: formData,
      });
      const data = await res.json();

      const msgBox = registerForm.querySelector(".auth-msg");
      msgBox.textContent = data.message;
      msgBox.className =
        "auth-msg mt-2 small " +
        (data.status === "success" ? "text-success" : "text-danger");

      if (data.status === "success") {
        setTimeout(() => {
          container.classList.remove("right-panel-active");
        }, 1000);
      }
    });
  }

  // ====== Xử lý đăng nhập AJAX ======
  const loginForm = document.querySelector(".sign-in-container form");
  if (loginForm) {
    loginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const formData = new FormData(loginForm);
      const res = await fetch("router.php?controller=auth&action=login", {
        method: "POST",
        body: formData,
      });
      const data = await res.json();

      const msgBox = loginForm.querySelector(".auth-msg");
      msgBox.textContent = data.message;
      msgBox.className =
        "auth-msg mt-2 small " +
        (data.status === "success" ? "text-success" : "text-danger");

      if (data.status === "success") {
        setTimeout(() => location.reload(), 800);
      }
    });
  }

  // =================================================================
  // 🔐 QUÊN MẬT KHẨU (THÊM MỚI)
  // =================================================================
  const forgotLink = document.getElementById("forgotPasswordLink");
  const forgotModal = document.getElementById("forgotModal");

  if (forgotLink && forgotModal) {
    forgotLink.addEventListener("click", () => {
      forgotModal.style.display = "flex";
    });

    forgotModal.addEventListener("click", (e) => {
      if (e.target === forgotModal || e.target.textContent === "✕") {
        forgotModal.style.display = "none";
      }
    });
  }

  // Các nút trong modal quên mật khẩu
  const btnSendCode = document.getElementById("btnSendCode");
  const btnVerifyCode = document.getElementById("btnVerifyCode");
  const btnResetPass = document.getElementById("btnResetPass");

  if (btnSendCode && btnVerifyCode && btnResetPass) {
    const step1 = document.getElementById("step1");
    const step2 = document.getElementById("step2");
    const step3 = document.getElementById("step3");

    // ===== Gửi mã xác thực =====
    btnSendCode.addEventListener("click", async () => {
      const email = document.getElementById("resetEmail").value.trim();
      if (!email) return alert("⚠️ Vui lòng nhập email!");

      const form = new FormData();
      form.append("email", email);

      try {
        const res = await fetch(
          "router.php?controller=auth&action=sendResetCode",
          {
            method: "POST",
            body: form,
          }
        );
        const data = await res.json();
        alert(data.message);

        if (data.status === "success") {
          step1.style.display = "none";
          step2.style.display = "block";
        }
      } catch {
        alert("❌ Lỗi kết nối máy chủ!");
      }
    });

    // ===== Xác thực mã OTP =====
    btnVerifyCode.addEventListener("click", async () => {
      const otp = document.getElementById("otpCode").value.trim();
      if (!otp) return alert("⚠️ Vui lòng nhập mã xác thực!");

      const form = new FormData();
      form.append("otp", otp);

      try {
        const res = await fetch(
          "router.php?controller=auth&action=verifyResetCode",
          {
            method: "POST",
            body: form,
          }
        );
        const data = await res.json();
        alert(data.message);

        if (data.status === "success") {
          step2.style.display = "none";
          step3.style.display = "block";
        }
      } catch {
        alert("❌ Lỗi kết nối máy chủ!");
      }
    });

    // ===== Đặt lại mật khẩu =====
    btnResetPass.addEventListener("click", async () => {
      const newPass = document.getElementById("newPassword").value.trim();
      if (!newPass) return alert("⚠️ Vui lòng nhập mật khẩu mới!");

      const form = new FormData();
      form.append("password", newPass);

      try {
        const res = await fetch(
          "router.php?controller=auth&action=resetPassword",
          {
            method: "POST",
            body: form,
          }
        );
        const data = await res.json();
        alert(data.message);

        if (data.status === "success") {
          // reset lại form
          step3.style.display = "none";
          step1.style.display = "block";
          document.getElementById("resetEmail").value = "";
          document.getElementById("otpCode").value = "";
          document.getElementById("newPassword").value = "";

          setTimeout(() => (forgotModal.style.display = "none"), 1500);
        }
      } catch {
        alert("❌ Lỗi kết nối máy chủ!");
      }
    });
  }
});
