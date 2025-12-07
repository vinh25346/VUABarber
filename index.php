<?php
session_start(); // Bắt buộc để lưu đăng nhập / đăng ký
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VUABarber - Dịch vụ tóc nam</title>

  <!-- Bootstrap & Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <link rel="stylesheet" href="public/css/style.css">
</head>

<body>

  <?php include_once "./App/views/layouts/header.php"; ?>
  <main>
    <?php
      $page = isset($_GET['page']) ? $_GET['page'] : 'home';

      switch ($page) {
        case 'gioithieu':
          include_once "./App/views/layouts/gioithieu.php";
          break;

        case 'dichvutoc':
          include_once "./App/views/layouts/dichvutoc.php";
          break;

        case 'chitietdichvu':
          include_once "./App/views/layouts/chitietdichvu.php";
          break;

        case 'chitiet':
          $slug = isset($_GET['dv']) ? basename($_GET['dv']) : '';
          $path = "./App/views/layouts/chitiet/{$slug}.php";

          if (file_exists($path)) {
            include_once $path;
          } else {
            echo "<div class='container text-center my-5'>
                    <h4 class='text-danger'>❌ Không tìm thấy trang chi tiết cho dịch vụ này!</h4>
                    <a href='index.php?page=dichvutoc' class='btn btn-primary mt-3'>Quay lại trang Dịch vụ</a>
                  </div>";
          }
          break;

        case 'shop':
          include_once "./App/views/layouts/shop.php";
          break;

        case 'chitiet_sanpham':
          include_once "./App/views/layouts/chitiet_sanpham.php";
          break;
        
        case 'giohang':
          include_once "./App/views/layouts/giohang.php";
          break;

        case 'thanhtoan':
          include_once "./App/views/layouts/thanhtoan.php";
          break;
        
        case 'success':
          include_once "./App/views/layouts/success.php";
          break;
        
        case 'lichhen':
          include_once "./App/views/layouts/lichhen.php";
          break;

        case 'donhang':
          include_once "./App/views/layouts/donhang.php";
          break;


        
        case 'lienhe':
          include_once "./App/views/layouts/lienhe.php";
          break;

        case 'tintuc':
          include_once "./App/views/layouts/tintuc.php";
          break;

        case 'tintuc_chitiet':
          include_once "./App/views/layouts/tintuc_chitiet.php";
          break;        


        default:
          include_once "./App/views/layouts/banner.php";
          include_once "./App/views/layouts/dichvutoc.php";
          include_once "./App/views/layouts/sanphamhot.php";
          include_once "./App/views/layouts/sanpham.php";
          break;
      }
    ?>
  </main>

  <?php include_once "./App/views/layouts/footer.php"; ?>

  <?php include_once "./App/views/layouts/login.php"; ?>

  <?php include_once "./App/views/layouts/popup_datlich.php"; ?>

  <?php include_once "./App/views/layouts/popup_thongtincanhan.php"; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
