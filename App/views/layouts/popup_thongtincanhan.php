<!-- ========== POPUP THÔNG TIN CÁ NHÂN ========== -->
<style>
  .custom-modal .modal-content {
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0, 100, 200, 0.25);
    border: none;
    overflow: hidden;
  }
  .custom-modal .modal-header {
    background: linear-gradient(135deg, #007BFF, #00AEEF);
    color: #fff;
  }
  .custom-modal .modal-body {
    background: #ffffff;
    padding: 1.8rem;
  }
  .custom-modal .form-label {
    font-weight: 500;
    color: #0056b3;
  }
  .custom-modal input,
  .custom-modal select {
    border-radius: 10px;
    border: 1px solid #cfe2ff;
    transition: 0.2s;
  }
  .custom-modal input:focus,
  .custom-modal select:focus {
    border-color: #007bff;
    box-shadow: 0 0 6px rgba(0,123,255,0.3);
  }
  .custom-modal .modal-footer {
    background: #f8faff;
    border-top: 1px solid #e3f2fd;
    padding: 1rem 1.5rem;
  }
  .custom-modal .btn-primary {
    background: linear-gradient(135deg, #007BFF, #00AEEF);
    border: none;
    border-radius: 8px;
    font-weight: 500;
  }
  .custom-modal .btn-success {
    background: linear-gradient(135deg, #28a745, #34ce57);
    border: none;
    border-radius: 8px;
    font-weight: 500;
  }
</style>

<!-- ========== POPUP THÔNG TIN CÁ NHÂN ========== -->
<div class="modal fade custom-modal" id="popupThongTinCaNhan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"> Thông tin cá nhân</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="formCapNhatThongTin">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Mã người dùng</label>
              <input type="text" class="form-control" id="MaNguoiDung" name="MaNguoiDung" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label">Họ tên</label>
              <input type="text" class="form-control" id="HoTen" name="HoTen" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" id="Email" name="Email" readonly>
            </div>
            <div class="col-md-6">
              <label class="form-label">Số điện thoại</label>
              <input type="text" class="form-control" id="SoDienThoai" name="SoDienThoai" readonly>
            </div>
            <div class="col-md-6">
              <label class="form-label">Giới tính</label>
              <select class="form-select" id="GioiTinh" name="GioiTinh" disabled>
                <option value="">-- Chọn giới tính --</option>
                <option value="Nam">Nam</option>
                <option value="Nữ">Nữ</option>
                <option value="Khác">Khác</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Ngày sinh</label>
              <input type="date" class="form-control" id="NgaySinh" name="NgaySinh" readonly>
            </div>
            <div class="col-md-6">
              <label class="form-label">Địa chỉ</label>
              <input type="text" class="form-control" id="DiaChi" name="DiaChi" readonly>
            </div>
            <div class="col-md-6">
              <label class="form-label">Ngày tạo</label>
              <input type="text" class="form-control" id="NgayTao" name="NgayTao" readonly>
            </div>
          </div>
        </div>

        <div class="modal-footer" id="footerView">
          <button type="button" class="btn btn-secondary" id="btnDoiMatKhau"> Đổi mật khẩu</button>
          <button type="button" class="btn btn-primary" id="btnCapNhat"> Cập nhật</button>
        </div>

        <div class="modal-footer d-none" id="footerEdit">
          <button type="button" class="btn btn-secondary" id="btnDong">Đóng</button>
          <button type="submit" class="btn btn-success"> Lưu thay đổi</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ========== POPUP ĐỔI MẬT KHẨU ========== -->
<div class="modal fade custom-modal" id="popupDoiMatKhau" tabindex="-1" aria-labelledby="popupDoiMatKhauLabel" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="popupDoiMatKhauLabel"> Đổi mật khẩu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>

      <form id="formDoiMatKhau">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Mật khẩu hiện tại</label>
            <input type="password" class="form-control" id="MatKhauCu" name="MatKhauCu" placeholder="Nhập mật khẩu hiện tại" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Mật khẩu mới</label>
            <input type="password" class="form-control" id="MatKhauMoi" name="MatKhauMoi" placeholder="Nhập mật khẩu mới" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Nhập lại mật khẩu mới</label>
            <input type="password" class="form-control" id="NhapLaiMatKhauMoi" placeholder="Xác nhận lại mật khẩu mới" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
          <button type="submit" class="btn btn-primary"> Lưu mật khẩu</button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- ========== SCRIPT ========== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const modalInfo = new bootstrap.Modal(document.getElementById('popupThongTinCaNhan'));
  const modalPwdEl = document.getElementById('popupDoiMatKhau');
  let modalPwd = new bootstrap.Modal(modalPwdEl);

  const footerView = document.getElementById('footerView');
  const footerEdit = document.getElementById('footerEdit');

  //  Mở popup thông tin cá nhân
  const profileBtn = document.querySelector('a[href="#popupThongTinCaNhan"]');
  profileBtn?.addEventListener('click', function(e) {
    e.preventDefault();
    fetch('router.php?controller=user&action=getProfile')
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          const u = data.data;
          ['MaNguoiDung','HoTen','Email','SoDienThoai','GioiTinh','NgaySinh','DiaChi','NgayTao']
          .forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = u[id] ?? '';
          });
          modalInfo.show();
        } else {
          alert('Không thể tải thông tin!');
        }
      });
  });

  // 👉 Bật chế độ chỉnh sửa
  document.getElementById('btnCapNhat').addEventListener('click', function() {
    document.querySelectorAll('#formCapNhatThongTin input, #formCapNhatThongTin select').forEach(el => {
      if (el.id !== 'MaNguoiDung' && el.id !== 'NgayTao') {
        el.removeAttribute('readonly');
        el.removeAttribute('disabled');
      }
    });
    footerView.classList.add('d-none');
    footerEdit.classList.remove('d-none');
  });

  // 👉 Đóng chế độ chỉnh sửa
  document.getElementById('btnDong').addEventListener('click', function() {
    document.querySelectorAll('#formCapNhatThongTin input, #formCapNhatThongTin select').forEach(el => {
      el.setAttribute('readonly', true);
      if (el.tagName === 'SELECT') el.setAttribute('disabled', true);
    });
    footerEdit.classList.add('d-none');
    footerView.classList.remove('d-none');
  });

  // 👉 Cập nhật thông tin người dùng
  document.getElementById('formCapNhatThongTin').addEventListener('submit', function(e) {
    e.preventDefault();
    fetch('router.php?controller=user&action=updateProfile', {
      method: 'POST',
      body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      if (data.status === 'success') {
        footerEdit.classList.add('d-none');
        footerView.classList.remove('d-none');
        document.querySelectorAll('#formCapNhatThongTin input, #formCapNhatThongTin select').forEach(el => {
          el.setAttribute('readonly', true);
          if (el.tagName === 'SELECT') el.setAttribute('disabled', true);
        });
      }
    });
  });

  // 👉 Mở popup đổi mật khẩu
  document.getElementById('btnDoiMatKhau').addEventListener('click', function() {
    modalInfo.hide();
    modalPwd.show();
  });

  const closeBtn = modalPwdEl.querySelector('.btn.btn-secondary');
  closeBtn.addEventListener('click', function() {
    modalPwd.hide();
    modalPwdEl.addEventListener('hidden.bs.modal', () => {
      const instance = bootstrap.Modal.getInstance(modalPwdEl);
      if (instance) instance.dispose();
      document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
      document.body.classList.remove('modal-open');
      document.body.style.overflow = '';
      document.body.style.paddingRight = '';
      window.location.href = 'index.php';
    }, { once: true });
  });

  document.getElementById('formDoiMatKhau').addEventListener('submit', function(e) {
    e.preventDefault();

    const oldPass = document.getElementById('MatKhauCu').value.trim();
    const newPass = document.getElementById('MatKhauMoi').value.trim();
    const rePass = document.getElementById('NhapLaiMatKhauMoi').value.trim();

    if (!oldPass || !newPass || !rePass) {
      alert('⚠️ Vui lòng điền đầy đủ thông tin!');
      return;
    }
    if (newPass.length < 6) {
      alert('⚠️ Mật khẩu mới phải có ít nhất 6 ký tự!');
      return;
    }
    if (newPass !== rePass) {
      alert('❌ Mật khẩu mới không khớp!');
      return;
    }

    fetch('router.php?controller=user&action=changePassword', {
      method: 'POST',
      body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      if (data.status === 'success') {
        modalPwd.hide();
        modalPwdEl.addEventListener('hidden.bs.modal', () => {
          const instance = bootstrap.Modal.getInstance(modalPwdEl);
          if (instance) instance.dispose();
          document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
          document.body.classList.remove('modal-open');
          document.body.style.overflow = '';
          document.body.style.paddingRight = '';
          window.location.href = 'index.php';
        }, { once: true });
      }
    })
    .catch(() => alert('❌ Lỗi hệ thống, vui lòng thử lại sau!'));
  });
});
</script>


