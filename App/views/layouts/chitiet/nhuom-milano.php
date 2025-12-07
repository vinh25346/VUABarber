<section class="container my-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold text-primary text-uppercase">NHUỘM TÓC</h2>
    <p class="text-muted mb-4">
      Dịch vụ nhuộm tóc mang đến phong cách hiện đại, nổi bật và phù hợp với từng cá tính riêng.
    </p>
  </div>

  <!-- NHUỘM CÔNG SỞ -->
  <div class="mb-5">
    <h3 class="fw-bold text-primary border-start border-4 border-primary ps-2 text-uppercase">NHUỘM CÔNG SỞ</h3>
    <p class="text-muted">Gam màu nhẹ nhàng, thanh lịch phù hợp môi trường làm việc chuyên nghiệp.</p>

    <div class="row g-4">
      <?php
        $congso = [
          ['Ánh cam', 'anhcam.jpg'],
          ['Nâu', 'nau.jpg'],
          ['Đỏ', 'do.jpg']
        ];
        foreach ($congso as $item):
      ?>
      <div class="col-md-6 col-lg-3">
        <div class="card text-center border-0 shadow-sm rounded-4 p-3">
          <img src="public/images/<?= $item[1] ?>" class="img-fluid rounded-4 mb-3" alt="<?= $item[0] ?>">
          <h6 class="fw-semibold mb-0"><?= $item[0] ?></h6>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- NHUỘM THỜI TRANG -->
  <div class="mb-5">
    <h3 class="fw-bold text-primary border-start border-4 border-primary ps-2 text-uppercase">NHUỘM THỜI TRANG</h3>
    <p class="text-muted">Màu tóc nổi bật, giúp định hình phong cách trẻ trung, cá tính.</p>

    <div class="row g-4">
      <?php
        $thoitrang = [
          ['Hồng', 'hong.jpg'],
          ['Tím', 'tim.jpg'],
          ['Cam', 'cam.jpg'],
          ['Nâu khói', 'naukhoi.jpg']
        ];
        foreach ($thoitrang as $item):
      ?>
      <div class="col-md-6 col-lg-3">
        <div class="card text-center border-0 shadow-sm rounded-4 p-3">
          <img src="public/images/<?= $item[1] ?>" class="img-fluid rounded-4 mb-3" alt="<?= $item[0] ?>">
          <h6 class="fw-semibold mb-0"><?= $item[0] ?></h6>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="mb-5">
    <h3 class="fw-bold text-primary border-start border-4 border-primary ps-2 text-uppercase">NHUỘM ĐEN PHỦ BẠC</h3>
    <p class="text-muted">Phủ bạc thuần chay Echo Vegan – giá chỉ từ <strong>199.000 VNĐ</strong>.</p>

    <div class="row g-4">
      <?php
        $phubac = [
          ['Tự nhiên', 'nhuom_den_1.jpg'],
          ['Đen ánh xanh', 'nhuom_den_2.jpg'],
          ['Nâu trầm', 'nhuom_den_3.jpg']
        ];
        foreach ($phubac as $item):
      ?>
      <div class="col-md-6 col-lg-3">
        <div class="card text-center border-0 shadow-sm rounded-4 p-3">
          <img src="public/images/<?= $item[1] ?>" class="img-fluid rounded-4 mb-3" alt="<?= $item[0] ?>">
          <h6 class="fw-semibold mb-0"><?= $item[0] ?></h6>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="text-center mt-5">
    <h4 class="fw-bold mb-4 text-uppercase border-start border-4 border-primary ps-3 d-inline-block">Quy trình dịch vụ</h4>
    <p class="text-muted mb-4">
      Dịch vụ nhuộm tóc chuẩn dùng cho những trường hợp tóc chắc khỏe, không khuyết điểm.
    </p>

    <div class="row justify-content-center g-3">
      <div class="col-md-8">
        <ul class="list-group list-group-flush shadow-sm rounded-4">
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>1️⃣ Kiểm tra & đánh giá chất tóc</span>
            <span class="badge bg-light text-dark px-3 py-2">5 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>2️⃣ Nhuộm Davines cao cấp</span>
            <span class="badge bg-light text-dark px-3 py-2">25 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>3️⃣ Xả tóc làm sạch & dưỡng</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>4️⃣ Sấy vuốt tạo kiểu</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
        </ul>
      </div>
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
