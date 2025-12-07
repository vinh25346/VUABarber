<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/config.php";

if (!isset($_SESSION['user'])) {
    echo "<div class='container my-5 text-center'>
            <h4 class='text-danger'>⚠ Bạn cần đăng nhập để thanh toán!</h4>
            <a href='index.php?page=login' class='btn btn-primary mt-3'>Đăng nhập ngay</a>
          </div>";
    exit;
}

$MaNguoiDung = $_SESSION['user']['id'];

$stmt = $pdo->prepare("SELECT HoTen, SoDienThoai, DiaChi FROM thongtinkhachhang WHERE MaNguoiDung = ?");
$stmt->execute([$MaNguoiDung]);
$userInfo = $stmt->fetch(PDO::FETCH_ASSOC);

$HoTen = $userInfo['HoTen'] ?? "";
$SoDienThoai = $userInfo['SoDienThoai'] ?? "";
$DiaChi = $userInfo['DiaChi'] ?? "";

$cart = [];

if (isset($_GET['buy'])) {
    $MaSP = (int)$_GET['buy'];
    $qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;

    $stmt = $pdo->prepare("SELECT * FROM sanpham WHERE MaSanPham = ?");
    $stmt->execute([$MaSP]);
    $sp = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($sp) {
        $cart[$MaSP] = [
            'id' => $MaSP,
            'ten' => $sp['TenSanPham'],
            'gia' => $sp['Gia'],
            'hinhanh' => $sp['HinhAnh'],
            'soluong' => $qty
        ];
        $_SESSION['buy_now'] = $cart;
    }
} else {
    $cart = $_SESSION['cart'] ?? [];
}

if (empty($cart)) {
    echo "<div class='container my-5 text-center'>
            <h3 class='text-danger'>Giỏ hàng trống!</h3>
            <a href='index.php?page=shop' class='btn btn-primary mt-3'>← Quay lại cửa hàng</a>
          </div>";
    exit;
}

$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['gia'] * $item['soluong'];
}
$vat = $subtotal * 0.10;
$total = $subtotal + $vat;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['checkout'] = [
        'HoTen' => $_POST['HoTen'] ?? '',
        'SoDienThoai' => $_POST['SoDienThoai'] ?? '',
        'DiaChiGiaoHang' => $_POST['DiaChiGiaoHang'] ?? '',
        'GhiChu' => $_POST['GhiChu'] ?? ''
    ];
}
?>

<div class="container my-5">
    <h2 class="fw-bold text-primary text-center mb-4">Thanh toán đơn hàng</h2>
    <div class="row">
        <div class="col-lg-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Sản phẩm của bạn</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($cart as $item): ?>
                        <div class="d-flex align-items-center border-bottom pb-3 mb-3">
                            <img src="public/images/<?= $item['hinhanh'] ?>" class="rounded" style="width:70px;height:70px;object-fit:cover;">
                            <div class="ms-3 flex-grow-1">
                                <h6 class="fw-bold mb-1"><?= htmlspecialchars($item['ten']) ?></h6>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-secondary qty-minus" data-id="<?= $item['id'] ?>">−</button>
                                    <input type="number" min="1" class="form-control text-center qty-input" data-id="<?= $item['id'] ?>" value="<?= $item['soluong'] ?>" style="width:60px;">
                                    <button type="button" class="btn btn-sm btn-outline-secondary qty-plus" data-id="<?= $item['id'] ?>">+</button>
                                </div>
                                <p class="mb-0 text-muted mt-1">Giá: <?= number_format($item['gia']) ?>đ</p>
                            </div>
                            <h6 class="fw-bold text-primary item-total" data-id="<?= $item['id'] ?>" data-price="<?= $item['gia'] ?>"><?= number_format($item['gia'] * $item['soluong']) ?>đ</h6>
                        </div>
                    <?php endforeach; ?>
                    <a href="index.php?page=shop" class="btn btn-outline-primary w-100 fw-bold mt-3">← Quay lại mua sắm</a>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Thông tin giao hàng</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <p class="d-flex justify-content-between"><span>Tạm tính:</span><strong id="subtotal"><?= number_format($subtotal) ?>đ</strong></p>
                        <p class="d-flex justify-content-between"><span>VAT (10%):</span><strong id="vat"><?= number_format($vat) ?>đ</strong></p>
                        <h4 class="d-flex justify-content-between text-success"><span>Tổng cộng:</span><strong id="grandtotal"><?= number_format($total) ?>đ</strong></h4>
                    </div>

                    <form id="checkoutForm" action="checkout.php" method="POST">
                        <input type="hidden" name="tongtien" value="<?= (int)$total ?>">
                        <input type="hidden" name="MaNguoiDung" value="<?= $MaNguoiDung ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Họ và tên</label>
                            <input type="text" name="HoTen" value="<?= $HoTen ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Số điện thoại</label>
                            <input type="text" name="SoDienThoai" value="<?= $SoDienThoai ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Địa chỉ giao hàng</label>
                            <input type="text" name="DiaChiGiaoHang" value="<?= $DiaChi ?>" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Phương thức thanh toán</label>
                            <select name="PhuongThucThanhToan" id="method" class="form-select" required>
                                <option value="COD">COD</option>
                                <option value="MOMO">MOMO - Đang bảo trì</option>
                                <option value="VNPAY">VNPAY</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Ghi chú</label>
                            <textarea name="GhiChu" class="form-control" rows="3"></textarea>
                        </div>

                        <button type="button" onclick="handlePayment()" class="btn btn-success w-100 fw-bold py-2">✔ Xác nhận đặt hàng</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        function updateTotals() {
            let subtotal = 0;
            document.querySelectorAll(".item-total").forEach(el => {
                let price = parseInt(el.dataset.price);
                let id = el.dataset.id;
                let qty = parseInt(document.querySelector(`.qty-input[data-id="${id}"]`).value);
                let total = price * qty;
                el.textContent = total.toLocaleString("vi-VN") + "đ";
                subtotal += total;
            });
            let vat = subtotal * 0.10;
            let grand = subtotal + vat;
            document.getElementById("subtotal").textContent = subtotal.toLocaleString("vi-VN") + "đ";
            document.getElementById("vat").textContent = vat.toLocaleString("vi-VN") + "đ";
            document.getElementById("grandtotal").textContent = grand.toLocaleString("vi-VN") + "đ";
        }

        document.querySelectorAll(".qty-plus").forEach(btn => btn.addEventListener("click", () => {
            let id = btn.dataset.id;
            let input = document.querySelector(`.qty-input[data-id="${id}"]`);
            input.value = parseInt(input.value) + 1;
            updateTotals();
        }));

        document.querySelectorAll(".qty-minus").forEach(btn => btn.addEventListener("click", () => {
            let id = btn.dataset.id;
            let input = document.querySelector(`.qty-input[data-id="${id}"]`);
            let qty = parseInt(input.value);
            if (qty > 1) {
                input.value = qty - 1;
                updateTotals();
            }
        }));

        document.querySelectorAll(".qty-input").forEach(inp => inp.addEventListener("input", () => {
            if (inp.value < 1) inp.value = 1;
            updateTotals();
        }));
    });

    function handlePayment() {
        let method = document.getElementById("method").value;
        let form = document.getElementById("checkoutForm");

        // Nếu chọn VNPay thì lưu dữ liệu form vào session qua Ajax trước khi chuyển hướng
        if (method === "VNPAY") {
            const formData = new FormData(form);

            fetch("vnpay_php/vnpay_save_session.php", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.text())
                .then(() => {
                    form.action = "vnpay_php/vnpay_create_payment.php";
                    form.method = "POST";
                    form.submit();
                })
                .catch(err => {
                    alert("Lỗi khi lưu thông tin thanh toán!");
                    console.error(err);
                });
        } else if (method === "MOMO") {
            new bootstrap.Modal(document.getElementById('momoModal')).show();
        } else {
            form.submit();
        }
    }
</script>