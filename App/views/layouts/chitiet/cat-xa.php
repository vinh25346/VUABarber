<section class="container my-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold text-primary">CẮT XẢ TẠO KIỂU</h2>
    <p class="text-muted">
      Dịch vụ cắt xả mang đến kiểu tóc hiện đại, gọn gàng và phù hợp phong cách cá nhân.
    </p>
  </div>

  <div class="service-process text-center">
    <h4 class="fw-bold mb-4">QUY TRÌNH DỊCH VỤ</h4>

    <div class="row justify-content-center g-3">
      <div class="col-md-8">
        <ul class="list-group list-group-flush shadow-sm rounded-4">
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span>1️⃣ Tư vấn kiểu tóc phù hợp</span>
            <span class="badge bg-light text-dark">5 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span>2️⃣ Cắt tóc tạo kiểu</span>
            <span class="badge bg-light text-dark">20 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span>3️⃣ Xả sạch tóc, massage thư giãn</span>
            <span class="badge bg-light text-dark">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span>4️⃣ Sấy tóc & tạo kiểu hoàn thiện</span>
            <span class="badge bg-light text-dark">5 phút</span>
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
