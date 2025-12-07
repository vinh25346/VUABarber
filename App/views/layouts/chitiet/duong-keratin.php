<section class="container my-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold text-primary text-uppercase">DƯỠNG TÓC</h2>
    <p class="text-muted mb-4">
      Dịch vụ phục hồi và bảo vệ tóc chắc khỏe, mềm mượt, giúp tóc phục hồi hư tổn hiệu quả.
    </p>
  </div>

  <div class="mb-5">
    <h3 class="fw-bold text-primary border-start border-4 border-primary ps-2 text-uppercase">DƯỠNG KERATIN</h3>
    <p class="text-muted">
      Dưỡng phục hồi tinh chất Oliu giúp phục hồi tóc hư tổn, khô xơ, mất độ bóng mượt tự nhiên.
    </p>

    <div class="row g-4">
      <?php
        $keratin = [
          ['Dưỡng Keratin', 'duong-keratin-1.jpg', '119.000 VNĐ'],
          ['Phục hồi bóng mượt', 'duong-keratin-3.jpg', '149.000 VNĐ']
        ];
        foreach ($keratin as $item):
      ?>
      <div class="col-md-6 col-lg-4">
        <div class="card text-center border-0 shadow-sm rounded-4 p-3">
          <img src="public/images/<?= $item[1] ?>" class="img-fluid rounded-4 mb-3" alt="<?= $item[0] ?>">
          <h6 class="fw-semibold mb-2"><?= $item[0] ?></h6>
          <p class="text-primary fw-bold mb-0"><?= $item[2] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="mb-5">
    <h3 class="fw-bold text-primary border-start border-4 border-primary ps-2 text-uppercase">DƯỠNG PHỤC HỒI ROBO NANO</h3>
    <p class="text-muted">
      Dịch vụ bổ sung dưỡng chất nuôi dưỡng và bảo vệ tóc chắc khỏe, bền đẹp lâu dài.
    </p>

    <div class="row g-4">
      <?php
        $robo = [
          ['Dưỡng Phục Hồi Robo Nano', 'duong_nano_quy_trinh_2.jpg', '199.000 VNĐ'],
          ['Phục hồi sâu Amino Matrix', 'duong_nano_quy_trinh_3.jpg', '219.000 VNĐ']
        ];
        foreach ($robo as $item):
      ?>
      <div class="col-md-6 col-lg-4">
        <div class="card text-center border-0 shadow-sm rounded-4 p-3">
          <img src="public/images/<?= $item[1] ?>" class="img-fluid rounded-4 mb-3" alt="<?= $item[0] ?>">
          <h6 class="fw-semibold mb-2"><?= $item[0] ?></h6>
          <p class="text-primary fw-bold mb-0"><?= $item[2] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="text-center mt-5">
    <h4 class="fw-bold mb-4 text-uppercase border-start border-4 border-primary ps-3 d-inline-block">
      Quy trình dịch vụ
    </h4>
    <p class="text-muted mb-4">
      Dịch vụ phục hồi tóc khô xơ, cứng và uốn nhuộm bằng Robot Nano.
    </p>

    <div class="row justify-content-center g-3">
      <div class="col-md-8">
        <ul class="list-group list-group-flush shadow-sm rounded-4">
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>1️⃣ Gội đầu chuyên sâu</span>
            <span class="badge bg-light text-dark px-3 py-2">5 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>2️⃣ Bổ sung dưỡng chất Amino Matrix</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>3️⃣ Sấy lạnh thẩm thấu dưỡng chất</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>4️⃣ Dưỡng CMC cao cấp</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>5️⃣ Chăm sóc phục hồi bằng Robot Nano</span>
            <span class="badge bg-light text-dark px-3 py-2">15 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>6️⃣ Bổ sung tinh dầu dưỡng tóc Farcom</span>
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
