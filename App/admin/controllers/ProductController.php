<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../models/ProductModel.php";

class ProductController {

public function index() {
    $pdo = getPDO();
    $model = new ProductModel($pdo);

    $totalProducts = $model->countAll();
    $limit = 5;
    $page = isset($_GET['p']) ? intval($_GET['p']) : 1;
    if ($page < 1) $page = 1;

    $start = ($page - 1) * $limit;

    $products = $model->getPaged($start, $limit);

    $totalPages = ceil($totalProducts / $limit);

    $viewFile = __DIR__ . "/../views/products_list.php";
    include __DIR__ . "/../views/layout.php";
}


    // Form thêm sản phẩm
    public function create() {
        $viewFile = __DIR__ . "/../views/products_add.php";
        include __DIR__ . "/../views/layout.php";
    }

    // Lưu sản phẩm
    public function store() {
        $pdo = getPDO();
        $model = new ProductModel($pdo);

        $file = $_FILES['HinhAnh']['name'];
        move_uploaded_file($_FILES['HinhAnh']['tmp_name'], __DIR__ . "/../../public/uploads/" . $file);

        $data = [
            "TenSanPham" => $_POST['TenSanPham'],
            "MoTa"       => $_POST['MoTa'],
            "Gia"        => $_POST['Gia'],
            "SoLuong"    => $_POST['SoLuong'],
            "HinhAnh"    => $file,
            "TrangThai"  => $_POST['TrangThai'],
            "SanPhamHot" => isset($_POST['SanPhamHot']) ? 1 : 0,
            "DanhMuc"    => $_POST['DanhMuc'],
        ];

        $model->insert($data);

        header("Location: index.php?page=products");
    }

    // Form sửa sản phẩm
    public function edit() {
        $pdo = getPDO();
        $model = new ProductModel($pdo);

        $product = $model->getById($_GET['id']);

        $viewFile = __DIR__ . "/../views/products_edit.php";
        include __DIR__ . "/../views/layout.php";
    }

    // Cập nhật
    public function update() {
        $pdo = getPDO();
        $model = new ProductModel($pdo);

        $id = $_POST['id'];

        $file = $_FILES['HinhAnh']['name'];

        if ($file == "") {
            $file = $_POST['old_image'];
        } else {
            move_uploaded_file($_FILES['HinhAnh']['tmp_name'], __DIR__ . "/../../public/uploads/" . $file);
        }

        $data = [
            "TenSanPham" => $_POST['TenSanPham'],
            "MoTa"       => $_POST['MoTa'],
            "Gia"        => $_POST['Gia'],
            "SoLuong"    => $_POST['SoLuong'],
            "HinhAnh"    => $file,
            "TrangThai"  => $_POST['TrangThai'],
            "SanPhamHot" => isset($_POST['SanPhamHot']) ? 1 : 0,
            "DanhMuc"    => $_POST['DanhMuc'],
        ];

        $model->update($id, $data);

        header("Location: index.php?page=products");
    }

    // Xóa sản phẩm
    public function delete() {
        $pdo = getPDO();
        $model = new ProductModel($pdo);

        $model->delete($_GET['id']);

        header("Location: index.php?page=products");
    }
    
}
