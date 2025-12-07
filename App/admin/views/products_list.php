<h2 class="mb-4">Quản lý sản phẩm</h2>

<div class="mb-3">
    <a href="index.php?page=product_add" class="btn btn-primary">Thêm sản phẩm</a>
</div>

<table class="table table-hover table-bordered">
    <thead class="table-primary">
        <tr>
            <th>Ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Mô tả</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Danh mục</th>
            <th>Nổi bật</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><img src="public/images/<?= $p['HinhAnh'] ?>" width="60"></td>
            <td><?= $p['TenSanPham'] ?></td>
            <td><?= mb_strimwidth($p['MoTa'], 0, 80, "...") ?></td>
            <td><?= number_format($p['Gia']) ?> đ</td>
            <td><?= $p['SoLuong'] ?></td>
            <td><?= $p['DanhMuc'] ?></td>
            <td><?= $p['SanPhamHot'] ? "✔" : "✖" ?></td>
            <td><?= $p['TrangThai'] ? "Hiển thị" : "Ẩn" ?></td>
            <td>
                <a class="btn btn-warning btn-sm"
                   href="index.php?page=product_edit&id=<?= $p['MaSanPham'] ?>">Sửa</a>

                <a class="btn btn-danger btn-sm"
                   onclick="return confirm('Xóa sản phẩm?')"
                   href="index.php?page=product_delete&id=<?= $p['MaSanPham'] ?>">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($totalPages > 1): ?>
<nav>
    <ul class="pagination justify-content-center">

        <!-- Nút Previous -->
        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="index.php?page=products&p=<?= $page - 1 ?>">« Trước</a>
        </li>

        <!-- Các số trang -->
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
            <a class="page-link" href="index.php?page=products&p=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>

        <!-- Nút Next -->
        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
            <a class="page-link" href="index.php?page=products&p=<?= $page + 1 ?>">Sau »</a>
        </li>

    </ul>
</nav>
<?php endif; ?>
