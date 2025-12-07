<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php?page=home">
        <img src="public/images/Logo.png" alt="VUABarber Logo">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" href="index.php?page=home">Trang chủ</a></li>
      <li class="nav-item"><a class="nav-link" href="index.php?page=gioithieu">Về VUABarber</a></li>
      <li class="nav-item"><a class="nav-link" href="index.php?page=dichvutoc">Dịch vụ tóc</a></li>
      <li class="nav-item"><a class="nav-link" href="index.php?page=shop">Sản phẩm</a></li>
      <li class="nav-item"><a class="nav-link" href="index.php?page=tintuc">Blog</a></li>
      <li class="nav-item"><a class="nav-link" href="index.php?page=lienhe">Liên hệ</a></li>
    </ul>

    <div class="d-flex align-items-center">
      <?php if (isset($_SESSION['user'])): ?>
        <?php
          // 🔹 Đếm số lượng sản phẩm trong giỏ hàng
          $cartCount = 0;
          if (!empty($_SESSION['cart'])) {
              foreach ($_SESSION['cart'] as $item) {
                  $cartCount += $item['soluong'];
              }
          }
        ?>
        <div class="dropdown">
          <button class="btn btn-outline-primary dropdown-toggle" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
            Xin chào, <?= htmlspecialchars($_SESSION['user']['ten']) ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
            <li>
              <a class="dropdown-item" href="#popupThongTinCaNhan" data-bs-toggle="modal" data-bs-target="#popupThongTinCaNhan">
                Thông tin cá nhân
              </a>
            </li>
            <li>
              <a class="dropdown-item d-flex justify-content-between align-items-center" href="index.php?page=giohang">
                <span>Giỏ hàng</span>
                <?php if ($cartCount > 0): ?>
                  <span class="badge bg-primary rounded-pill"><?= $cartCount ?></span>
                <?php endif; ?>
              </a>
            </li>
            <li><a class="dropdown-item" href="index.php?page=lichhen">Lịch hẹn</a></li>
            <li>
              <a class="dropdown-item" href="index.php?page=donhang">Đơn hàng</a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="router.php?controller=auth&action=logout"> Đăng xuất</a></li>
          </ul>
        </div>
      <?php else: ?>
        <a href="#" class="btn btn-outline-primary" id="loginBtn">Đăng nhập</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
