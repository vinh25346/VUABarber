<?php
require_once __DIR__ . '/../../config/config.php';

$sql = "SELECT * FROM SanPham WHERE SanPhamHot = 1 AND TrangThai = 1 LIMIT 6";
$stmt = $pdo->query($sql);
$sanpham_hot = $stmt->fetchAll();
?>

<section class="hot-products-section container mt-5 position-relative">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="section-title mb-0">SẢN PHẨM HOT</h3>
    <a href="index.php?page=shop" class="view-all">Xem tất cả →</a>
  </div>

  <!-- Nút điều hướng -->
  <button class="scroll-btn left"><i class="bi bi-chevron-left"></i></button>
  <button class="scroll-btn right"><i class="bi bi-chevron-right"></i></button>

  <div class="hot-product-list">
    <?php foreach ($sanpham_hot as $sp): ?>
      <div class="product-card">
        <img src="public/images/<?= htmlspecialchars($sp['HinhAnh']) ?>" alt="<?= htmlspecialchars($sp['TenSanPham']) ?>">
        <h5><?= htmlspecialchars($sp['TenSanPham']) ?></h5>
        <p class="price"><?= number_format($sp['Gia'], 0, ',', '.') ?> VNĐ</p>
      </div>
    <?php endforeach; ?>
  </div>
</section>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.js"></script>
<script src="public/js/sanpham.js"></script>
