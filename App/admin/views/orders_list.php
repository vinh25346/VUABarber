<h2 class="mb-4">Quản lý đơn hàng</h2>

<table class="table table-bordered table-hover text-center align-middle">
    <thead class="table-primary">
        <tr>
            <th>Mã</th>
            <th>Khách hàng</th>
            <th>SĐT</th>
            <th>Ngày đặt</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Thanh toán</th>
            <th>Hành động</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td>#<?= $o['MaDonHang'] ?></td>
            <td><?= $o['HoTen'] ?></td>
            <td><?= $o['SoDienThoai'] ?></td>
            <td><?= $o['NgayDat'] ?></td>
            <td class="fw-bold text-primary"><?= number_format($o['TongTien']) ?> đ</td>

            <td>
                <?php if ($o['TrangThai'] == 'ChoXacNhan'): ?>
                    <span class="badge bg-warning">Chờ xác nhận</span>
                <?php elseif ($o['TrangThai'] == 'DaThanhToan'): ?>
                    <span class="badge bg-success">Đã thanh toán</span>
                <?php else: ?>
                    <span class="badge bg-danger">Đã hủy</span>
                <?php endif; ?>
            </td>

            <td><?= $o['PhuongThucThanhToan'] ?></td>

            <td>
                <a href="index.php?page=order_detail&id=<?= $o['MaDonHang'] ?>" class="btn btn-info btn-sm">Chi tiết</a>

                <?php if ($o['TrangThai'] != 'DaHuy'): ?>
                    <a onclick="return confirm('Xác nhận hủy đơn?')"
                       href="index.php?page=order_cancel&id=<?= $o['MaDonHang'] ?>"
                       class="btn btn-danger btn-sm">Hủy</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php if ($totalPages > 1): ?>
<nav>
    <ul class="pagination justify-content-center">

        <!-- PREVIOUS -->
        <li class="page-item <?= ($page <= 1 ? 'disabled' : '') ?>">
            <a class="page-link" href="index.php?page=orders&p=<?= $page - 1 ?>">«</a>
        </li>

        <!-- PAGE NUMBERS -->
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($page == $i ? 'active' : '') ?>">
                <a class="page-link" href="index.php?page=orders&p=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <!-- NEXT -->
        <li class="page-item <?= ($page >= $totalPages ? 'disabled' : '') ?>">
            <a class="page-link" href="index.php?page=orders&p=<?= $page + 1 ?>">»</a>
        </li>

    </ul>
</nav>
<?php endif; ?>
