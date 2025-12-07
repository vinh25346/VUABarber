<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - WebCatToc</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #0a8aff, #41b6ff);
            height: 100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family: 'Poppins', sans-serif;
        }
        .login-box {
            background:white;
            padding: 30px;
            width: 360px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .title {
            color:#0a8aff;
            font-weight:600;
            text-align:center;
            margin-bottom:20px;
        }
        .btn-primary {
            background:#0a8aff;
            border:none;
        }
        .btn-primary:hover {
            background:#0073e6;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h3 class="title">Đăng nhập quản trị</h3>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger text-center">Sai tài khoản hoặc mật khẩu!</div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=check_login">

        <label class="fw-bold mt-2">Tên đăng nhập</label>
        <input type="text" name="username" class="form-control mb-2" required>

        <label class="fw-bold mt-2">Mật khẩu</label>
        <input type="password" name="password" class="form-control mb-3" required>

        <button class="btn btn-primary w-100">Đăng nhập</button>
    </form>

</div>

</body>
</html>
