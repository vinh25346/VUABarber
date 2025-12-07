<h2 class="mb-4">Chi tiết lịch hẹn #<?= $appointment['MaLichHen'] ?></h2>

<p><strong>Khách hàng:</strong> <?= $appointment['HoTen'] ?></p>
<p><strong>SĐT:</strong> <?= $appointment['SoDienThoai'] ?></p>
<p><strong>Ngày giờ hẹn:</strong> <?= $appointment['NgayGioHen'] ?></p>
<p><strong>Trạng thái:</strong> <?= $appointment['TrangThai'] ?></p>

<h4 class="mt-4">Danh sách dịch vụ</h4>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Mã CT</th>
            <th>Mã dịch vụ</th>
            <th>Đơn giá</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($details as $d): ?>
        <tr>
            <td><?= $d['MaCT'] ?></td>
            <td><?= $d['MaDichVu'] ?></td>
            <td><?= number_format($d['DonGia']) ?> đ</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="index.php?page=appointments" class="btn btn-secondary mt-3">Quay lại</a>
