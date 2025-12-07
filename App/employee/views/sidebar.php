<div class="sidebar">
  <h4><i class="bi bi-person-badge"></i> Nhân viên</h4>
  <a href="index.php?page=thongtin" class="<?= ($_GET['page'] ?? '') === 'thongtin' ? 'active' : '' ?>">
    <i class="bi bi-person-circle"></i> Thông tin cá nhân
  </a>
  <a href="index.php?page=edit_thongtin">
    <i class="bi bi-pencil-square"></i> Sửa thông tin
</a>


  <a href="index.php?page=lichlamviec" class="<?= ($_GET['page'] ?? '') === 'lichlamviec' ? 'active' : '' ?>">
    <i class="bi bi-calendar-check"></i> Lịch làm việc
  </a>
  <a href="index.php?page=lichhen">
    <i class="bi bi-calendar-check"></i> Lịch hẹn
  </a>


  <a href="index.php?page=logout" class="text-danger mt-auto">
    <i class="bi bi-box-arrow-right"></i> Đăng xuất
  </a>
</div>
