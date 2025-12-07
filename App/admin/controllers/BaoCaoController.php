<?php
require_once __DIR__ . "/../models/BaoCaoModel.php";

class BaoCaoController {

    public function index() {
        $pdo = getPDO();
        $model = new BaoCaoModel($pdo);

        $tongDonHang = $model->tongDoanhThuDonHang();
        $tongLichHen = $model->tongDoanhThuLichHen();
        $tongDoanhThu = $tongDonHang + $tongLichHen;
        $doanhThuNgay = $model->doanhThuTheoNgay();

        $viewFile = __DIR__ . "/../views/baocao_doanhthu.php";
        include __DIR__ . "/../views/layout.php";
    }
}
