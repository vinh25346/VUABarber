<h2 class="mb-4">Chi tiết đơn hàng #<?= $order['MaDonHang'] ?></h2>

<div class="card p-3 mb-4">
    <h5>Thông tin khách hàng</h5>
    <p><strong>Họ tên:</strong> <?= $order['HoTen'] ?></p>
    <p><strong>Số điện thoại:</strong> <?= $order['SoDienThoai'] ?></p>
    <p><strong>Địa chỉ:</strong> <?= $order['DiaChiGiaoHang'] ?></p>
    <p><strong>Ngày đặt:</strong> <?= $order['NgayDat'] ?></p>
    <p><strong>Phương thức thanh toán:</strong> <?= $order['PhuongThucThanhToan'] ?></p>
</div>

<table class="table table-bordered text-center align-middle">
    <thead class="table-info">
        <tr>
            <th>Sản phẩm</th>
            <th>Số lượng</th>
            <th>Đơn giá</th>
            <th>Thành tiền</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($details as $d): ?>
        <tr>
            <td><?= $d['TenSanPham'] ?></td>
            <td><?= $d['SoLuong'] ?></td>
            <td><?= number_format($d['DonGia']) ?> đ</td>
            <td class="fw-bold text-primary"><?= number_format($d['ThanhTien']) ?> đ</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="index.php?page=orders" class="btn btn-secondary mt-3">Quay lại</a>
