<?php
require_once __DIR__ . '/../../config/config.php';
global $pdo;

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM tintuc WHERE MaTinTuc = ?");
$stmt->execute([$id]);
$tin = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php if ($tin): ?>
<div class="container py-5" style="max-width: 900px;">
  <h2 class="text-center fw-bold mb-4" style="color: #0077cc;">
    <?= htmlspecialchars($tin['TieuDe']) ?>
  </h2>

  <p class="text-muted text-center mb-4">
    <i class="bi bi-calendar"></i> <?= date('d/m/Y', strtotime($tin['NgayDang'])) ?>
  </p>

  <div class="text-center mb-4">
    <img src="App/admin/public/images/<?= htmlspecialchars($tin['HinhAnh']) ?>" 
         class="img-fluid rounded shadow" 
         style="max-height: 400px; object-fit: cover;">
  </div>

  <div class="content" style="line-height: 1.8; color: #333;">
    <?= html_entity_decode($tin['NoiDung']) ?>
  </div>

  <div class="text-center mt-4">
    <a href="index.php?page=tintuc" class="btn btn-outline-primary">
      ← Quay lại Tin tức
    </a>
  </div>
</div>
<?php else: ?>
<div class="container text-center py-5">
  <h4 class="text-danger">Không tìm thấy bài viết!</h4>
  <a href="index.php?page=tintuc" class="btn btn-primary mt-3">Quay lại trang Tin tức</a>
</div>
<?php endif; ?>
