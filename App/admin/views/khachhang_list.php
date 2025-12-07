<h2 class="mb-4">Quản lý khách hàng</h2>

<table class="table table-bordered table-hover text-center align-middle">
    <thead class="table-primary">
        <tr>
            <th>#</th>
            <th>Tên đăng nhập</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>Ngày tạo</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($customers)): ?>
            <tr><td colspan="7" class="text-muted py-4">Không có khách hàng nào</td></tr>
        <?php else: ?>
            <?php foreach ($customers as $c): ?>
                <tr>
                    <td><?= $c['MaNguoiDung'] ?></td>
                    <td><?= htmlspecialchars($c['TenDangNhap']) ?></td>
                    <td><?= htmlspecialchars($c['HoTen']) ?></td>
                    <td><?= htmlspecialchars($c['Email']) ?></td>
                    <td><?= $c['NgayTao'] ?></td>
                    <td>
                        <?php if ($c['TrangThai'] == 'BiChan'): ?>
                            <span class="badge bg-danger">Bị chặn</span>
                        <?php else: ?>
                            <span class="badge bg-success">Hoạt động</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($c['TrangThai'] == 'HoatDong'): ?>
                            <a href="index.php?page=khachhang_block&id=<?= $c['MaNguoiDung'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Bạn có chắc muốn chặn tài khoản này?')">
                               Chặn
                            </a>
                        <?php else: ?>
                            <a href="index.php?page=khachhang_unblock&id=<?= $c['MaNguoiDung'] ?>" 
                               class="btn btn-success btn-sm"
                               onclick="return confirm('Bạn có chắc muốn mở khóa tài khoản này?')">
                               Mở khóa
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php if ($totalPages > 1): ?>
<nav>
    <ul class="pagination justify-content-center">

        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="index.php?page=khachhang&p=<?= $page - 1 ?>">« Trước</a>
        </li>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                <a class="page-link" href="index.php?page=khachhang&p=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <!-- Trang sau -->
        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
            <a class="page-link" href="index.php?page=khachhang&p=<?= $page + 1 ?>">Sau »</a>
        </li>

    </ul>
</nav>
<?php endif; ?>
