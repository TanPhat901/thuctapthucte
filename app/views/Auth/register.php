<h3 class="text-center mb-4">Đăng ký tài khoản</h3>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" action="?mod=auth&act=register" class="w-50 mx-auto">
  <div class="mb-3">
    <label>Họ và tên</label>
    <input type="text" name="ten" class="form-control" required value="<?= htmlspecialchars($_POST['ten'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label>Mật khẩu</label>
    <input type="password" name="matkhau" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Xác nhận mật khẩu</label>
    <input type="password" name="xacnhan" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success w-100">Đăng ký</button>
</form>
<style>
  /* CSS cho form đăng ký - đơn giản, không animation */
body {
    background-color: #f8f9fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 40px 0;
}

h3 {
    color: #333;
    font-weight: 600;
    margin-bottom: 30px;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    border-radius: 8px;
    padding: 12px 20px;
    margin-bottom: 20px;
}

.w-50 {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    border: 1px solid #e9ecef;
}

.mb-3 {
    margin-bottom: 20px;
}

label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 6px;
    display: block;
    font-size: 14px;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 16px;
    width: 100%;
    background-color: #fff;
    color: #495057;
}

.form-control:focus {
    border-color: #28a745;
    outline: none;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
}

.form-control:hover {
    border-color: #ced4da;
}

.btn-success {
    background-color: #28a745;
    border: none;
    border-radius: 8px;
    padding: 12px 24px;
    font-weight: 500;
    font-size: 16px;
    color: white;
    cursor: pointer;
    width: 100%;
}

.btn-success:hover {
    background-color: #218838;
}

.btn-success:active {
    background-color: #1e7e34;
}
 
</style>