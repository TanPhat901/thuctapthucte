<h2>Sửa danh mục</h2>

<form method="post" class="mt-3">
  <div class="mb-3">
    <label for="tendanhmuc" class="form-label">Tên danh mục</label>
    <input type="text" class="form-control" id="tendanhmuc" name="tendanhmuc" value="<?= htmlspecialchars($data['tendanhmuc']) ?>" required>
  </div>
  <div class="mb-3">
    <label for="mota" class="form-label">Mô tả</label>
    <textarea class="form-control" id="mota" name="mota" rows="3"><?= htmlspecialchars($data['mota']) ?></textarea>
  </div>
  <div class="mb-3">
    <label for="trangthai" class="form-label">Trạng thái</label>
    <select class="form-select" name="trangthai" id="trangthai">
      <option value="Hiển thị" <?= $data['trangthai'] == 'Hiển thị' ? 'selected' : '' ?>>Hiển thị</option>
      <option value="Ẩn" <?= $data['trangthai'] == 'Ẩn' ? 'selected' : '' ?>>Ẩn</option>
    </select>
  </div>
  <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
  <a href="?mod=category&act=list" class="btn btn-secondary">Huỷ</a>
</form>
<style>
    /* Modern Edit Category Form Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 20px;
}

/* Form Container */
.form-container {
    max-width: 600px;
    margin: 0 auto;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 30px;
    position: relative;
    overflow: hidden;
    animation: slideUp 0.5s ease-out;
}

.form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #3498db, #2ecc71, #f39c12);
    border-radius: 16px 16px 0 0;
}

/* Header */
h2 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 25px;
    text-align: center;
    font-size: 24px;
    position: relative;
    padding-bottom: 15px;
}

h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 50px;
    height: 3px;
    background: linear-gradient(90deg, #3498db, #2ecc71);
    border-radius: 2px;
}

/* Form Groups */
.mb-3 {
    margin-bottom: 20px;
}

/* Labels */
.form-label {
    display: block;
    color: #2c3e50;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Input Fields */
.form-control, .form-select {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: #fff;
    color: #2c3e50;
    font-family: inherit;
}

.form-control:focus, .form-select:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    transform: translateY(-2px);
}

.form-control:hover, .form-select:hover {
    border-color: #bdc3c7;
}

/* Textarea */
textarea.form-control {
    resize: vertical;
    min-height: 100px;
}

/* Select Dropdown */
.form-select {
    cursor: pointer;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%233498db' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
    padding-right: 40px;
    appearance: none;
}

/* Buttons */
.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    margin-right: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-primary {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(52, 152, 219, 0.6);
    color: white;
    text-decoration: none;
}

.btn-secondary {
    background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(149, 165, 166, 0.4);
}

.btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(149, 165, 166, 0.6);
    color: white;
    text-decoration: none;
}

/* Button Container */
.button-group {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-container {
        margin: 10px;
        padding: 20px;
    }
    
    h2 {
        font-size: 20px;
    }
    
    .button-group {
        flex-direction: column;
    }
    
    .btn {
        margin-right: 0;
        margin-bottom: 10px;
        width: 100%;
        text-align: center;
    }
}

/* Animation */
@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Focus Within Effect */
.mb-3:focus-within {
    transform: scale(1.02);
    transition: transform 0.3s ease;
}

/* Required Field Indicator */
.form-label.required::after {
    content: ' *';
    color: #e74c3c;
    font-weight: bold;
}

/* Success Message Style */
.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: none;
}

.alert-success {
    background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
    color: white;
}

.alert-danger {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    color: white;
}
</style>