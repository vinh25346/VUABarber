<?php
require_once __DIR__ . '/../../config/config.php';

if (!isset($_GET['id'])) {
  die("Không tìm thấy sản phẩm.");
}

$id = (int)$_GET['id'];

// 🔹 Lấy thông tin sản phẩm
$stmt = $pdo->prepare("SELECT * FROM sanpham WHERE MaSanPham = ?");
$stmt->execute([$id]);
$sp = $stmt->fetch();

if (!$sp) {
  die("Sản phẩm không tồn tại.");
}

// 🔹 Lấy sản phẩm liên quan (cùng danh mục)
$related = $pdo->prepare("
  SELECT * 
  FROM sanpham 
  WHERE BINARY TRIM(DanhMuc) = BINARY TRIM(?) 
    AND MaSanPham != ? 
    AND TrangThai = 1 
  ORDER BY RAND() 
  LIMIT 4
");
$related->execute([$sp['DanhMuc'], $id]);
$related_products = $related->fetchAll();
?>

<section class="container my-5">
  <div class="row g-5 align-items-center">
    <!-- Ảnh sản phẩm -->
    <div class="col-md-5 text-center">
      <img src="public/images/<?= htmlspecialchars($sp['HinhAnh']) ?>" 
           alt="<?= htmlspecialchars($sp['TenSanPham']) ?>" 
           class="img-fluid rounded shadow-lg">
    </div>

    <!-- Thông tin sản phẩm -->
    <div class="col-md-7">
      <h2 class="fw-bold mb-3"><?= htmlspecialchars($sp['TenSanPham']) ?></h2>

      <?php if (!empty($sp['DanhMuc'])): ?>
        <p class="text-muted mb-2">
          <strong>Danh mục:</strong> <?= htmlspecialchars($sp['DanhMuc']) ?>
        </p>
      <?php endif; ?>

      <p class="text-primary fs-4 fw-bold mb-3">
        <?= number_format($sp['Gia'], 0, ',', '.') ?> VNĐ
      </p>

      <p class="mb-3">
        <?= nl2br(htmlspecialchars($sp['MoTa'])) ?>
      </p>

      <!-- Tình trạng & số lượng -->
      <p class="text-muted mb-2">
        <strong>Tình trạng:</strong>
        <?= $sp['SoLuong'] > 0 ? '<span class="text-success">Còn hàng</span>' : '<span class="text-danger">Hết hàng</span>' ?>
      </p>
      <?php if ($sp['SoLuong'] > 0): ?>
        <p class="text-muted mb-3">
          <strong>Số lượng còn lại:</strong> <?= (int)$sp['SoLuong'] ?>
        </p>
      <?php endif; ?>

      <!-- Chọn số lượng -->
      <?php if ($sp['SoLuong'] > 0): ?>
        <div class="d-flex align-items-center mb-4">
          <label class="me-3 fw-bold">Số lượng:</label>
          <div class="quantity-selector d-flex align-items-center">
            <button type="button" class="btn btn-outline-secondary btn-sm" id="qty-minus">−</button>
            <input type="number" id="quantity" value="1" min="1" max="<?= (int)$sp['SoLuong'] ?>" 
                   class="form-control text-center mx-2" style="width:70px">
            <button type="button" class="btn btn-outline-secondary btn-sm" id="qty-plus">+</button>
          </div>
        </div>
      <?php endif; ?>

      <!-- Nút hành động -->
      <div class="d-flex flex-wrap gap-3 mt-3">
  <button id="addToCartBtn" class="btn btn-primary px-4 py-2">
    Thêm vào giỏ hàng
  </button>
  <button id="buyNowBtn" class="btn btn-success px-4 py-2">
    Mua ngay
</button>

</div>
    </div>
  </div>
  <!--  Quyền lợi & Hotline -->
<div class="mt-5 product-benefits">
  <div class="benefit-box">
    <i class="bi bi-stars"></i> <span>Mua 1 hưởng 5 đặc quyền</span>
  </div>
  <div class="benefit-box">
    <i class="bi bi-cash-stack"></i> <span>Chính sách hoàn tiền 120%</span>
  </div>
  <div class="benefit-box">
    <i class="bi bi-shield-check"></i> <span>Chất lượng sản phẩm cao cấp</span>
  </div>
  <div class="benefit-box">
    <i class="bi bi-headset"></i> <span>Tổng đài tư vấn mọi lúc mọi nơi</span>
  </div>
  <div class="benefit-box">
    <i class="bi bi-truck"></i> <span>An toàn chuẩn giao vận quốc tế</span>
  </div>

  <div class="hotline-box mt-3 text-center">
    <i class="bi bi-telephone-fill me-2"></i> 
    <span class="fw-bold">Hotline đặt hàng</span><br>
    <span class="hotline-number">0909.123.456</span>
  </div>
</div>


  <!-- Sản phẩm liên quan -->
  <?php if ($related_products): ?>
    <hr class="my-5">
    <h4 class="fw-bold mb-4">Sản phẩm cùng danh mục (<?= htmlspecialchars($sp['DanhMuc']) ?>)</h4>
    <div class="row g-4">
      <?php foreach ($related_products as $rel): ?>
        <div class="col-6 col-md-3">
          <a href="index.php?page=chitiet_sanpham&id=<?= $rel['MaSanPham'] ?>" class="text-decoration-none text-dark">
            <div class="related-card border rounded p-3 text-center h-100 hover-shadow">
              <img src="public/images/<?= htmlspecialchars($rel['HinhAnh']) ?>" 
                   alt="<?= htmlspecialchars($rel['TenSanPham']) ?>" 
                   class="img-fluid rounded mb-2">
              <h6 class="fw-bold"><?= htmlspecialchars($rel['TenSanPham']) ?></h6>
              <p class="text-warning fw-bold mb-0">
                <?= number_format($rel['Gia'], 0, ',', '.') ?> VNĐ
              </p>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <hr class="my-5">
    <p class="text-muted">Không có sản phẩm cùng danh mục khác.</p>
  <?php endif; ?>
</section>

<!-- JS tăng giảm số lượng -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const minus = document.getElementById("qty-minus");
  const plus = document.getElementById("qty-plus");
  const input = document.getElementById("quantity");
  const addBtn = document.getElementById("addToCartBtn");

  if (minus && plus && input) {
    minus.addEventListener("click", () => {
      let val = parseInt(input.value) || 1;
      if (val > 1) input.value = val - 1;
    });

    plus.addEventListener("click", () => {
      let val = parseInt(input.value) || 1;
      let max = parseInt(input.max);
      if (val < max) input.value = val + 1;
    });
  }

  //thêm giỏ hàng
  if (addBtn) {
    addBtn.addEventListener("click", async () => {
      const quantity = parseInt(input.value);
      const formData = new FormData();
      formData.append("action", "add");
      formData.append("id", <?= $sp['MaSanPham'] ?>);
      formData.append("ten", "<?= htmlspecialchars($sp['TenSanPham']) ?>");
      formData.append("gia", <?= $sp['Gia'] ?>);
      formData.append("hinhanh", "<?= htmlspecialchars($sp['HinhAnh']) ?>");
      formData.append("soluong", quantity);

      const res = await fetch("App/controllers/cart_action.php", {
        method: "POST",
        body: formData
      });

      const data = await res.json();
      if (data.success) {
        showToast("Đã thêm vào giỏ hàng!", "success");

        // Cập nhật số lượng trên navbar nếu có
        const badge = document.querySelector(".badge.bg-primary");
        if (badge) badge.textContent = data.total;
      } else {
        showToast("❌ Lỗi khi thêm giỏ hàng!", "error");
      }
    });
  }
});

// Hiện thông báo góc phải
function showToast(message, type = "success") {
  const toast = document.createElement("div");
  toast.textContent = message;
  toast.className = `cart-toast ${type}`;
  document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 2500);
}
// NÚT MUA NGAY
const buyNowBtn = document.getElementById("buyNowBtn");

if (buyNowBtn) {
    buyNowBtn.addEventListener("click", () => {

        const quantity = parseInt(document.getElementById("quantity").value) || 1;

        // Chuyển sang trang thanh toán với sản phẩm này
        const url = `index.php?page=thanhtoan&buy=<?= $sp['MaSanPham'] ?>&qty=${quantity}`;

        window.location.href = url;
    });
}

</script>

<style>
.cart-toast {
  position: fixed;
  top: 20px;
  right: 20px;
  background: #0d6efd;
  color: white;
  padding: 12px 20px;
  border-radius: 6px;
  z-index: 9999;
  box-shadow: 0 4px 8px rgba(0,0,0,0.15);
  animation: fadeIn 0.4s ease;
}
.cart-toast.error { background: #dc3545; }
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
