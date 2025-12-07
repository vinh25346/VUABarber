<?php
require_once __DIR__ . "/../models/LoaiDichVuModel.php";

class LoaiDichVuController {

    public function index() {
        $pdo = getPDO();
        $model = new LoaiDichVuModel($pdo);
        $loaidv = $model->getAll();

        $viewFile = __DIR__ . "/../views/loaidichvu_list.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function create() {
        $viewFile = __DIR__ . "/../views/loaidichvu_add.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function store() {
        $pdo = getPDO();
        $model = new LoaiDichVuModel($pdo);
        $data = [
            'TenLoai' => $_POST['TenLoai'],
            'MoTa' => $_POST['MoTa']
        ];
        $model->insert($data);
        header("Location: index.php?page=loaidichvu");
    }

    public function edit() {
        $pdo = getPDO();
        $model = new LoaiDichVuModel($pdo);
        $loai = $model->getById($_GET['id']);
        $viewFile = __DIR__ . "/../views/loaidichvu_edit.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function update() {
        $pdo = getPDO();
        $model = new LoaiDichVuModel($pdo);
        $data = [
            'TenLoai' => $_POST['TenLoai'],
            'MoTa' => $_POST['MoTa']
        ];
        $model->update($_POST['MaLoai'], $data);
        header("Location: index.php?page=loaidichvu");
    }

    public function delete() {
        $pdo = getPDO();
        $model = new LoaiDichVuModel($pdo);
        $model->delete($_GET['id']);
        header("Location: index.php?page=loaidichvu");
    }
}
