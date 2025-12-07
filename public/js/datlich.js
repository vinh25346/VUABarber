document.addEventListener("DOMContentLoaded", () => {
  const checkboxes = document.querySelectorAll(".service-check");
  const tongTienEl = document.getElementById("tongTien");
  const tongTienHidden = document.getElementById("TongTienHidden"); // nếu có hidden input để gửi PHP

  if (!checkboxes.length || !tongTienEl) return;

  // 🧩 Hàm định dạng tiền tệ VNĐ
  const formatCurrency = (number) => {
    return new Intl.NumberFormat("vi-VN", {
      style: "currency",
      currency: "VND",
      minimumFractionDigits: 0,
    }).format(number);
  };

  // 🧩 Cập nhật tổng tiền
  const updateTotal = () => {
    let tong = 0;
    checkboxes.forEach((cb) => {
      if (cb.checked) tong += parseFloat(cb.dataset.gia || 0);
    });
    tongTienEl.textContent = formatCurrency(tong);

    // Nếu có input hidden => gửi về server
    if (tongTienHidden) tongTienHidden.value = tong;
  };

  // 🧩 Lắng nghe thay đổi checkbox
  checkboxes.forEach((cb) => cb.addEventListener("change", updateTotal));

  // Cập nhật ban đầu nếu đã có sẵn dịch vụ tick
  updateTotal();
});
