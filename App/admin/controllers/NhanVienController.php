<?php
require_once __DIR__ . "/../models/NhanVienModel.php";

class NhanVienController {

    public function index() {
        $pdo = getPDO();
        $model = new NhanVienModel($pdo);

        $nhanviens = $model->getAll();

        $viewFile = __DIR__ . "/../views/nhanvien_list.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function create() {
        $viewFile = __DIR__ . "/../views/nhanvien_add.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function store() {
    $pdo = getPDO();
    $model = new NhanVienModel($pdo);

    $data = [
        'HoTen' => $_POST['HoTen'],
        'NgaySinh' => $_POST['NgaySinh'],
        'GioiTinh' => $_POST['GioiTinh'],
        'SoDienThoai' => $_POST['SoDienThoai'],
        'Email' => $_POST['Email'],
        'DiaChi' => $_POST['DiaChi'],
        'ChucVu' => $_POST['ChucVu'],
        'Luong' => $_POST['Luong'],
        'NgayVaoLam' => !empty($_POST['NgayVaoLam']) 
            ? $_POST['NgayVaoLam'] 
            : date('Y-m-d'),
        'TrangThai' => $_POST['TrangThai']
    ];

    $model->insert($data);
    header("Location: index.php?page=nhanvien");
}


    public function edit() {
        $pdo = getPDO();
        $model = new NhanVienModel($pdo);

        $nhanvien = $model->getById($_GET['id']);
        $viewFile = __DIR__ . "/../views/nhanvien_edit.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function update() {
        $pdo = getPDO();
        $model = new NhanVienModel($pdo);

        $data = [
            'HoTen' => $_POST['HoTen'],
            'NgaySinh' => $_POST['NgaySinh'],
            'GioiTinh' => $_POST['GioiTinh'],
            'SoDienThoai' => $_POST['SoDienThoai'],
            'Email' => $_POST['Email'],
            'DiaChi' => $_POST['DiaChi'],
            'ChucVu' => $_POST['ChucVu'],
            'Luong' => $_POST['Luong'],
            'NgayVaoLam' => $_POST['NgayVaoLam'],
            'TrangThai' => $_POST['TrangThai']
        ];

        $model->update($_POST['MaNhanVien'], $data);
        header("Location: index.php?page=nhanvien");
    }

    public function delete() {
        $pdo = getPDO();
        $model = new NhanVienModel($pdo);

        $model->delete($_GET['id']);
        header("Location: index.php?page=nhanvien");
    }
}
