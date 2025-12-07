<section class="container my-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold text-primary text-uppercase">COMBO CẮT GỘI THƯ GIÃN CỔ VAI GÁY</h2>
    <p class="text-muted mb-4">
      Dịch vụ cắt gội thư giãn cổ vai gáy mang đến trải nghiệm thư giãn, xua tan căng thẳng.
    </p>
  </div>

  <div class="service-process text-center">
    <h4 class="fw-bold mb-4 text-uppercase border-start border-4 border-primary ps-3 d-inline-block">
      Quy trình dịch vụ
    </h4>

    <div class="row justify-content-center g-3">
      <div class="col-md-8">
        <ul class="list-group list-group-flush shadow-sm rounded-4">
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>1️⃣ Thư giãn cơ mặt, tai</span>
            <span class="badge bg-light text-dark px-3 py-2">5 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>2️⃣ Rửa mặt & chăm sóc da mặt</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>3️⃣ Hút mụn & phun hoa hồng</span>
            <span class="badge bg-light text-dark px-3 py-2">5 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>4️⃣ Đắp mặt nạ giãn cơ cổ vai gáy & giãn tay</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>5️⃣ Gội đầu & thư giãn vùng đầu</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>6️⃣ Rửa tai bọt & ngoáy tai</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>7️⃣ Thư giãn cổ + xối nước thác đổ</span>
            <span class="badge bg-light text-dark px-3 py-2">10 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>8️⃣ Đấm lưng</span>
            <span class="badge bg-light text-dark px-3 py-2">5 phút</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center py-3">
            <span>9️⃣ Cắt tóc & sấy tóc hoàn thiện</span>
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
