<?php
require_once __DIR__ . "/../models/TinTucModel.php";

class TinTucController {

    public function index() {
        $pdo = getPDO();
        $model = new TinTucModel($pdo);

        $limit  = 5;
        $page   = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $offset = ($page - 1) * $limit;

        $tinTuc = $model->getAllPaginated($limit, $offset);
        $total  = $model->countAll();
        $totalPages = ceil($total / $limit);

        $viewFile = __DIR__ . "/../views/tintuc_list.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function create() {
        $viewFile = __DIR__ . "/../views/tintuc_add.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function store() {
        $pdo = getPDO();
        $model = new TinTucModel($pdo);

        $file = $_FILES['HinhAnh']['name'] ?? null;
        if ($file) {
            move_uploaded_file($_FILES['HinhAnh']['tmp_name'], __DIR__ . "/../../public/uploads/" . $file);
        }

        $data = [
            'TieuDe' => $_POST['TieuDe'],
            'NoiDung' => $_POST['NoiDung'],
            'HinhAnh' => $file,
            'NgayDang' => date('Y-m-d H:i:s')
        ];

        $model->insert($data);
        header("Location: index.php?page=tintuc");
    }

    public function edit() {
        $pdo = getPDO();
        $model = new TinTucModel($pdo);
        $tin = $model->getById($_GET['id']);

        $viewFile = __DIR__ . "/../views/tintuc_edit.php";
        include __DIR__ . "/../views/layout.php";
    }

    public function update() {
        $pdo = getPDO();
        $model = new TinTucModel($pdo);

        $id = $_POST['MaTinTuc'];
        $file = $_FILES['HinhAnh']['name'] ?? null;

        if ($file) {
            move_uploaded_file($_FILES['HinhAnh']['tmp_name'], __DIR__ . "/../../public/uploads/" . $file);
        } else {
            $file = $_POST['old_image'];
        }

        $data = [
            'TieuDe' => $_POST['TieuDe'],
            'NoiDung' => $_POST['NoiDung'],
            'HinhAnh' => $file
        ];

        $model->update($id, $data);
        header("Location: index.php?page=tintuc");
    }

    public function delete() {
        $pdo = getPDO();
        $model = new TinTucModel($pdo);
        $model->delete($_GET['id']);
        header("Location: index.php?page=tintuc");
    }
}
