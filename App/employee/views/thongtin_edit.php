<h2 class="mb-4 text-primary"><i class="bi bi-person-circle"></i> Cập nhật thông tin cá nhân</h2>

<form action="index.php?page=update_thongtin" method="POST" class="row g-3 bg-white shadow p-4 rounded">
    <div class="col-md-6">
        <label class="form-label">Họ tên</label>
        <input type="text" name="HoTen" value="<?= htmlspecialchars($nv['HoTen']) ?>" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="Email" value="<?= htmlspecialchars($nv['Email']) ?>" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Số điện thoại</label>
        <input type="text" name="SoDienThoai" value="<?= htmlspecialchars($nv['SoDienThoai']) ?>" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Địa chỉ</label>
        <input type="text" name="DiaChi" value="<?= htmlspecialchars($nv['DiaChi']) ?>" class="form-control">
    </div>

    <div class="col-md-6">
        <label class="form-label">Giới tính</label>
        <select name="GioiTinh" class="form-select">
            <option value="Nam" <?= $nv['GioiTinh'] == 'Nam' ? 'selected' : '' ?>>Nam</option>
            <option value="Nữ" <?= $nv['GioiTinh'] == 'Nữ' ? 'selected' : '' ?>>Nữ</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Ngày sinh</label>
        <input type="date" name="NgaySinh" value="<?= $nv['NgaySinh'] ?>" class="form-control">
    </div>

    <div class="col-12 text-end mt-3">
        <a href="index.php?page=thongtin" class="btn btn-secondary">Quay lại</a>
        <button type="submit" class="btn btn-success">Lưu thay đổi</button>
    </div>
</form>
