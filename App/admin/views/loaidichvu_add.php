<h2 class="mb-4">Thêm loại dịch vụ</h2>

<form action="index.php?page=loaidichvu_store" method="POST">
    <div class="mb-3">
        <label class="form-label fw-bold">Tên loại dịch vụ</label>
        <input type="text" name="TenLoai" class="form-control" placeholder="Nhập tên loại..." required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Mô tả</label>
        <textarea name="MoTa" class="form-control" rows="4" placeholder="Mô tả loại dịch vụ..."></textarea>
    </div>

    <button type="submit" class="btn btn-success px-4">Lưu</button>
    <a href="index.php?page=loaidichvu" class="btn btn-secondary px-4">Quay lại</a>
</form>
