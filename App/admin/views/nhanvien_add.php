<h2 class="mb-4">Thêm nhân viên</h2>

<form action="index.php?page=nhanvien_store" method="POST" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Họ tên</label>
        <input type="text" name="HoTen" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Giới tính</label>
        <select name="GioiTinh" class="form-select">
            <option value="Nam">Nam</option>
            <option value="Nữ">Nữ</option>
            <option value="Khác">Khác</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Ngày sinh</label>
        <input type="date" name="NgaySinh" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">SĐT</label>
        <input type="text" name="SoDienThoai" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="Email" class="form-control">
    </div>
    <div class="col-12">
        <label class="form-label">Địa chỉ</label>
        <input type="text" name="DiaChi" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Chức vụ</label>
        <input type="text" name="ChucVu" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Lương</label>
        <input type="number" name="Luong" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Ngày vào làm</label>
        <input type="date" name="NgayVaoLam" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Trạng thái</label>
        <select name="TrangThai" class="form-select">
            <option value="DangLam">Đang làm</option>
            <option value="TamNghi">Tạm nghỉ</option>
            <option value="NghiLam">Nghỉ làm</option>
        </select>
    </div>
    <div class="col-12">
        <button class="btn btn-success">Lưu</button>
        <a href="index.php?page=nhanvien" class="btn btn-secondary">Quay lại</a>
    </div>
</form>
