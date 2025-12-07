<h2 class="mb-4">Thêm dịch vụ mới</h2>

<form action="index.php?page=dichvu_store" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Tên dịch vụ</label>
        <input type="text" name="TenDichVu" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="MoTa" class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Giá (VNĐ)</label>
        <input type="number" name="Gia" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Thời lượng (phút)</label>
        <input type="number" name="ThoiLuong" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Ảnh</label>
        <input type="file" name="HinhAnh" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Loại dịch vụ</label>
        <select name="MaLoai" class="form-select" required>
            <?php foreach ($loaidv as $l): ?>
                <option value="<?= $l['MaLoai'] ?>"><?= $l['TenLoai'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="TrangThai" class="form-select">
            <option value="1">Hiển thị</option>
            <option value="0">Ẩn</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Lưu</button>
    <a href="index.php?page=dichvu" class="btn btn-secondary">Hủy</a>
</form>
