<h3>Thông tin cá nhân</h3>
<form action="indexkh.php?mod=auth&act=updateProfile" method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <label>Họ tên</label>
    <input type="text" name="ten" class="form-control" value="<?= htmlspecialchars($user['ten']) ?>">
  </div>

  <div class="mb-3">
    <label>Email (không thay đổi)</label>
    <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
  </div>

  <div class="mb-3">
    <label>Tỉnh/Thành phố</label>
    <input type="text" name="tinhthanh" class="form-control" value="<?= htmlspecialchars($user['tinhthanh']) ?>">
  </div>

  <div class="mb-3">
    <label>Phường/Xã</label>
    <input type="text" name="phuongxa" class="form-control" value="<?= htmlspecialchars($user['phuongxa']) ?>">
  </div>

  <div class="mb-3">
    <label>Địa chỉ cụ thể</label>
    <input type="text" name="diachi_chitiet" class="form-control" value="<?= htmlspecialchars($user['diachi_chitiet']) ?>">
  </div>

  <div class="mb-3">
    <label>Số điện thoại</label>
    <input type="text" name="sdt" class="form-control" value="<?= htmlspecialchars($user['sdt']) ?>">
  </div>

  <div class="mb-3">
    <label>Ngày sinh</label>
    <input type="date" name="ngaysinh" class="form-control" value="<?= htmlspecialchars($user['ngaysinh']) ?>">
  </div>

  <div class="mb-3">
    <label>Giới tính</label>
    <select name="gioitinh" class="form-select">
      <option value="">-- Chọn --</option>
      <option value="Nam" <?= $user['gioitinh'] == 'Nam' ? 'selected' : '' ?>>Nam</option>
      <option value="Nữ" <?= $user['gioitinh'] == 'Nữ' ? 'selected' : '' ?>>Nữ</option>
      <option value="Khác" <?= $user['gioitinh'] == 'Khác' ? 'selected' : '' ?>>Khác</option>
    </select>
  </div>

  <div class="mb-3">
    <label>Ảnh đại diện</label><br>
    <?php if (!empty($user['anhdaidien'])): ?>
      <img src="<?= UPLOAD_URL . htmlspecialchars($user['anhdaidien']) ?>" width="100" class="mb-2"><br>
    <?php endif; ?>
    <input type="file" name="anhdaidien" class="form-control">
  </div>

  <button type="submit" class="btn btn-primary">Cập nhật</button>
</form>
<style>
  /* CSS cho form thông tin cá nhân với bố cục 2 cột */
body {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 20px 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

h3 {
    color: #333;
    font-weight: 600;
    margin-bottom: 40px;
    text-align: center;
    position: relative;
    opacity: 0;
    animation: fadeInDown 0.6s ease forwards;
    font-size: 28px;
}

h3::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 2px;
}

form {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 40px;
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    opacity: 0;
    animation: fadeInUp 0.8s ease 0.2s forwards;
}

.mb-3 {
    margin-bottom: 24px;
    opacity: 0;
    animation: fadeInLeft 0.6s ease forwards;
}

.mb-3:nth-child(1) { animation-delay: 0.3s; }
.mb-3:nth-child(2) { animation-delay: 0.4s; }
.mb-3:nth-child(3) { animation-delay: 0.5s; }
.mb-3:nth-child(4) { animation-delay: 0.6s; }
.mb-3:nth-child(5) { animation-delay: 0.7s; }
.mb-3:nth-child(6) { animation-delay: 0.8s; }
.mb-3:nth-child(7) { animation-delay: 0.9s; }
.mb-3:nth-child(8) { animation-delay: 1s; }
.mb-3:nth-child(9) { animation-delay: 1.1s; }

label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 8px;
    display: block;
    font-size: 14px;
    transition: color 0.3s ease;
}

.form-control, .form-select {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 16px;
    width: 100%;
    background-color: #fff;
    color: #495057;
    transition: all 0.3s ease;
    position: relative;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.form-control:hover, .form-select:hover {
    border-color: #ced4da;
    transform: translateY(-1px);
}

.form-control:disabled {
    background-color: #f8f9fa;
    color: #6c757d;
    cursor: not-allowed;
    opacity: 0.7;
}

.mb-3:hover label {
    color: #667eea;
}

/* Styling cho ảnh đại diện */
img {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 3px solid #fff;
}

img:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
}

/* File input styling */
input[type="file"] {
    border: 2px dashed #e9ecef;
    background-color: #f8f9fa;
    cursor: pointer;
    position: relative;
}

input[type="file"]:hover {
    border-color: #667eea;
    background-color: #f0f2ff;
}

input[type="file"]:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

/* Button styling */
.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 10px;
    padding: 14px 32px;
    font-weight: 500;
    font-size: 16px;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    opacity: 0;
    animation: fadeInUp 0.6s ease 1.2s forwards;
}

.btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-primary:hover::before {
    left: 100%;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

.btn-primary:active {
    transform: translateY(0);
}

/* Animations */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInLeft {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Grid layout cho form lớn */
@media (min-width: 768px) {
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    
    .form-row .mb-3 {
        margin-bottom: 24px;
    }
}

/* Responsive */
@media (max-width: 768px) {
    form {
        padding: 25px 20px;
        margin: 0 10px;
    }
    
    h3 {
        font-size: 20px;
    }
    
    .form-control, .form-select {
        padding: 10px 14px;
        font-size: 14px;
    }
    
    .btn-primary {
        padding: 12px 24px;
        font-size: 14px;
        width: 100%;
    }
    
    img {
        width: 80px !important;
    }
}

/* Hiệu ứng khi form được submit */
form.submitting {
    opacity: 0.7;
    pointer-events: none;
}

form.submitting .btn-primary {
    background: #6c757d;
    cursor: not-allowed;
}

/* Focus visible cho accessibility */
.form-control:focus-visible, 
.form-select:focus-visible,
.btn-primary:focus-visible {
    outline: 2px solid #667eea;
    outline-offset: 2px;
}
button.btn.btn-primary {
  height: 60px;
}
</style>