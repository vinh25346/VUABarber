<h2 class="mb-4">Quản lý nhân viên</h2>
<a href="index.php?page=nhanvien_add" class="btn btn-primary mb-3">Thêm nhân viên</a>

<table class="table table-bordered table-hover text-center align-middle">
    <thead class="table-primary">
        <tr>
            <th>#</th>
            <th>Họ tên</th>
            <th>Giới tính</th>
            <th>SĐT</th>
            <th>Chức vụ</th>
            <th>Lương</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($nhanviens as $nv): ?>
        <tr>
            <td><?= $nv['MaNhanVien'] ?></td>
            <td><?= htmlspecialchars($nv['HoTen']) ?></td>
            <td><?= $nv['GioiTinh'] ?></td>
            <td><?= $nv['SoDienThoai'] ?></td>
            <td><?= $nv['ChucVu'] ?></td>
            <td><?= number_format($nv['Luong']) ?>đ</td>
            <td>
                <?php if ($nv['TrangThai'] == 'DangLam'): ?>
                    <span class="badge bg-success">Đang làm</span>
                <?php elseif ($nv['TrangThai'] == 'TamNghi'): ?>
                    <span class="badge bg-warning text-dark">Tạm nghỉ</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Nghỉ làm</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="index.php?page=nhanvien_edit&id=<?= $nv['MaNhanVien'] ?>" class="btn btn-sm btn-info">Sửa</a>
                <a href="index.php?page=nhanvien_delete&id=<?= $nv['MaNhanVien'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa nhân viên này?')">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
