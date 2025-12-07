<?php
require_once __DIR__ . '/../../config/config.php';
global $pdo;

$stmt = $pdo->query("SELECT * FROM tintuc ORDER BY NgayDang DESC");
$tintuc = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5" style="background-color: #f8fbff;">
  <h2 class="text-center mb-5 fw-bold" style="color: #0077cc;">Tin tức & Blog</h2>

  <div class="row g-4">
    <?php foreach ($tintuc as $tin): ?>
      <div class="col-md-4 d-flex">
        <div class="card shadow-sm border-0 flex-fill" style="transition: 0.3s;">
          <div class="overflow-hidden">
            <img src="App/admin/public/images/<?= htmlspecialchars($tin['HinhAnh']) ?>" 
                 class="card-img-top" 
                 alt="<?= htmlspecialchars($tin['TieuDe']) ?>" 
                 style="height: 220px; object-fit: cover; transition: transform 0.3s ease;">
          </div>
          <div class="card-body">
            <h5 class="card-title text-primary fw-semibold"><?= htmlspecialchars($tin['TieuDe']) ?></h5>
            <p class="card-text text-secondary" style="font-size: 0.9rem;">
              <?= mb_strimwidth(strip_tags(html_entity_decode($tin['NoiDung'])), 0, 120, '...') ?>
            </p>
            <a href="index.php?page=tintuc_chitiet&id=<?= $tin['MaTinTuc'] ?>" class="btn btn-outline-primary btn-sm">
              Đọc thêm
            </a>
          </div>
          <div class="card-footer bg-transparent text-muted small text-end">
            <i class="bi bi-calendar"></i> <?= date('d/m/Y', strtotime($tin['NgayDang'])) ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<style>
  .card:hover {
    transform: translateY(-6px);
    box-shadow: 0 4px 16px rgba(0, 119, 204, 0.2);
  }
  .card img:hover {
    transform: scale(1.05);
  }
</style>
