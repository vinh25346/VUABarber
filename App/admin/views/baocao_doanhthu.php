<h2 class="mb-4"><i class="bi bi-bar-chart-line"></i> Báo cáo doanh thu</h2>

<div class="row mb-4">
  <div class="col-md-4">
    <div class="card shadow-sm border-0 text-center">
      <div class="card-body">
        <h6 class="text-muted">Tổng doanh thu</h6>
        <h3 class="text-success fw-bold"><?= number_format($tongDoanhThu, 0, ',', '.') ?> ₫</h3>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm border-0 text-center">
      <div class="card-body">
        <h6 class="text-muted">Từ đơn hàng</h6>
        <h3 class="text-info fw-bold"><?= number_format($tongDonHang, 0, ',', '.') ?> ₫</h3>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm border-0 text-center">
      <div class="card-body">
        <h6 class="text-muted">Từ lịch hẹn</h6>
        <h3 class="text-primary fw-bold"><?= number_format($tongLichHen, 0, ',', '.') ?> ₫</h3>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-header bg-primary text-white d-flex justify-content-between">
    <span><i class="bi bi-calendar3"></i> Doanh thu theo ngày</span>
    <div>
      <button class="btn btn-light btn-sm" onclick="exportExcel()"><i class="bi bi-file-earmark-excel"></i> Xuất Excel</button>
      <button class="btn btn-light btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> In báo cáo</button>
    </div>
  </div>
  <div class="card-body">
    <canvas id="chartDoanhThu" height="100"></canvas>
    <hr>
    <table class="table table-bordered table-striped mt-3 text-center align-middle">
      <thead class="table-primary">
        <tr>
          <th>Ngày</th>
          <th>Doanh thu (VNĐ)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($doanhThuNgay as $r): ?>
          <tr>
            <td><?= date('d/m/Y', strtotime($r['Ngay'])) ?></td>
            <td class="fw-bold text-success"><?= number_format($r['DoanhThu'], 0, ',', '.') ?> ₫</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>
function exportExcel() {
  const wb = XLSX.utils.table_to_book(document.querySelector("table"), {sheet: "BaoCaoDoanhThu"});
  XLSX.writeFile(wb, "BaoCaoDoanhThu.xlsx");
}

const ctx = document.getElementById('chartDoanhThu');
const dataLabels = <?= json_encode(array_column($doanhThuNgay, 'Ngay')) ?>;
const dataValues = <?= json_encode(array_column($doanhThuNgay, 'DoanhThu')) ?>;

new Chart(ctx, {
  type: 'line',
  data: {
    labels: dataLabels,
    datasets: [{
      label: 'Doanh thu (VNĐ)',
      data: dataValues,
      borderColor: '#0077cc',
      backgroundColor: 'rgba(0,119,204,0.2)',
      fill: true,
      tension: 0.3
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false }},
    scales: { y: { beginAtZero: true } }
  }
});
</script>

<style>
@media print {
  .btn, .navbar, .card-header { display: none !important; }
}
</style>
