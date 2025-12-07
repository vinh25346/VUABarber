<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang nhân viên</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- ✅ Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f5f6fa;
      margin: 0;
      display: flex;
    }

    .sidebar {
      width: 240px;
      height: 100vh;
      background: #1e1f22;
      color: #fff;
      position: fixed;
      padding: 20px;
      display: flex;
      flex-direction: column;
    }

    .sidebar h4 {
      text-align: center;
      color: #0dcaf0;
      margin-bottom: 30px;
    }

    .sidebar a {
      text-decoration: none;
      color: #ccc;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 8px;
      transition: 0.3s;
    }

    .sidebar a:hover, .sidebar a.active {
      background-color: #0d6efd;
      color: white;
    }

    .content {
      margin-left: 260px;
      padding: 30px;
      width: calc(100% - 260px);
      background: #f8f9fa;
      min-height: 100vh;
    }

    .navbar-custom {
      background-color: #0d6efd;
      color: white;
      padding: 15px 20px;
      border-radius: 10px;
    }
  </style>
</head>
<body>

  <!-- SIDEBAR -->
  <?php include __DIR__ . "/sidebar.php"; ?>

  <!-- CONTENT -->
  <div class="content">
    <?php include $viewFile; ?>
  </div>

  <!-- ✅ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
