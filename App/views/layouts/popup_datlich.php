<?php
if (!isset($pdo)) {
  require_once __DIR__ . '/../../config/config.php';
}

$stmt = $pdo->prepare("SELECT MaDichVu, TenDichVu, Gia, ThoiLuong FROM dichvu WHERE TrangThai = 1 ORDER BY Gia ASC");
$stmt->execute();
$dichVuList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- POPUP ĐẶT LỊCH HẸN -->
<div class="booking-popup-wrapper">
  <div class="modal fade" id="modalDatLich" tabindex="-1" aria-labelledby="modalDatLichLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content booking-popup shadow-lg border-0">

        <!-- HEADER -->
        <div class="modal-header booking-header text-white border-0">
          <h4 class="modal-title fw-bold w-100 text-center" id="modalDatLichLabel">
             ĐẶT LỊCH HẸN NGAY
          </h4>
          <button type="button" class="btn-close btn-close-white position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Đóng"></button>
        </div>

        <!-- BODY -->
        <div class="modal-body p-4">
          <form method="POST" action="router.php?controller=booking&action=create">

            <!-- THÔNG TIN CÁ NHÂN -->
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold text-primary">Họ và tên</label>
                <input type="text" name="HoTen" class="form-control form-control-lg booking-input" placeholder="Nhập họ tên của bạn" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold text-primary">Số điện thoại</label>
                <input type="tel" name="SoDienThoai" class="form-control form-control-lg booking-input"
                       placeholder="Số điện thoại" pattern="[0-9]{9,11}" required>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold text-primary">Ngày giờ hẹn</label>
              <input type="datetime-local" name="NgayGioHen" class="form-control form-control-lg booking-input" required>
            </div>

            <!-- DANH SÁCH DỊCH VỤ -->
            <div class="mb-4">
              <h5 class="fw-bold text-primary mb-3">
                <i class="bi bi-scissors me-2"></i>Chọn dịch vụ
              </h5>

              <div class="service-list container-fluid">
              <div class="row g-3">
                <?php foreach ($dichVuList as $dv): ?>
                  <div class="col-md-6 col-sm-12">
                    <label class="service-card d-flex align-items-center justify-content-between w-100">
                      <div class="d-flex align-items-center">
                        <input class="form-check-input service-check me-3" type="checkbox"
                              name="MaDichVu[]" value="<?= $dv['MaDichVu'] ?>"
                              data-gia="<?= $dv['Gia'] ?>">
                        <div>
                          <strong><?= htmlspecialchars($dv['TenDichVu']) ?></strong><br>
                          <small class="text-muted"><?= $dv['ThoiLuong'] ?> phút</small>
                        </div>
                      </div>
                      <span class="price text-primary fw-bold"><?= number_format($dv['Gia'], 0, ',', '.') ?> ₫</span>
                    </label>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
              <!-- TỔNG TIỀN -->
            <div class="total-section text-end mb-4">
              <h5 class="fw-bold text-dark">
                Tổng tiền:
                <span id="tongTien" class="text-success fs-4 ms-2">0 ₫</span>
              </h5>

              <!-- 🔥 Thêm input ẩn để gửi tổng tiền về PHP -->
              <input type="hidden" name="TongTien" id="TongTienHidden" value="0">
            </div>

            </div>

            <!-- GHI CHÚ -->
            <div class="mb-4">
              <label class="form-label fw-semibold text-primary">Ghi chú thêm</label>
              <textarea name="GhiChu" rows="3" class="form-control form-control-lg booking-input"
                        placeholder="Ví dụ: Tôi muốn cắt kiểu undercut, barber nhẹ tay..."></textarea>
            </div>

            <!-- NÚT ĐẶT LỊCH -->
            <div class="text-center mt-4">
              <button type="submit" class="btn btn-book px-5 py-2 fw-bold rounded-pill shadow">
                <i class="bi bi-check-circle-fill me-2"></i> Xác nhận đặt lịch
              </button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="public/js/datlich.js"></script>
