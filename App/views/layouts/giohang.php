<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/config.php';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add') {
  $id = $_POST['id'];
  $ten = $_POST['ten'];
  $gia = $_POST['gia'];
  $soluong = (int)$_POST['soluong'];
  $hinhanh = $_POST['hinhanh'];

  if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['soluong'] += $soluong;
  } else {
    $_SESSION['cart'][$id] = [
      'ten' => $ten,
      'gia' => $gia,
      'soluong' => $soluong,
      'hinhanh' => $hinhanh
    ];
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update') {
  $id = $_POST['id'];
  $qty = max(1, (int)$_POST['soluong']);
  if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['soluong'] = $qty;
  }
  exit('updated');
}

if (isset($_GET['remove'])) {
  $id = $_GET['remove'];
  unset($_SESSION['cart'][$id]);
  header("Location: index.php?page=giohang");
  exit;
}

$cart = $_SESSION['cart'];
?>

<link rel="stylesheet" href="public/css/cart.css">

<section class="container my-5">
  <h2 class="fw-bold mb-4 text-center text-primary"> Giỏ hàng của bạn</h2>

  <?php if (empty($cart)): ?>
    <div class="text-center text-muted py-5">
      <p>Giỏ hàng trống, hãy thêm vài sản phẩm nhé!</p>
      <a href="index.php?page=shop" class="btn btn-primary mt-3">← Quay lại cửa hàng</a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle cart-table">
        <thead>
          <tr>
            <th>Sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Tổng</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php $subtotal = 0; ?>
          <?php foreach ($cart as $id => $item): 
                $total = $item['gia'] * $item['soluong'];
                $subtotal += $total;
          ?>
          <tr data-id="<?= $id ?>">
            <td class="d-flex align-items-center">
              <img src="public/images/<?= htmlspecialchars($item['hinhanh']) ?>" class="cart-img me-3">
              <strong><?= htmlspecialchars($item['ten']) ?></strong>
            </td>
            <td><?= number_format($item['gia'], 0, ',', '.') ?>đ</td>
            <td>
              <div class="quantity-control">
                <button class="btn-minus">−</button>
                <input type="number" value="<?= $item['soluong'] ?>" min="1" class="qty-input">
                <button class="btn-plus">+</button>
              </div>
            </td>
            <td class="fw-bold text-primary item-total"><?= number_format($total, 0, ',', '.') ?>đ</td>
            <td><a href="index.php?page=giohang&remove=<?= $id ?>" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php $vat = $subtotal * 0.1; ?>
    <div class="cart-summary text-end mt-4">
      <p>Tạm tính: <strong><?= number_format($subtotal, 0, ',', '.') ?>đ</strong></p>
      <p>VAT (10%): <strong><?= number_format($vat, 0, ',', '.') ?>đ</strong></p>
      <h4 class="fw-bold text-success">Tổng cộng: <?= number_format($subtotal + $vat, 0, ',', '.') ?>đ</h4>

      <div class="mt-4">
        <a href="index.php?page=shop" class="btn btn-outline-primary me-3">← Tiếp tục mua sắm</a>
        <a href="index.php?page=thanhtoan" class="btn btn-success"> Thanh toán ngay</a>
      </div>
    </div>
  <?php endif; ?>
</section>

<script>
    document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".quantity-control").forEach(ctrl => {
    const minus = ctrl.querySelector(".btn-minus");
    const plus = ctrl.querySelector(".btn-plus");
    const input = ctrl.querySelector(".qty-input");
    const row = ctrl.closest("tr");
    const id = row.dataset.id;
    const itemTotal = row.querySelector(".item-total");

    const updateCart = async (qty) => {
      // Gửi yêu cầu cập nhật
      const res = await fetch("index.php?page=giohang", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `action=update&id=${id}&soluong=${qty}`
      });

      // Cập nhật ngay trên giao diện
      const priceText = row.children[1].textContent.replace(/[^\d]/g, "");
      const price = parseInt(priceText);
      const total = price * qty;

      itemTotal.textContent = total.toLocaleString("vi-VN") + "đ";

      // Cập nhật tổng cộng (không reload)
      updateTotalSummary();
    };

    const updateTotalSummary = () => {
      let subtotal = 0;
      document.querySelectorAll(".item-total").forEach(el => {
        const val = parseInt(el.textContent.replace(/[^\d]/g, ""));
        subtotal += val;
      });

      const vat = subtotal * 0.1;
      document.querySelector(".cart-summary p strong").textContent = subtotal.toLocaleString("vi-VN") + "đ";
      document.querySelector(".cart-summary p:nth-child(2) strong").textContent = vat.toLocaleString("vi-VN") + "đ";
      document.querySelector(".cart-summary h4").textContent =
        "Tổng cộng: " + (subtotal + vat).toLocaleString("vi-VN") + "đ";
    };

    minus.addEventListener("click", () => {
      let val = parseInt(input.value);
      if (val > 1) {
        input.value = val - 1;
        updateCart(val - 1);
      }
    });

    plus.addEventListener("click", () => {
      let val = parseInt(input.value);
      input.value = val + 1;
      updateCart(val + 1);
    });

    input.addEventListener("change", () => {
      let val = Math.max(1, parseInt(input.value) || 1);
      updateCart(val);
    });
  });
});

</script>
<style>
    .cart-table {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}

.cart-table th {
  background-color: #f1f6ff;
  color: #0d6efd;
  text-align: center;
  padding: 15px;
}

.cart-table td {
  text-align: center;
  vertical-align: middle;
  padding: 12px;
}

.cart-img {
  width: 70px;
  height: 70px;
  border-radius: 8px;
  object-fit: cover;
}

.quantity-control {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 6px;
}

.quantity-control button {
  border: 1px solid #0d6efd;
  background-color: #fff;
  color: #0d6efd;
  width: 28px;
  height: 28px;
  border-radius: 6px;
  font-size: 18px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.quantity-control button:hover {
  background-color: #0d6efd;
  color: #fff;
}

.qty-input {
  width: 50px;
  text-align: center;
  border: 1px solid #ccc;
  border-radius: 6px;
  padding: 3px;
}

.cart-summary {
  border-top: 2px solid #eee;
  padding-top: 20px;
}

.qty-input::-webkit-inner-spin-button,
.qty-input::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

</style>
