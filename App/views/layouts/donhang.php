<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['user'])) {
  echo "<script>alert('Vui lòng đăng nhập để xem đơn hàng của bạn!');window.location.href='index.php?controller=auth';</script>";
  exit;
}

$maNguoiDung = $_SESSION['user']['id'];

// Lấy danh sách đơn hàng của người dùng
$sql = "SELECT * FROM donhang WHERE MaNguoiDung = ? ORDER BY NgayDat DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$maNguoiDung]);
$donhang = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="container my-5">
  <h2 class="fw-bold mb-4 text-center text-primary">ĐƠN HÀNG CỦA BẠN</h2>

  <?php if (empty($donhang)): ?>
    <div class="text-center text-muted py-5">
      <p>Bạn chưa có đơn hàng nào.</p>
      <a href="index.php?page=shop" class="btn btn-primary mt-3">← Mua sắm ngay</a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle text-center">
        <thead class="table-primary">
          <tr>
            <th>Mã đơn</th>
            <th>Ngày đặt</th>
            <th>Họ tên</th>
            <th>SĐT</th>
            <th>Địa chỉ</th>
            <th>Tổng tiền</th>
            <th>Phương thức</th>
            <th>Trạng thái</th>
            <th>Ghi chú</th>
            <th>Thao tác</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($donhang as $dh): ?>
          <tr data-id="<?= $dh['MaDonHang'] ?>">
            <td>#<?= $dh['MaDonHang'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($dh['NgayDat'])) ?></td>
            <td><?= htmlspecialchars($dh['HoTen'] ?? 'Không có') ?></td>
            <td><?= htmlspecialchars($dh['SoDienThoai'] ?? 'Không có') ?></td>
            <td><?= htmlspecialchars($dh['DiaChiGiaoHang'] ?? 'Chưa có địa chỉ') ?></td>
            <td class="fw-bold text-primary"><?= number_format($dh['TongTien'], 0, ',', '.') ?>đ</td>
            <td><?= htmlspecialchars($dh['PhuongThucThanhToan']) ?></td>
            <td>
              <?php
                $badge = 'bg-info'; // Chờ xác nhận
                if ($dh['TrangThai'] === 'DaThanhToan') $badge = 'bg-success'; // xanh lá
                elseif ($dh['TrangThai'] === 'DaHuy') $badge = 'bg-danger'; // đỏ
              ?>
              <span class="badge <?= $badge ?>"><?= htmlspecialchars($dh['TrangThai']) ?></span>
            </td>
            <td><?= htmlspecialchars($dh['GhiChu'] ?? '(Không có)') ?></td>
            <td>
              <button class="btn btn-outline-primary btn-sm btnChiTiet" title="Xem chi tiết">
                <i class="bi bi-eye"></i>Chi tiết
              </button>
              <button class="btn btn-outline-primary btn-sm btnCapNhat" title="Cập nhật đơn">
                <i class="bi bi-pencil-square"></i> Cập nhật
              </button>
              <button class="btn btn-outline-danger btn-sm btnHuy" title="Hủy đơn hàng">
                <i class="bi bi-x-circle"></i>Hủy
              </button>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<!-- MODAL CHI TIẾT -->
<div class="modal fade" id="modalChiTietDon" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-primary text-white border-0">
        <h4 class="modal-title fw-bold w-100 text-center"> CHI TIẾT ĐƠN HÀNG</h4>
        <button type="button" class="btn-close btn-close-white position-absolute end-0 me-3" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4 bg-white">
        <div id="loadingDH" class="text-center py-4 text-muted">
          <div class="spinner-border text-primary" role="status"></div>
          <p class="mt-2">Đang tải thông tin đơn hàng...</p>
        </div>
        <div id="contentDH" style="display:none;">
          <table class="table table-bordered text-center align-middle">
            <thead class="table-primary">
              <tr>
                <th>Sản phẩm</th>
                <th>Giá</th>
                <th>SL</th>
                <th>Thành tiền</th>
              </tr>
            </thead>
            <tbody id="dsChiTiet"></tbody>
          </table>
          <h5 class="text-end mt-3 fw-bold text-primary">
            Tổng cộng: <span id="tongTienDH">0đ</span>
          </h5>
        </div>
      </div>
      <div class="modal-footer border-0 bg-white pb-3 text-center">
        <button class="btn btn-outline-primary" data-bs-dismiss="modal">Đóng</button>
      </div>
    </div>
  </div>
</div>
<!-- MODAL CẬP NHẬT ĐƠN HÀNG -->
<div class="modal fade" id="modalCapNhatDon" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-primary text-white border-0">
        <h4 class="modal-title fw-bold w-100 text-center"> CẬP NHẬT ĐƠN HÀNG</h4>
        <button type="button" class="btn-close btn-close-white position-absolute end-0 me-3" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-4 bg-white">
        <form id="formCapNhatDon">
          <input type="hidden" name="id" id="idDon">

          <div class="mb-3">
            <label class="form-label fw-bold">Họ tên</label>
            <input type="text" class="form-control" id="hoTen" name="HoTen" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Số điện thoại</label>
            <input type="text" class="form-control" id="soDienThoai" name="SoDienThoai" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Địa chỉ giao hàng</label>
            <input type="text" class="form-control" id="diaChi" name="DiaChiGiaoHang" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Ghi chú</label>
            <textarea class="form-control" id="ghiChu" name="GhiChu" rows="3"></textarea>
          </div>
        </form>
      </div>

      <div class="modal-footer border-0 bg-white pb-3 text-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        <button type="button" class="btn btn-primary" id="btnLuuCapNhat">Lưu thay đổi</button>
      </div>
    </div>
  </div>
</div>



<script>
document.addEventListener("DOMContentLoaded", () => {
  const modalChiTiet = new bootstrap.Modal(document.getElementById("modalChiTietDon"));
  const modalCapNhat = new bootstrap.Modal(document.getElementById("modalCapNhatDon"));

  const dsCT = document.getElementById("dsChiTiet");
  const loading = document.getElementById("loadingDH");
  const content = document.getElementById("contentDH");
  const tongTienEl = document.getElementById("tongTienDH");

  // 🟢 Xem chi tiết đơn hàng
  document.querySelectorAll(".btnChiTiet").forEach(btn => {
    btn.addEventListener("click", async () => {
      const id = btn.closest("tr").dataset.id;
      loading.style.display = "block";
      content.style.display = "none";
      modalChiTiet.show();

      try {
        const res = await fetch(`router.php?controller=order&action=getDetail&id=${id}`);
        const data = await res.json();

        if (data.status !== "success") {
          alert(data.message);
          modalChiTiet.hide();
          return;
        }

        let total = 0;
        dsCT.innerHTML = data.data.map(sp => {
          const thanhTien = sp.DonGia * sp.SoLuong;
          total += thanhTien;
          return `
            <tr>
              <td>${sp.TenSanPham}</td>
              <td>${Number(sp.DonGia).toLocaleString()}đ</td>
              <td>${sp.SoLuong}</td>
              <td>${thanhTien.toLocaleString()}đ</td>
            </tr>`;
        }).join("");

        tongTienEl.textContent = total.toLocaleString() + "đ";
        loading.style.display = "none";
        content.style.display = "block";
      } catch (err) {
        alert("⚠️ Lỗi tải chi tiết đơn hàng!");
        modalChiTiet.hide();
      }
    });
  });

  // ✏️ Cập nhật đơn hàng (hiện popup)
  document.querySelectorAll(".btnCapNhat").forEach(btn => {
    btn.addEventListener("click", () => {
      const row = btn.closest("tr");
      const id = row.dataset.id;

      document.getElementById("idDon").value = id;
      document.getElementById("hoTen").value = row.children[2].textContent.trim();
      document.getElementById("soDienThoai").value = row.children[3].textContent.trim();
      document.getElementById("diaChi").value = row.children[4].textContent.trim();
      document.getElementById("ghiChu").value = row.children[8].textContent.trim();

      modalCapNhat.show();
    });
  });

  // 💾 Lưu cập nhật đơn hàng
  document.getElementById("btnLuuCapNhat").addEventListener("click", async () => {
    const form = document.getElementById("formCapNhatDon");
    const formData = new FormData(form);

    try {
      const res = await fetch(`router.php?controller=order&action=update`, {
        method: "POST",
        body: formData
      });

      const data = await res.json();
      alert(data.message);
      if (data.status === "success") location.reload();
    } catch {
      alert("❌ Lỗi khi cập nhật đơn hàng!");
    }
  });

  document.querySelectorAll(".btnHuy").forEach(btn => {
    btn.addEventListener("click", async () => {
      const id = btn.closest("tr").dataset.id;
      if (!confirm("Bạn có chắc muốn hủy đơn hàng này không?")) return;

      try {
        const res = await fetch(`router.php?controller=order&action=cancel&id=${id}`);
        const data = await res.json();
        alert(data.message);
        if (data.status === "success") location.reload();
      } catch {
        alert("❌ Lỗi kết nối máy chủ!");
      }
    });
  });
});
</script>



<style>
.table thead th { text-align:center; vertical-align:middle; }
.table td { vertical-align:middle; }
.badge { font-size: 0.85rem; }

.table td:last-child {
  white-space: nowrap;
}

.table td .btn {
  margin: 2px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 0.85rem;
}

.table td .btn i {
  margin-right: 4px;
}

.table-responsive {
  overflow-x: auto;
}
</style>
