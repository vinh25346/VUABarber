<h2 class="mb-4">Sửa sản phẩm</h2>

<form action="index.php?page=product_update" method="POST" enctype="multipart/form-data" class="row g-3">

    <input type="hidden" name="id" value="<?= $product['MaSanPham'] ?>">
    <input type="hidden" name="old_image" value="<?= $product['HinhAnh'] ?>">

    <div class="col-md-6">
        <label class="form-label fw-bold">Tên sản phẩm</label>
        <input type="text" name="TenSanPham" value="<?= $product['TenSanPham'] ?>" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-bold">Danh mục</label>
        <input type="text" name="DanhMuc" value="<?= $product['DanhMuc'] ?>" class="form-control" required>
    </div>

    <div class="col-md-12">
        <label class="form-label fw-bold">Mô tả</label>
        <textarea name="MoTa" rows="4" class="form-control"><?= $product['MoTa'] ?></textarea>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold">Giá</label>
        <input type="number" name="Gia" value="<?= $product['Gia'] ?>" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold">Số lượng</label>
        <input type="number" name="SoLuong" value="<?= $product['SoLuong'] ?>" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-bold">Trạng thái</label>
        <select name="TrangThai" class="form-control">
            <option value="1" <?= $product['TrangThai'] ? "selected" : "" ?>>Hiển thị</option>
            <option value="0" <?= !$product['TrangThai'] ? "selected" : "" ?>>Ẩn</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-bold">Hình ảnh hiện tại</label><br>
        <img src="public/uploads/<?= $product['HinhAnh'] ?>" width="90" class="rounded mb-2">
        <input type="file" name="HinhAnh" class="form-control mt-2">
    </div>

    <div class="col-md-6 d-flex align-items-center">
        <label class="form-check-label fw-bold me-2">Sản phẩm nổi bật</label>
        <input type="checkbox" name="SanPhamHot" class="form-check-input"
            <?= $product['SanPhamHot'] ? "checked" : "" ?>>
    </div>

    <div class="col-12 mt-3">
        <button class="btn btn-primary">Cập nhật</button>
        <a href="index.php?page=products" class="btn btn-secondary">Quay lại</a>
    </div>

</form>
