<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <link rel="stylesheet" href="public/css/admin.css">
</head>

<body>

<!-- HEADER -->
<div class="admin-header">
    <h4>WEB CẮT TÓC — ADMIN PANEL</h4>
    <div>
        <i class="bi bi-person-circle"></i> 
        <?= $_SESSION['admin_name'] ?>
        |
        <a href="index.php?page=logout" class="text-white text-decoration-none">
            <i class="bi bi-box-arrow-right"></i> Đăng xuất
        </a>
    </div>
</div>

<div class="admin-layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <div class="content">
        <?php include $viewFile; ?>
    </div>

</div>

</body>
</html>
