<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập nhân viên</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow p-4">
          <h4 class="text-center mb-3 text-primary">Đăng nhập nhân viên</h4>
          <form method="POST" action="index.php?page=check_login">
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Mật khẩu</label>
        <input type="password" name="matkhau" class="form-control" required>
    </div>

    <button class="btn btn-primary w-100">Đăng nhập</button>
</form>

        </div>
      </div>
    </div>
  </div>
</body>
</html>
