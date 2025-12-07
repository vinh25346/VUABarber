<div class="container my-5 text-center">
    <h2 class="text-success fw-bold"> Đặt hàng thành công!</h2>
    <p class="mt-3">Cảm ơn bạn đã mua hàng tại VuaBarber.</p>

    <h4 class="mt-4 text-primary">
        Mã đơn hàng của bạn: <strong>#<?= $_GET['donhang'] ?? '' ?></strong>
    </h4>

    <a href="index.php?page=home" class="btn btn-primary mt-4">Quay lại trang chủ</a>
</div>
