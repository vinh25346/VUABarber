<section class="container my-5">

  <!-- Phần Uốn Basic -->
  <div class="mb-5">
    <h3 class="fw-bold text-primary border-start border-4 border-primary ps-2 text-uppercase">UỐN CAO CẤP</h3>
    <p class="text-muted">Tóc uốn phong cách đơn giản, nhẹ nhàng và tinh tế</p>

    <div class="row g-4">
      <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm text-center border-0 rounded-4 p-3">
          <img src="public/images/uon_basic.jpg" class="img-fluid rounded-4 mb-3" alt="Uốn Basic">
          <h6 class="fw-semibold mb-2">Uốn Basic</h6>
          <p class="text-primary fw-bold mb-0">386.000 VNĐ</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm text-center border-0 rounded-4 p-3">
          <img src="public/images/uon_cao_cap.jpg" class="img-fluid rounded-4 mb-3" alt="Uốn Cao Cấp">
          <h6 class="fw-semibold mb-2">Uốn Cao Cấp</h6>
          <p class="text-primary fw-bold mb-0">478.000 VNĐ</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Phần Uốn Định Hình K-PERM -->
  <div class="mb-5">
    <h3 class="fw-bold text-primary border-start border-4 border-primary ps-2 text-uppercase">UỐN ĐỊNH HÌNH K-PERM</h3>
    <p class="text-muted">Đa dạng phong cách, phù hợp với mọi khuôn mặt</p>

    <div class="row g-4">
      <?php
        $kperm = [
          ['COMMA PERM', 'comma-perm.jpg'],
          ['QUIFF PERM', 'quiff-perm.jpg'],
          ['FIT PERM', 'fit-perm.jpg'],
          ['ROOF PERM', 'roof-perm.jpg'],
          ['TAILOR PERM', 'tailor-perm.jpg']
        ];
        foreach ($kperm as $style):
      ?>
      <div class="col-md-6 col-lg-4 col-xl-2">
        <div class="card shadow-sm text-center border-0 rounded-4 p-3">
          <img src="public/images/<?= $style[1] ?>" class="img-fluid rounded-4 mb-3" alt="<?= $style[0] ?>">
          <h6 class="fw-semibold mb-2"><?= $style[0] ?></h6>
          <p class="text-primary fw-bold mb-0">478.000 VNĐ</p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Phần Uốn Xu Hướng -->
  <div class="mb-5">
    <h3 class="fw-bold text-primary border-start border-4 border-primary ps-2 text-uppercase">UỐN XU HƯỚNG</h3>
    <p class="text-muted">Tóc uốn Hot trend</p>

    <div class="row g-4">
      <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm text-center border-0 rounded-4 p-3">
          <img src="public/images/uon_con-sau.jpg" class="img-fluid rounded-4 mb-3" alt="Uốn Con Sâu">
          <h6 class="fw-semibold mb-2">Uốn Con Sâu</h6>
          <p class="text-primary fw-bold mb-0">599.000 VNĐ</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card shadow-sm text-center border-0 rounded-4 p-3">
          <img src="public/images/uon_premlock.jpg" class="img-fluid rounded-4 mb-3" alt="Uốn Premlock">
          <h6 class="fw-semibold mb-2">Uốn Premlock</h6>
          <p class="text-primary fw-bold mb-0">899.000 VNĐ</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Phần Quy trình -->
  <div class="service-process text-center">
    <h4 class="fw-bold mb-4 text-uppercase border-start border-4 border-primary ps-3 d-inline-block">
      Quy trình dịch vụ
    </h4>

    <p class="text-muted mb-4">
      Sử dụng thuốc uốn ATS cao cấp, bổ sung thêm dưỡng chất phục hồi tóc. Thường được các KOLs, Celeb tin dùng.
    </p>

    <div class="row justify-content-center g-3">
      <div class="col-md-8">
        <ul class="list-group list-group-flush shadow-sm rounded-4">
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>1️⃣ Kiểm tra & đánh giá chất tóc</span>
            <span class="badge bg-light text-dark px-3 py-2">5 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>2️⃣ Uốn tóc</span>
            <span class="badge bg-light text-dark px-3 py-2">25 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>3️⃣ Định hình nếp tóc</span>
            <span class="badge bg-light text-dark px-3 py-2">15 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>4️⃣ Xả tóc làm sạch</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>5️⃣ Dưỡng phục hồi tóc</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>6️⃣ Sấy vuốt & tạo kiểu hoàn thiện</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Nút đặt lịch -->
  <div class="text-center mt-5">
      <?php if (isset($_SESSION['user'])): ?>
        <!-- ✅ Người đã đăng nhập -> mở popup đặt lịch -->
        <button type="button" class="btn btn-book-now" data-bs-toggle="modal" data-bs-target="#modalDatLich">
          ĐẶT LỊCH NGAY
        </button>
      <?php else: ?>
        <!-- 🚫 Người chưa đăng nhập -> mở popup login -->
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
