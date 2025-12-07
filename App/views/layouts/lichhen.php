<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user'])) {
  echo "<script>alert('⚠️ Vui lòng đăng nhập để xem lịch hẹn của bạn!');window.location.href='index.php?controller=auth';</script>";
  exit;
}

$maNguoiDung = $_SESSION['user']['id'];

// Lấy danh sách lịch hẹn
$sql = "SELECT * FROM lichhen WHERE MaNguoiDung = ? ORDER BY NgayGioHen DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$maNguoiDung]);
$lichhen = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="container my-5">
  <h2 class="fw-bold mb-4 text-center text-primary">Lịch hẹn của bạn</h2>

  <?php if (empty($lichhen)): ?>
    <div class="text-center text-muted py-5">
      <p>Hiện bạn chưa có lịch hẹn nào.</p>
      <a href="index.php?page=dichvutoc" class="btn btn-primary mt-3">← Đặt lịch ngay</a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle table-hover text-center">
        <thead class="table-primary">
          <tr>
            <th>Mã lịch</th>
            <th>Họ tên</th>
            <th>SĐT</th>
            <th>Ngày đặt</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Ghi chú</th>
            <th>Thao tác</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($lichhen as $lh): ?>
          <tr data-id="<?= $lh['MaLichHen'] ?>">
            <td>#<?= $lh['MaLichHen'] ?></td>
            <td><?= htmlspecialchars($lh['HoTen']) ?></td>
            <td><?= htmlspecialchars($lh['SoDienThoai']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($lh['NgayGioHen'])) ?></td>
            <td class="fw-bold text-primary"><?= number_format($lh['TongTien'], 0, ',', '.') ?>đ</td>
            <?php
                $color = [
                    "ChoXacNhan" => "info",
                    "DaXacNhan"  => "success",
                    "HoanThanh"  => "success",
                    "DaHuy"      => "danger"
                ];

                $trangThai = $lh['TrangThai'];
                $badge = $color[$trangThai] ?? "secondary";
                ?>
                <td>
                    <span class="badge bg-<?= $badge ?>">
                        <?= htmlspecialchars($trangThai) ?>
                    </span>
                </td>
            <td><?= htmlspecialchars($lh['GhiChu'] ?? '(Không có)') ?></td>
            <td>
  <button class="btn btn-outline-primary btn-sm btnChiTiet">
    <i class="bi bi-eye"></i> Chi tiết
  </button>

  <?php if ($lh['TrangThai'] !== 'HoanThanh' && $lh['TrangThai'] !== 'DaHoanThanh'): ?>
    <button class="btn btn-outline-danger btn-sm btnHuy">
      <i class="bi bi-x-circle"></i> Hủy
    </button>
  <?php endif; ?>
</td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<!-- ========== MODAL CHI TIẾT ========== -->
<div class="booking-popup-wrapper">
  <div class="modal fade" id="modalChiTiet" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content booking-popup shadow-lg border-0">

        <!-- HEADER -->
        <div class="modal-header booking-header text-white border-0 position-relative">
          <h4 class="modal-title fw-bold w-100 text-center">
             CHI TIẾT LỊCH HẸN
          </h4>
          <button type="button" class="btn-close btn-close-white position-absolute end-0 me-3" data-bs-dismiss="modal"></button>
        </div>

        <!-- BODY -->
        <form id="formCapNhat">
          <div class="modal-body p-4 bg-white">
            <div id="loading" class="text-center py-4 text-muted">
              <div class="spinner-border text-primary" role="status"></div>
              <p class="mt-2">Đang tải thông tin lịch hẹn...</p>
            </div>

            <div id="contentModal" style="display:none;">
              <input type="hidden" name="MaLichHen" id="MaLichHen">

              <!-- THÔNG TIN KHÁCH HÀNG -->
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold text-primary"> Họ tên</label>
                  <input type="text" class="form-control form-control-lg booking-input" id="HoTen" readonly>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold text-primary"> Số điện thoại</label>
                  <input type="text" class="form-control form-control-lg booking-input" id="SoDienThoai" readonly>
                </div>
              </div>

              <!-- THỜI GIAN + GHI CHÚ -->
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label fw-semibold text-primary"> Ngày hẹn</label>
                  <input type="datetime-local" class="form-control form-control-lg booking-input" id="NgayGioHen" name="NgayGioHen" readonly>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold text-primary"> Ghi chú</label>
                  <textarea class="form-control form-control-lg booking-input" id="GhiChu" name="GhiChu" rows="1" readonly></textarea>
                </div>
              </div>

              <!-- DỊCH VỤ -->
              <div class="mb-4">
                <h5 class="fw-bold text-primary mb-3">
                  <i class="bi bi-scissors me-2"></i>Dịch vụ đã chọn
                </h5>

                <div id="dsDichVu" class="service-list container-fluid">
                  <div class="row g-3 text-center text-muted">Đang tải...</div>
                </div>
              </div>


          <!-- FOOTER -->
          <div class="modal-footer border-0 bg-white pb-4 pt-0 text-center">
            <button type="button" class="btn btn-outline-secondary px-4 py-2 rounded-pill" data-bs-dismiss="modal">
              <i class="bi bi-x-circle me-1"></i> Đóng
            </button>
            <button type="button" class="btn btn-outline-primary px-4 py-2 rounded-pill" id="btnEdit">
              <i class="bi bi-pencil-square me-1"></i> Cập nhật
            </button>
            <button type="submit" class="btn btn-book px-4 py-2 rounded-pill d-none" id="btnSave" disabled>
            Lưu thay đổi
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", () => {
  const modalEl = document.getElementById("modalChiTiet");
  const modal = new bootstrap.Modal(modalEl);
  const dsDiv = document.getElementById("dsDichVu");
  const inputTime = document.getElementById("NgayGioHen");
  const inputNote = document.getElementById("GhiChu");
  const btnEdit = document.getElementById("btnEdit");
  const btnSave = document.getElementById("btnSave");
  const contentModal = document.getElementById("contentModal");
  const loading = document.getElementById("loading");

  // 👉 Xem chi tiết
  document.querySelectorAll(".btnChiTiet").forEach(btn => {
    btn.addEventListener("click", async () => {
      const id = btn.closest("tr").dataset.id;
      loading.style.display = "block";
      contentModal.style.display = "none";
      modal.show();

      try {
        const res = await fetch(`router.php?controller=booking&action=getDetail&id=${id}`);
        const data = await res.json();

        if (data.status !== "success") {
          alert(data.message);
          modal.hide();
          return;
        }

        const first = data.data[0];
        document.getElementById("MaLichHen").value = id;
        document.getElementById("HoTen").value = first.HoTen;
        document.getElementById("SoDienThoai").value = first.SoDienThoai;
        inputTime.value = first.NgayGioHen.replace(" ", "T");
        inputNote.value = first.GhiChu || "";

        // 👉 Nếu lịch đã hoàn thành → ẩn nút sửa
        if (first.TrangThai === "HoanThanh" || first.TrangThai === "DaHoanThanh") {
          btnEdit.classList.add("d-none");
        } else {
          btnEdit.classList.remove("d-none");
        }

        const selected = data.data.map(d => parseInt(d.MaDichVu));
        const resDV = await fetch("router.php?controller=booking&action=getServices");
        const list = await resDV.json();

        if (list.status === "success") {
          let total = 0;
          dsDiv.innerHTML = `
            <div class="row g-3">
              ${list.data.map(d => {
                const checked = selected.includes(d.MaDichVu);
                if (checked) total += Number(d.Gia);
                return `
                  <div class="col-md-6 col-sm-12">
                    <label class="service-card d-flex align-items-center justify-content-between w-100">
                      <div class="d-flex align-items-center">
                        <input class="form-check-input service-check me-3" type="checkbox"
                               name="MaDichVu[]" value="${d.MaDichVu}"
                               data-gia="${d.Gia}" ${checked ? "checked" : ""} disabled>
                        <div>
                          <strong>${d.TenDichVu}</strong>
                        </div>
                      </div>
                    </label>
                  </div>`;
              }).join("")}
            </div>`;
        }

        loading.style.display = "none";
        contentModal.style.display = "block";
      } catch (e) {
        alert("⚠️ Lỗi tải dữ liệu lịch hẹn!");
        modal.hide();
      }
    });
  });

  // 👉 Chuyển sang chế độ chỉnh sửa
  btnEdit.addEventListener("click", () => {
    inputTime.readOnly = false;
    inputNote.readOnly = false;
    btnEdit.classList.add("d-none");
    btnSave.classList.remove("d-none");
    btnSave.disabled = false;
    dsDiv.querySelectorAll("input[type='checkbox']").forEach(cb => cb.disabled = false);
  });

  // 👉 Lưu thay đổi
  document.getElementById("formCapNhat").addEventListener("submit", async e => {
    e.preventDefault();
    const form = new FormData(e.target);

    let total = 0;
    dsDiv.querySelectorAll("input[type='checkbox']").forEach(cb => {
      if (cb.checked) total += Number(cb.dataset.gia);
    });
    if (total === 0) return alert("⚠️ Vui lòng chọn ít nhất 1 dịch vụ!");

    form.append("TongTien", total);
    const res = await fetch("router.php?controller=booking&action=update", {
      method: "POST",
      body: form
    });
    const data = await res.json();
    alert(data.message);
    if (data.status === "success") location.reload();
  });

  // 👉 Reset modal khi đóng
  modalEl.addEventListener("hidden.bs.modal", () => {
    btnEdit.classList.remove("d-none");
    btnSave.classList.add("d-none");
    btnSave.disabled = true;
    inputTime.readOnly = true;
    inputNote.readOnly = true;
    dsDiv.querySelectorAll("input[type='checkbox']").forEach(cb => cb.disabled = true);
  });

  // 👉 Xử lý hủy lịch
  document.addEventListener("click", async (e) => {
    if (e.target.closest(".btnHuy")) {
      const btn = e.target.closest(".btnHuy");
      const id = btn.closest("tr").dataset.id;
      if (!confirm("⚠️ Bạn có chắc muốn hủy lịch hẹn này không?")) return;

      try {
        const res = await fetch(`router.php?controller=booking&action=delete&id=${id}`);
        const data = await res.json();
        alert(data.message);
        if (data.status === "success") location.reload();
      } catch (err) {
        alert("❌ Lỗi kết nối khi hủy lịch hẹn!");
      }
    }
  });
});
</script>



<style>
.table thead th { text-align:center; vertical-align:middle; }
.table td { vertical-align:middle; }
.modal .form-check-label { font-size: 0.9rem; }
</style>
