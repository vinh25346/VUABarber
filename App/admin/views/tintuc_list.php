<h2 class="mb-4">Quản lý Tin Tức</h2>

<a href="index.php?page=tintuc_add" class="btn btn-primary mb-3">Thêm tin mới</a>

<table class="table table-bordered text-center align-middle">
    <thead class="table-primary">
        <tr>
            <th>STT</th>
            <th>Ảnh</th>
            <th>Tiêu đề</th>
            <th>Ngày đăng</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($tinTuc as $index => $t): ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><img src="public/images/<?= $t['HinhAnh'] ?>" width="80"></td>
            <td class="text-start"><?= htmlspecialchars($t['TieuDe']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($t['NgayDang'])) ?></td>
            <td>
                <a href="index.php?page=tintuc_edit&id=<?= $t['MaTinTuc'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                <a href="index.php?page=tintuc_delete&id=<?= $t['MaTinTuc'] ?>" onclick="return confirm('Xóa tin này?')" class="btn btn-danger btn-sm">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- PHÂN TRANG -->
<?php if ($totalPages > 1): ?>
<nav>
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($i == $page ? 'active' : '') ?>">
                <a class="page-link" href="index.php?page=tintuc&p=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>
