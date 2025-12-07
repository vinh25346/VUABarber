<h2 class="mb-4">Chỉnh sửa dịch vụ</h2>

<form action="index.php?page=dichvu_update" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="MaDichVu" value="<?= $dichvu['MaDichVu'] ?>">
    <input type="hidden" name="old_image" value="<?= $dichvu['HinhAnh'] ?>">

    <div class="mb-3">
        <label class="form-label fw-bold">Tên dịch vụ</label>
        <input type="text" name="TenDichVu" class="form-control" 
               value="<?= htmlspecialchars($dichvu['TenDichVu']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Mô tả</label>
        <textarea name="MoTa" class="form-control" rows="3"><?= htmlspecialchars($dichvu['MoTa']) ?></textarea>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Giá (VNĐ)</label>
            <input type="number" name="Gia" class="form-control" 
                   value="<?= $dichvu['Gia'] ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Thời lượng (phút)</label>
            <input type="number" name="ThoiLuong" class="form-control" 
                   value="<?= $dichvu['ThoiLuong'] ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Ảnh hiện tại</label><br>
        <img src="public/images/<?= $dichvu['HinhAnh'] ?>" width="120" class="border rounded mb-2">
        <input type="file" name="HinhAnh" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Loại dịch vụ</label>
        <select name="MaLoai" class="form-select" required>
            <?php foreach ($loaidv as $l): ?>
                <option value="<?= $l['MaLoai'] ?>" 
                        <?= ($l['MaLoai'] == $dichvu['MaLoai']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($l['TenLoai']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">Trạng thái</label>
        <select name="TrangThai" class="form-select">
            <option value="1" <?= $dichvu['TrangThai'] ? 'selected' : '' ?>>Hiển thị</option>
            <option value="0" <?= !$dichvu['TrangThai'] ? 'selected' : '' ?>>Ẩn</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success px-4">Lưu thay đổi</button>
    <a href="index.php?page=dichvu" class="btn btn-secondary px-4">Quay lại</a>
</form>
