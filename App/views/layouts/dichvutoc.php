<?php


// Kết nối CSDL
require_once __DIR__ . '/../../config/config.php';

// Lấy danh sách loại dịch vụ
$stmt = $pdo->query("SELECT * FROM LoaiDichVu ORDER BY MaLoai ASC");
$loaiDichVuList = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mảng cố định hình ảnh cho từng loại
$imageMap = [
  1 => "public/images/CatToc.png",
  2 => "public/images/Banner4.png",
  3 => "public/images/NhuomToc.png",
  4 => "public/images/Banner5.png"
];
?>

<section class="services-section container mt-5">
  <h3 class="section-title text-center">DỊCH VỤ TÓC</h3>

  <div class="service-list d-flex flex-wrap justify-content-center gap-4 mt-4">
    <?php foreach ($loaiDichVuList as $loai): ?>
      <?php $hinhAnh = $imageMap[$loai['MaLoai']] ?? 'public/images/default.png'; ?>
      <div class="service-card text-center shadow-sm border-0 rounded-4" style="width: 300px;">
        <div class="image-box">
          <img src="<?= $hinhAnh ?>" alt="<?= htmlspecialchars($loai['TenLoai']) ?>" class="img-fluid rounded-top-4">
        </div>
        <div class="service-content p-3">
          <h5 class="fw-bold text-primary"><?= htmlspecialchars($loai['TenLoai']) ?></h5>
          <p class="text-muted small"><?= htmlspecialchars($loai['MoTa']) ?></p>
          <a href="index.php?page=chitietdichvu&loai=<?= $loai['MaLoai'] ?>" 
             class="learn-more  fw-semibold text-decoration-none">
            Tìm hiểu thêm →
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
