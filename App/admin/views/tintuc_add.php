<h2 class="mb-4">Thêm tin tức</h2>

<form action="index.php?page=tintuc_store" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Tiêu đề:</label>
        <input type="text" name="TieuDe" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nội dung:</label>
        <textarea name="NoiDung" id="NoiDung" rows="10"></textarea>
    </div>

    <div class="mb-3">
        <label>Hình ảnh:</label>
        <input type="file" name="HinhAnh" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Lưu tin</button>
</form>

<script src="https://cdn.ckeditor.com/4.21.0/full/ckeditor.js"></script>
<script>
CKEDITOR.replace('NoiDung', {
    height: 400,
    filebrowserBrowseUrl: 'public/ckfinder/ckfinder.html',
    filebrowserUploadUrl: 'public/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
    filebrowserImageBrowseUrl: 'public/ckfinder/ckfinder.html?type=Images',
});
</script>



