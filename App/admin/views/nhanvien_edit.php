<h2 class="mb-4">Sửa nhân viên</h2>

<form action="index.php?page=nhanvien_update" method="POST" class="row g-3">
    <input type="hidden" name="MaNhanVien" value="<?= $nhanvien['MaNhanVien'] ?>">

    <!-- Họ tên -->
    <div class="col-md-6">
        <label class="form-label">Họ tên</label>
        <input type="text" name="HoTen" class="form-control" 
               value="<?= htmlspecialchars($nhanvien['HoTen']) ?>" required>
    </div>

    <!-- Ngày sinh -->
    <div class="col-md-3">
        <label class="form-label">Ngày sinh</label>
        <input type="date" name="NgaySinh" class="form-control" 
               value="<?= $nhanvien['NgaySinh'] ?>">
    </div>

    <!-- Giới tính -->
    <div class="col-md-3">
        <label class="form-label">Giới tính</label>
        <select name="GioiTinh" class="form-select">
            <option value="Nam" <?= $nhanvien['GioiTinh'] == 'Nam' ? 'selected' : '' ?>>Nam</option>
            <option value="Nữ" <?= $nhanvien['GioiTinh'] == 'Nữ' ? 'selected' : '' ?>>Nữ</option>
            <option value="Khác" <?= $nhanvien['GioiTinh'] == 'Khác' ? 'selected' : '' ?>>Khác</option>
        </select>
    </div>

    <!-- Số điện thoại -->
    <div class="col-md-6">
        <label class="form-label">Số điện thoại</label>
        <input type="text" name="SoDienThoai" class="form-control" 
               value="<?= htmlspecialchars($nhanvien['SoDienThoai']) ?>">
    </div>

    <!-- Email -->
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="Email" class="form-control" 
               value="<?= htmlspecialchars($nhanvien['Email']) ?>">
    </div>

    <!-- Địa chỉ -->
    <div class="col-12">
        <label class="form-label">Địa chỉ</label>
        <input type="text" name="DiaChi" class="form-control" 
               value="<?= htmlspecialchars($nhanvien['DiaChi']) ?>">
    </div>

    <!-- Chức vụ -->
    <div class="col-md-4">
        <label class="form-label">Chức vụ</label>
        <input type="text" name="ChucVu" class="form-control" 
               value="<?= htmlspecialchars($nhanvien['ChucVu']) ?>">
    </div>

    <!-- Lương -->
    <div class="col-md-4">
        <label class="form-label">Lương</label>
        <input type="number" step="0.01" name="Luong" class="form-control" 
               value="<?= $nhanvien['Luong'] ?>">
    </div>

    <!-- Ngày vào làm -->
    <div class="col-md-4">
        <label class="form-label">Ngày vào làm</label>
        <input type="date" name="NgayVaoLam" class="form-control" 
               value="<?= $nhanvien['NgayVaoLam'] ?>">
    </div>

    <!-- Trạng thái -->
    <div class="col-md-4">
        <label class="form-label">Trạng thái</label>
        <select name="TrangThai" class="form-select">
            <option value="DangLam" <?= $nhanvien['TrangThai'] == 'DangLam' ? 'selected' : '' ?>>Đang làm</option>
            <option value="TamNghi" <?= $nhanvien['TrangThai'] == 'TamNghi' ? 'selected' : '' ?>>Tạm nghỉ</option>
            <option value="NghiLam" <?= $nhanvien['TrangThai'] == 'NghiLam' ? 'selected' : '' ?>>Nghỉ làm</option>
        </select>
    </div>

    <!-- Nút -->
    <div class="col-12 mt-3">
        <button class="btn btn-success">Lưu thay đổi</button>
        <a href="index.php?page=nhanvien" class="btn btn-secondary">Quay lại</a>
    </div>
</form>
