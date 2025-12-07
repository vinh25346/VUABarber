<h2 class="mb-4">Sửa tin tức</h2>

<form action="index.php?page=tintuc_update" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="MaTinTuc" value="<?= $tin['MaTinTuc'] ?>">
    <input type="hidden" name="old_image" value="<?= $tin['HinhAnh'] ?>">

    <div class="mb-3">
        <label>Tiêu đề:</label>
        <input type="text" name="TieuDe" class="form-control" value="<?= htmlspecialchars($tin['TieuDe']) ?>" required>
    </div>

    <div class="mb-3">
        <label>Nội dung:</label>
        <textarea name="NoiDung" id="NoiDung" rows="10"><?= htmlspecialchars($tin['NoiDung']) ?></textarea>
    </div>

    <div class="mb-3">
        <label>Hình ảnh hiện tại:</label><br>
        <?php if ($tin['HinhAnh']): ?>
            <img src="../public/uploads/<?= $tin['HinhAnh'] ?>" width="100" class="mb-2"><br>
        <?php endif; ?>
        <input type="file" name="HinhAnh" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Cập nhật</button>
</form>

<script src="https://cdn.ckeditor.com/4.21.0/full/ckeditor.js"></script>
<script>
CKEDITOR.replace('NoiDung', {
    height: 400,
    filebrowserUploadUrl: 'upload_ck.php',
    filebrowserUploadMethod: 'form'
});
</script>
