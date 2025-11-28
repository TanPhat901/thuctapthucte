<div class="container">
  <h2 class="mb-4">Danh Sách Slider</h2>

  <!-- THỐNG KÊ -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card text-bg-primary shadow">
        <div class="card-body">
          <h5 class="card-title">Tổng số slider</h5>
          <p class="card-text fs-4"><?= $total ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-bg-success shadow">
        <div class="card-body">
          <h5 class="card-title">Đang hiển thị</h5>
          <p class="card-text fs-4"><?= $active ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-bg-secondary shadow">
        <div class="card-body">
          <h5 class="card-title">Đang ẩn</h5>
          <p class="card-text fs-4"><?= $inactive ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- DANH SÁCH -->
  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Tiêu đề</th>
        <th>Mô tả</th>
        <th>Ảnh</th>
        <th>Trạng thái</th>
        <th>Ngày tạo</th>
        <th>Hành động</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($sliders as $s): ?>
        <tr>
          <td><?= $s['maslider'] ?></td>
          <td><?= htmlspecialchars($s['tieude']) ?></td>
          <td><?= htmlspecialchars($s['mota']) ?></td>
          <td>
            <img src="../uploads/sliders/<?= $s['hinhanh'] ?>" width="100" alt="Ảnh slider">
          </td>
          <td><?= htmlspecialchars($s['trangthai']) ?></td>
          <td><?= $s['ngaytao'] ?></td>
          <td>
            <a href="?mod=slider&act=edit&id=<?= $s['maslider'] ?>" class="btn btn-sm btn-warning mb-1">Sửa</a>
            <a href="?mod=slider&act=delete&id=<?= $s['maslider'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Bạn có chắc muốn xóa slider này không?')">Xóa</a>
            <?php
              $next = $s['trangthai'] === 'hiển thị' ? 'ẩn' : 'hiển thị';
            ?>
            <a href="?mod=slider&act=toggle&id=<?= $s['maslider'] ?>" class="btn btn-sm btn-secondary">
              → <?= $next ?>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<style>
    /* CSS tùy chỉnh đơn giản cho giao diện Slider */
:root {
    --primary-color: #0d6efd;
    --success-color: #198754;
    --warning-color: #fd7e14;
    --danger-color: #dc3545;
    --secondary-color: #6c757d;
    --light-gray: #f8f9fa;
    --border-color: #dee2e6;
    --text-dark: #212529;
    --text-muted: #6c757d;
}

/* Container chính */
.container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 2rem;
    margin-top: 1rem;
    margin-bottom: 1rem;
}

/* Tiêu đề chính */
.container h2 {
    color: var(--text-dark);
    font-weight: 600;
    text-align: center;
    margin-bottom: 2rem !important;
    position: relative;
}

.container h2::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: var(--primary-color);
    border-radius: 2px;
}

/* Cards thống kê */
.card {
    border: none !important;
    border-radius: 10px !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08) !important;
    transition: box-shadow 0.2s ease;
}

.card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12) !important;
}

.card-body {
    padding: 1.5rem !important;
}

.card-title {
    font-size: 1rem !important;
    font-weight: 500 !important;
    margin-bottom: 0.8rem !important;
}

.card-text {
    font-weight: 600 !important;
    font-size: 1.8rem !important;
    margin: 0 !important;
}

/* Bảng dữ liệu */
.table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    border: 1px solid var(--border-color) !important;
}

.table thead th {
    background: var(--text-dark) !important;
    color: white !important;
    font-weight: 500;
    padding: 1rem !important;
    border: none !important;
    font-size: 0.9rem;
}

.table tbody td {
    padding: 1rem !important;
    vertical-align: middle !important;
    border-top: 1px solid var(--border-color) !important;
}

.table tbody tr:hover {
    background-color: var(--light-gray) !important;
}

/* Hình ảnh */
.table img {
    border-radius: 6px !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
    object-fit: cover;
    height: 60px;
}

/* Buttons */
.btn {
    border-radius: 6px !important;
    font-weight: 500 !important;
    border: none !important;
    transition: opacity 0.2s ease;
}

.btn:hover {
    opacity: 0.9;
}

.btn-warning {
    background-color: var(--warning-color) !important;
    color: white !important;
}

.btn-danger {
    background-color: var(--danger-color) !important;
    color: white !important;
}

.btn-secondary {
    background-color: var(--secondary-color) !important;
    color: white !important;
}

/* Styling cho nội dung bảng */
.table td:first-child {
    font-weight: 600;
    color: var(--primary-color);
    font-size: 0.9rem;
}

.table td:nth-child(2) {
    font-weight: 500;
    color: var(--text-dark);
    max-width: 200px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.table td:nth-child(3) {
    color: var(--text-muted);
    font-size: 0.9rem;
    max-width: 250px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.table td:nth-child(5) {
    font-weight: 500;
    text-transform: capitalize;
    font-size: 0.9rem;
}

.table td:nth-child(6) {
    color: var(--text-muted);
    font-size: 0.9rem;
}

/* Responsive */
@media (max-width: 768px) {
    .container {
        margin: 0.5rem;
        padding: 1rem;
        border-radius: 8px;
    }
    
    .container h2 {
        font-size: 1.4rem;
    }
    
    .table {
        font-size: 0.85rem;
    }
    
    .table img {
        width: 50px !important;
        height: 40px;
    }
    
    .btn-sm {
        font-size: 0.75rem !important;
        padding: 0.3rem 0.6rem !important;
    }
    
    .card-text {
        font-size: 1.5rem !important;
    }
}

/* Spacing cho buttons */
.btn-sm {
    margin-right: 0.25rem;
    margin-bottom: 0.25rem;
}

/* Cải tiến typography */
.table {
    font-size: 0.9rem;
}

.table th {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Focus states */
.btn:focus {
    box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25) !important;
}

.btn-warning:focus {
    box-shadow: 0 0 0 2px rgba(253, 126, 20, 0.25) !important;
}

.btn-danger:focus {
    box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.25) !important;
}

.btn-secondary:focus {
    box-shadow: 0 0 0 2px rgba(108, 117, 125, 0.25) !important;
}
</style>