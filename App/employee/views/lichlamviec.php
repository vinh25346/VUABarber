<h3>Lịch làm việc</h3>
<table class="table table-striped">
  <thead>
    <tr>
      <th>Ngày làm</th>
      <th>Ca làm</th>
      <th>Trạng thái</th>
      <th>Ghi chú</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($lich as $row): ?>
      <tr>
        <td><?= date('d/m/Y', strtotime($row['NgayLam'])) ?></td>
        <td><?= $row['CaLam'] ?></td>
        <td><?= $row['TrangThai'] ?></td>
        <td><?= $row['GhiChu'] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
