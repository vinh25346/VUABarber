<h2 class="mb-4 text-primary"><i class="bi bi-calendar-check"></i> Lịch hẹn được phân công</h2>

<table class="table table-hover table-bordered align-middle text-center shadow-sm bg-white">
    <thead class="table-primary">
        <tr>
            <th>Mã</th>
            <th>Khách hàng</th>
            <th>SĐT</th>
            <th>Ngày giờ hẹn</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($lichhen)): ?>
            <?php foreach ($lichhen as $l): ?>
                <tr>
                    <td>#<?= $l['MaLichHen'] ?></td>
                    <td><?= htmlspecialchars($l['HoTen']) ?></td>
                    <td><?= htmlspecialchars($l['SoDienThoai']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($l['NgayGioHen'])) ?></td>
                    <td class="fw-bold text-success"><?= number_format($l['TongTien']) ?> đ</td>
                    <td>
                        <?php if ($l['TrangThai'] == 'DaXacNhan'): ?>
                            <span class="badge bg-warning text-dark">Đã xác nhận</span>
                        <?php elseif ($l['TrangThai'] == 'HoanThanh'): ?>
                            <span class="badge bg-success">Hoàn thành</span>
                        <?php elseif ($l['TrangThai'] == 'DaHuy'): ?>
                            <span class="badge bg-danger">Đã hủy</span>
                        <?php else: ?>
                            <span class="badge bg-secondary"><?= $l['TrangThai'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($l['TrangThai'] == 'DaXacNhan'): ?>
                            <a href="index.php?page=hoan_thanh_lichhen&id=<?= $l['MaLichHen'] ?>"
                               class="btn btn-success btn-sm"
                               onclick="return confirm('Xác nhận hoàn thành lịch hẹn này?')">
                               <i class="bi bi-check-circle"></i> Hoàn thành
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-sm" disabled>Không khả dụng</button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center text-muted">Không có lịch hẹn nào được phân công.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
