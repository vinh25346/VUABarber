<?php
require_once __DIR__ . '/../../config/config.php';

// Lấy sản phẩm thường (không phải sản phẩm hot)
$sql = "SELECT * FROM SanPham WHERE TrangThai = 1 AND SanPhamHot = 0";
$stmt = $pdo->query($sql);
$sanpham = $stmt->fetchAll();
?>

<section class="hot-products-section container mt-5 position-relative">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="section-title mb-0">DANH MỤC SẢN PHẨM</h3>
    <a href="index.php?page=shop" class="view-all">Xem tất cả →</a>
  </div>

  <!-- Nút điều hướng -->
  <button class="scroll-btn left"><i class="bi bi-chevron-left"></i></button>
  <button class="scroll-btn right"><i class="bi bi-chevron-right"></i></button>

  <div class="hot-product-list">
    <?php foreach ($sanpham as $sp): ?>
      <div class="product-card">
        <img src="public/images/<?= htmlspecialchars($sp['HinhAnh']) ?>" 
             alt="<?= htmlspecialchars($sp['TenSanPham']) ?>">
        <h5><?= htmlspecialchars($sp['TenSanPham']) ?></h5>
        <p class="price"><?= number_format($sp['Gia'], 0, ',', '.') ?> VNĐ</p>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<script src="public/js/sanpham.js"></script>
