<h2 class="mb-4">Chỉnh sửa loại dịch vụ</h2>

<form action="index.php?page=loaidichvu_update" method="POST">
    <input type="hidden" name="MaLoai" value="<?= $loai['MaLoai'] ?>">

    <div class="mb-3">
        <label class="form-label fw-bold">Tên loại dịch vụ</label>
        <input type="text" name="TenLoai" class="form-control" value="<?= htmlspecialchars($loai['TenLoai']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Mô tả</label>
        <textarea name="MoTa" class="form-control" rows="4"><?= htmlspecialchars($loai['MoTa']) ?></textarea>
    </div>

    <button type="submit" class="btn btn-success px-4">Lưu thay đổi</button>
    <a href="index.php?page=loaidichvu" class="btn btn-secondary px-4">Quay lại</a>
</form>
