<?php
require_once __DIR__ . '/../../config/config.php';

$keyword = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? ''; 
$price_range = $_GET['price'] ?? ''; 
$sort = $_GET['sort'] ?? '';
$page = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1;
$limit = 8;
$offset = ($page - 1) * $limit;

// --- Hàm escape an toàn ---
function esc($pdo, $str) {
    return $pdo->quote("%" . $str . "%"); 
}

// --- SQL cơ bản ---
$base_sql = "FROM sanpham WHERE TrangThai = 1";

// --- Tìm kiếm ---
if ($keyword !== '') {
    $words = array_filter(preg_split('/\s+/', $keyword));
    if (!empty($words)) {
        $likeParts = [];
        foreach ($words as $word) {
            $safe = esc($pdo, $word);
            $likeParts[] = "(TenSanPham LIKE $safe OR MoTa LIKE $safe)";
        }
        $base_sql .= " AND (" . implode(' AND ', $likeParts) . ")";
    }
}

// --- Lọc theo danh mục ---
if (!empty($category)) {
    $base_sql .= " AND TRIM(DanhMuc) = " . $pdo->quote(trim($category));
}

// --- Lọc theo khoảng giá ---
switch ($price_range) {
    case '1': $base_sql .= " AND Gia < 100000"; break;
    case '2': $base_sql .= " AND Gia BETWEEN 100000 AND 200000"; break;
    case '3': $base_sql .= " AND Gia BETWEEN 200000 AND 300000"; break;
    case '4': $base_sql .= " AND Gia > 300000"; break;
}

// --- SELECT chính ---
$sql = "SELECT * $base_sql";

// --- Sắp xếp ---
switch ($sort) {
    case 'price_asc': $sql .= " ORDER BY Gia ASC"; break;
    case 'price_desc': $sql .= " ORDER BY Gia DESC"; break;
    case 'name_asc': $sql .= " ORDER BY TenSanPham ASC"; break;
    case 'name_desc': $sql .= " ORDER BY TenSanPham DESC"; break;
    default: $sql .= " ORDER BY MaSanPham DESC";
}

// --- Phân trang ---
$sql .= " LIMIT $limit OFFSET $offset";

// --- Truy vấn dữ liệu ---
$products = $pdo->query($sql)->fetchAll();


// --- Đếm tổng ---
$count_sql = "SELECT COUNT(*) $base_sql";
$total = $pdo->query($count_sql)->fetchColumn();
$totalPages = ceil($total / $limit);

// --- 🔹 Lấy danh mục tự động từ SQL ---
$categories = $pdo->query("
    SELECT DISTINCT TRIM(DanhMuc) AS DanhMuc 
    FROM sanpham 
    WHERE DanhMuc IS NOT NULL AND DanhMuc <> ''
    ORDER BY DanhMuc ASC
")->fetchAll(PDO::FETCH_COLUMN);
?>

<!-- 🔹 Banner Shop -->
<section class="shop-banner position-relative text-center text-white mb-5">
  <img src="public/images/banner-shop.jpg" alt="Banner Cửa Hàng" class="banner-img">
  <div class="banner-overlay"></div>
  <div class="banner-text">
    <h1>MUA SẮM CÙNG VUA BARBER</h1>
    <p>Khám phá sản phẩm chăm sóc tóc nam chính hãng, chất lượng cao.</p>
  </div>
</section>

<section class="shop-section container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h3 class="section-title mb-0">CỬA HÀNG SẢN PHẨM</h3>

    <form method="get" class="d-flex flex-wrap align-items-center gap-2">
      <input type="hidden" name="page" value="shop">

      <!-- 🔍 Ô tìm kiếm -->
      <input type="text" name="search" class="form-control" style="width:180px"
             placeholder="Tìm sản phẩm..." value="<?= htmlspecialchars($keyword) ?>">

      <!-- 🔹 Lọc danh mục tự động -->
      <select name="category" class="form-select" style="width:180px">
        <option value="">Danh mục</option>
        <?php foreach ($categories as $dm): ?>
          <option value="<?= htmlspecialchars($dm) ?>" <?= $category == $dm ? 'selected' : '' ?>>
            <?= htmlspecialchars($dm) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <!-- 🔹 Lọc khoảng giá -->
      <select name="price" class="form-select" style="width:180px">
        <option value="">Khoảng giá</option>
        <option value="1" <?= $price_range=='1'?'selected':'' ?>>Dưới 100.000đ</option>
        <option value="2" <?= $price_range=='2'?'selected':'' ?>>100.000đ - 200.000đ</option>
        <option value="3" <?= $price_range=='3'?'selected':'' ?>>200.000đ - 300.000đ</option>
        <option value="4" <?= $price_range=='4'?'selected':'' ?>>Trên 300.000đ</option>
      </select>

      <!-- 🔹 Sắp xếp -->
      <select name="sort" class="form-select" style="width:160px">
        <option value="">Sắp xếp</option>
        <option value="price_asc" <?= $sort=='price_asc'?'selected':'' ?>>Giá tăng dần</option>
        <option value="price_desc" <?= $sort=='price_desc'?'selected':'' ?>>Giá giảm dần</option>
        <option value="name_asc" <?= $sort=='name_asc'?'selected':'' ?>>Tên A–Z</option>
        <option value="name_desc" <?= $sort=='name_desc'?'selected':'' ?>>Tên Z–A</option>
      </select>

      <button class="btn btn-warning">Lọc</button>
    </form>
  </div>

  <!-- 🛒 Danh sách sản phẩm -->
  <div class="row g-4">
    <?php if (empty($products)): ?>
      <div class="text-center py-5 text-muted">Không tìm thấy sản phẩm phù hợp.</div>
    <?php else: ?>
      <?php foreach ($products as $sp): ?>
        <div class="col-6 col-md-3">
          <a href="index.php?page=chitiet_sanpham&id=<?= $sp['MaSanPham'] ?>" class="text-decoration-none text-dark">
            <div class="product-card text-center p-3 border rounded shadow-sm h-100 hover-shadow">
              <img src="public/images/<?= htmlspecialchars($sp['HinhAnh']) ?>" 
                   alt="<?= htmlspecialchars($sp['TenSanPham']) ?>" class="img-fluid rounded mb-2">
              <h6 class="fw-bold"><?= htmlspecialchars($sp['TenSanPham']) ?></h6>
              <p class="text-warning fw-bold mb-1"><?= number_format($sp['Gia'], 0, ',', '.') ?> VNĐ</p>
              <p class="text-muted small"><?= $sp['SoLuong'] > 0 ? 'Còn hàng' : 'Hết hàng' ?></p>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <!-- 🔹 Phân trang -->
  <?php
  $query_params = $_GET;
  unset($query_params['page_num']);
  $base_url = '?' . http_build_query($query_params);
  ?>

  <nav class="mt-4">
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <?php $link = $base_url . '&page_num=' . $i; ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= htmlspecialchars($link) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</section>

<script>
document.addEventListener("DOMContentLoaded", function() {
  // --- Lưu vị trí cuộn ---
  function saveScrollPosition() {
    sessionStorage.setItem("scrollPos", window.scrollY);
  }

  // Lưu vị trí khi submit form hoặc click link
  document.querySelectorAll("form, a").forEach(el => {
    el.addEventListener("submit", saveScrollPosition);
    el.addEventListener("click", saveScrollPosition);
  });

  // Khôi phục vị trí sau khi tải lại
  const scrollPos = sessionStorage.getItem("scrollPos");
  if (scrollPos) {
    window.scrollTo({ top: parseInt(scrollPos), behavior: "auto" });
    sessionStorage.removeItem("scrollPos");
  }
});
</script>
