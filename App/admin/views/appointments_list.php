<h2 class="mb-4">Quản lý lịch hẹn</h2>

<table class="table table-bordered table-hover text-center align-middle">
    <thead class="table-primary">
        <tr>
            <th>Mã</th>
            <th>Khách hàng</th>
            <th>Nhân viên</th>
            <th>Ngày giờ hẹn</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($appointments as $a): ?>
        <tr>
            <td>#<?= $a['MaLichHen'] ?></td>
            <td><?= $a['HoTen'] ?></td>
            <td>
                <?php if (!empty($a['TenNhanVien'])): ?>
                    <span class="text-success fw-bold"><?= htmlspecialchars($a['TenNhanVien']) ?></span>
                <?php else: ?>
                    <span class="text-muted">Chưa có</span>
                <?php endif; ?>
            </td>
            <td><?= date('d/m/Y H:i', strtotime($a['NgayGioHen'])) ?></td>
            <td class="fw-bold text-primary"><?= number_format($a['TongTien']) ?> đ</td>

            <td>
                <?php if ($a['TrangThai'] == 'DaXacNhan'): ?>
                    <span class="badge bg-success">Đã xác nhận</span>
                <?php elseif ($a['TrangThai'] == 'DaHuy'): ?>
                    <span class="badge bg-danger">Đã hủy</span>
                <?php elseif ($a['TrangThai'] == 'HoanThanh'): ?>
                    <span class="badge bg-success">Hoàn Thành</span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark">Chờ xác nhận</span>
                <?php endif; ?>
            </td>

            <td>
                <?php if ($a['TrangThai'] == 'ChoXacNhan'): ?>
                    <a href="index.php?page=appointment_confirm&id=<?= $a['MaLichHen'] ?>" 
                       class="btn btn-success btn-sm">Xác nhận</a>
                    <a href="index.php?page=appointment_cancel&id=<?= $a['MaLichHen'] ?>" 
                       class="btn btn-danger btn-sm">Hủy</a>

                <?php elseif ($a['TrangThai'] == 'DaXacNhan'): ?>
                    <form action="index.php?page=appointment_assign" method="POST" class="d-inline-block">
                        <input type="hidden" name="MaLichHen" value="<?= $a['MaLichHen'] ?>">
                        <select name="MaNhanVien" class="form-select form-select-sm d-inline w-auto">
                            <?php foreach ($staffs as $nv): ?>
                                <option value="<?= $nv['MaNhanVien'] ?>"><?= $nv['HoTen'] ?> (<?= $nv['ChucVu'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-primary btn-sm">Phân công</button>
                    </form>

                    <a href="index.php?page=appointment_detail&id=<?= $a['MaLichHen'] ?>" 
                       class="btn btn-info btn-sm">Chi tiết</a>
                <?php else: ?>
                    <em class="text-muted">Không có hành động</em>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
