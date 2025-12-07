<h2 class="mb-4">Thêm sản phẩm</h2>

<form action="index.php?page=product_store" method="POST" enctype="multipart/form-data" class="row g-3">

    <div class="col-md-6">
        <label class="form-label fw-bold">Tên sản phẩm</label>
        <input type="text" name="TenSanPham" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-bold">Danh mục</label>
        <input type="text" name="DanhMuc" class="form-control" required>
    </div>

    <div class="col-md-12">
        <label class="form-label fw-bold">Mô tả</label>
        <textarea name="MoTa" rows="4" class="form-control"></textarea>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold">Giá</label>
        <input type="number" name="Gia" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold">Số lượng</label>
        <input type="number" name="SoLuong" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold">Trạng thái</label>
        <select name="TrangThai" class="form-control">
            <option value="1">Hiển thị</option>
            <option value="0">Ẩn</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-bold">Hình ảnh</label>
        <input type="file" name="HinhAnh" class="form-control" required>
    </div>

    <div class="col-md-6 d-flex align-items-center">
        <label class="form-check-label fw-bold me-2">Sản phẩm nổi bật</label>
        <input type="checkbox" name="SanPhamHot" class="form-check-input">
    </div>

    <div class="col-12 mt-3">
        <button class="btn btn-primary">Lưu sản phẩm</button>
        <a href="index.php?page=products" class="btn btn-secondary">Quay lại</a>
    </div>

</form>
