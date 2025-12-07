<?php

require_once __DIR__ . '/../../config/config.php';

// Lấy loại dịch vụ từ URL
$maLoai = isset($_GET['loai']) ? (int)$_GET['loai'] : 0;

// Lấy thông tin loại dịch vụ
$stmtLoai = $pdo->prepare("SELECT * FROM LoaiDichVu WHERE MaLoai = ?");
$stmtLoai->execute([$maLoai]);
$loai = $stmtLoai->fetch();

// Lấy danh sách dịch vụ thuộc loại đó
$stmt = $pdo->prepare("SELECT * FROM DichVu WHERE MaLoai = ? AND TrangThai = 1 ORDER BY Gia ASC");
$stmt->execute([$maLoai]);
$dichVuList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="my-5">
  <?php if ($loai): ?>
    <div class="text-center mb-5">
      <h2 class="fw-bold service-title"><?= htmlspecialchars($loai['TenLoai']) ?></h2>
      <p class="service-desc"><?= htmlspecialchars($loai['MoTa']) ?></p>
    </div>

    <div class="container">
      <div class="row justify-content-center g-4">
        <?php foreach ($dichVuList as $dv): ?>
          <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card service-card p-3 text-center h-100">
              <?php
  $hinh = !empty($dv['HinhAnh'])
    ? "public/images/" . htmlspecialchars($dv['HinhAnh'])
    : "public/images/default.png";
?>
<img src="<?= $hinh ?>" 
     alt="<?= htmlspecialchars($dv['TenDichVu']) ?>" 
     class="img-fluid mb-3 rounded-4" 
     style="object-fit: cover; width: 100%; height: 200px; border-radius: 12px;">


              <h5><?= htmlspecialchars($dv['TenDichVu']) ?></h5>
              <p class="text-muted small mb-3"><?= htmlspecialchars($dv['MoTa']) ?></p>

              <div class="d-flex justify-content-center align-items-center gap-3 mb-3">
                <span class="badge bg-light text-dark px-3 py-2"><?= $dv['ThoiLuong'] ?> Phút</span>
                <span class="badge bg-primary text-white px-3 py-2"><?= number_format($dv['Gia'], 0, ',', '.') ?> VNĐ</span>
              </div>

              <a href="index.php?page=chitiet&dv=<?= urlencode($dv['Slug']) ?>" 
                  class="btn btn-detail mt-auto px-4 py-2">Chi tiết</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="text-center mt-5">
      <?php if (isset($_SESSION['user'])): ?>
        <button type="button" class="btn btn-book-now" data-bs-toggle="modal" data-bs-target="#modalDatLich">
          ĐẶT LỊCH NGAY
        </button>
      <?php else: ?>
        <button type="button" class="btn btn-book-now" onclick="openAuthModal()">
          ĐĂNG NHẬP ĐỂ ĐẶT LỊCH
        </button>

      <?php endif; ?>
    </div>


  <?php else: ?>
    <div class="alert alert-warning text-center mt-5">
      Không tìm thấy loại dịch vụ này!
    </div>
  <?php endif; ?>
</section>
<script>
function openAuthModal() {
  const modal = document.getElementById('authModal');
  if (modal) {
    modal.style.display = 'flex';
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
  }
}
</script>


