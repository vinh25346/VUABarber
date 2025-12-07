<?php
require_once __DIR__ . "/../models/DichVuModel.php";

class DichVuController {

    public function index() {
        $pdo = getPDO();
        $model = new DichVuModel($pdo);

        $limit  = 5;
        $page   = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;

        $dichvu = $model->getAllPaginated($limit, $offset);
        $totalRecords = $model->countAll();
        $totalPages = ceil($totalRecords / $limit);

        $viewFile = __DIR__ . "/../views/dichvu_list.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function create() {
        $pdo = getPDO();
        $model = new DichVuModel($pdo);
        $loaidv = $model->getLoaiDichVu();

        $viewFile = __DIR__ . "/../views/dichvu_add.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function store() {
        $pdo = getPDO();
        $model = new DichVuModel($pdo);

        $file = $_FILES['HinhAnh']['name'];
        move_uploaded_file($_FILES['HinhAnh']['tmp_name'], __DIR__ . "/../../public/uploads/" . $file);

        $data = [
            'TenDichVu' => $_POST['TenDichVu'],
            'MoTa' => $_POST['MoTa'],
            'HinhAnh' => $file,
            'Gia' => $_POST['Gia'],
            'ThoiLuong' => $_POST['ThoiLuong'],
            'TrangThai' => $_POST['TrangThai'],
            'MaLoai' => $_POST['MaLoai']
        ];

        $model->insert($data);
        header("Location: index.php?page=dichvu");
    }

    public function edit() {
        $pdo = getPDO();
        $model = new DichVuModel($pdo);
        $dichvu = $model->getById($_GET['id']);
        $loaidv = $model->getLoaiDichVu();

        $viewFile = __DIR__ . "/../views/dichvu_edit.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function update() {
        $pdo = getPDO();
        $model = new DichVuModel($pdo);

        $file = $_FILES['HinhAnh']['name'];
        if (empty($file)) {
            $file = $_POST['old_image'];
        } else {
            move_uploaded_file($_FILES['HinhAnh']['tmp_name'], __DIR__ . "/../../public/uploads/" . $file);
        }

        $data = [
            'TenDichVu' => $_POST['TenDichVu'],
            'MoTa' => $_POST['MoTa'],
            'HinhAnh' => $file,
            'Gia' => $_POST['Gia'],
            'ThoiLuong' => $_POST['ThoiLuong'],
            'TrangThai' => $_POST['TrangThai'],
            'MaLoai' => $_POST['MaLoai']
        ];

        $model->update($_POST['MaDichVu'], $data);
        header("Location: index.php?page=dichvu");
    }

    public function delete() {
        $pdo = getPDO();
        $model = new DichVuModel($pdo);
        $model->delete($_GET['id']);
        header("Location: index.php?page=dichvu");
    }
}
