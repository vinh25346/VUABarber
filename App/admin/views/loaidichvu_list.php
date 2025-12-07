<h2 class="mb-4">Quản lý loại dịch vụ</h2>

<div class="mb-3">
    <a href="index.php?page=loaidichvu_add" class="btn btn-primary">Thêm loại dịch vụ</a>
</div>

<table class="table table-bordered table-hover text-center align-middle">
    <thead class="table-primary">
        <tr>
            <th>Mã loại</th>
            <th>Tên loại</th>
            <th>Mô tả</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($loaidv as $l): ?>
        <tr>
            <td><?= $l['MaLoai'] ?></td>
            <td><?= $l['TenLoai'] ?></td>
            <td><?= $l['MoTa'] ?></td>
            <td>
                <a href="index.php?page=loaidichvu_edit&id=<?= $l['MaLoai'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                <a onclick="return confirm('Xóa loại dịch vụ này?')" 
                   href="index.php?page=loaidichvu_delete&id=<?= $l['MaLoai'] ?>" 
                   class="btn btn-danger btn-sm">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
