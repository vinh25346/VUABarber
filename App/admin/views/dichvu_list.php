<h2 class="mb-4">Quản lý dịch vụ</h2>

<div class="mb-3">
    <a href="index.php?page=dichvu_add" class="btn btn-primary">Thêm dịch vụ</a>
</div>

<table class="table table-bordered table-hover text-center align-middle">
    <thead class="table-info">
        <tr>
            <th>Mã</th>
            <th>Tên dịch vụ</th>
            <th>Ảnh</th>
            <th>Giá</th>
            <th>Thời lượng</th>
            <th>Loại dịch vụ</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($dichvu as $dv): ?>
        <tr>
            <td><?= $dv['MaDichVu'] ?></td>
            <td><?= $dv['TenDichVu'] ?></td>
            <td><img src="public/images/<?= $dv['HinhAnh'] ?>" width="70"></td>
            <td><?= number_format($dv['Gia']) ?> đ</td>
            <td><?= $dv['ThoiLuong'] ?> phút</td>
            <td><?= $dv['TenLoai'] ?></td>
            <td><?= $dv['TrangThai'] ? "Hiển thị" : "Ẩn" ?></td>
            <td>
                <a href="index.php?page=dichvu_edit&id=<?= $dv['MaDichVu'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                <a href="index.php?page=dichvu_delete&id=<?= $dv['MaDichVu'] ?>" 
                   class="btn btn-danger btn-sm" onclick="return confirm('Xóa dịch vụ này?')">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($totalPages > 1): ?>
<nav>
    <ul class="pagination justify-content-center mt-3">
        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="index.php?page=dichvu&p=<?= $page - 1 ?>">« Trước</a>
        </li>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                <a class="page-link" href="index.php?page=dichvu&p=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
            <a class="page-link" href="index.php?page=dichvu&p=<?= $page + 1 ?>">Sau »</a>
        </li>
    </ul>
</nav>
<?php endif; ?>

