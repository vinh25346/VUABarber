<!-- Liên hệ hiện đại - VUABarber -->
<section class="contact-section py-5" style="background: linear-gradient(135deg, #f8f9fa, #e3f2fd);">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-uppercase text-primary">Liên hệ với <span class="text-dark">VUABarber</span></h2>
      <p class="text-muted">Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn 24/7.</p>
    </div>

    <div class="row align-items-stretch g-4">
      <!-- Cột bên trái: Thông tin liên hệ -->
      <div class="col-lg-5">
        <div class="h-100 p-4 rounded-4 shadow-sm bg-white d-flex flex-column justify-content-center">
          <h5 class="fw-bold mb-4"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Thông tin liên hệ</h5>
          
          <div class="d-flex align-items-start mb-3">
            <i class="bi bi-telephone-fill text-primary fs-4 me-3"></i>
            <div>
              <p class="mb-1 fw-semibold">Hotline</p>
              <p class="text-muted mb-0">0909 123 456</p>
            </div>
          </div>

          <div class="d-flex align-items-start mb-3">
            <i class="bi bi-envelope-fill text-primary fs-4 me-3"></i>
            <div>
              <p class="mb-1 fw-semibold">Email</p>
              <p class="text-muted mb-0">contact@vuabarber.vn</p>
            </div>
          </div>

          <div class="d-flex align-items-start mb-4">
            <i class="bi bi-house-door-fill text-primary fs-4 me-3"></i>
            <div>
              <p class="mb-1 fw-semibold">Địa chỉ</p>
              <p class="text-muted mb-0">123 Nguyễn Trãi, Quận 1, TP. Hồ Chí Minh</p>
            </div>
          </div>

          <div class="mt-auto">
            <h6 class="fw-bold mb-3">Kết nối với chúng tôi</h6>
            <div class="d-flex gap-3">
              <a href="#" class="text-primary fs-4"><i class="bi bi-facebook"></i></a>
              <a href="#" class="text-danger fs-4"><i class="bi bi-instagram"></i></a>
              <a href="#" class="text-info fs-4"><i class="bi bi-tiktok"></i></a>
              <a href="#" class="text-dark fs-4"><i class="bi bi-youtube"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- Cột bên phải: Form liên hệ -->
      <div class="col-lg-7">
        <div class="h-100 p-5 rounded-4 shadow-lg bg-white">
          <h5 class="fw-bold mb-4"><i class="bi bi-chat-dots-fill text-primary me-2"></i>Gửi lời nhắn cho chúng tôi</h5>
          <form method="post" action="sendmail.php" class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label for="name" class="form-label fw-semibold">Họ và tên</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Nhập họ tên" required>
                <div class="invalid-feedback">Vui lòng nhập họ tên.</div>
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Nhập email" required>
                <div class="invalid-feedback">Vui lòng nhập email hợp lệ.</div>
              </div>
              <div class="col-12">
                <label for="subject" class="form-label fw-semibold">Chủ đề</label>
                <input type="text" id="subject" name="subject" class="form-control" placeholder="VD: Đặt lịch, tư vấn kiểu tóc...">
              </div>
              <div class="col-12">
                <label for="message" class="form-label fw-semibold">Nội dung</label>
                <textarea id="message" name="message" rows="5" class="form-control" placeholder="Nhập tin nhắn của bạn..." required></textarea>
                <div class="invalid-feedback">Vui lòng nhập nội dung.</div>
              </div>
              <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary px-4 py-2 mt-2">Gửi liên hệ</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Google Map -->
    <div class="mt-5 rounded-4 overflow-hidden shadow-sm">
  <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3723.4668224088377!2d106.7568015620737!3d10.941367576405021!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3174d990561b7949%3A0x2861fa78179ba66d!2sL%E1%BB%99c%20barber%20shop!5e1!3m2!1svi!2s!4v1761228310380!5m2!1svi!2s" 
    width="100%" 
    height="400" 
    style="border:0;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="no-referrer-when-downgrade">
  </iframe>
</div>
  </div>
</section>

<script>
  // Bootstrap form validation
  (() => {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
      form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
  })()
</script>
