<h2>Danh sách danh mục</h2>
<table class="table table-bordered table-hover mt-3">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Tên danh mục</th>
      <th>Mô tả</th>
      <th>Trạng thái</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($data as $index => $dm): ?>
      <tr>
        <td><?= $index + 1 ?></td>
        <td><?= htmlspecialchars($dm['tendanhmuc']) ?></td>
        <td><?= htmlspecialchars($dm['mota']) ?></td>
        <td>
          <a href="?mod=category&act=list&toggle=<?= $dm['trangthai'] ?>&id=<?= $dm['madanhmuc'] ?>"
             class="btn btn-sm <?= $dm['trangthai'] === 'Hiển thị' ? 'btn-success' : 'btn-secondary' ?>">
            <?= $dm['trangthai'] ?>
          </a>
        </td>
        <td>
          <a href="?mod=category&act=edit&id=<?= $dm['madanhmuc'] ?>" class="btn btn-warning btn-sm">Sửa</a>
          <a href="?mod=category&act=list&delete=<?= $dm['madanhmuc'] ?>" 
             class="btn btn-danger btn-sm"
             onclick="return confirm('Bạn có chắc muốn xoá?')">
            Xoá
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<style>
    /* Modern Category Table Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f9fa;
    color: #333;
}

h2 {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 3px solid #3498db;
    display: inline-block;
}

/* Table Container */
.table-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    margin-top: 20px;
}

/* Table Styles */
.table {
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

/* Header Styles */
.table-dark th {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.5px;
    padding: 15px 12px;
    border: none;
    position: relative;
}

.table-dark th:first-child {
    border-top-left-radius: 12px;
}

.table-dark th:last-child {
    border-top-right-radius: 12px;
}

/* Body Styles */
.table tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #e9ecef;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
    transform: translateX(2px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.table tbody tr:last-child {
    border-bottom: none;
}

.table tbody tr:last-child td:first-child {
    border-bottom-left-radius: 12px;
}

.table tbody tr:last-child td:last-child {
    border-bottom-right-radius: 12px;
}

.table td {
    padding: 15px 12px;
    vertical-align: middle;
    border: none;
    color: #2c3e50;
}

/* Index Column */
.table td:first-child {
    font-weight: 600;
    color: #3498db;
    font-size: 14px;
    width: 60px;
    text-align: center;
}

/* Status Buttons */
.btn-success {
    background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
    border: none;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(46, 204, 113, 0.4);
    color: white;
    text-decoration: none;
}

.btn-secondary {
    background: linear-gradient(135deg, #7f8c8d 0%, #95a5a6 100%);
    border: none;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(149, 165, 166, 0.4);
    color: white;
    text-decoration: none;
}

/* Action Buttons */
.btn-warning {
    background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
    border: none;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    margin-right: 5px;
}

.btn-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(243, 156, 18, 0.4);
    color: white;
    text-decoration: none;
}

.btn-danger {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    border: none;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(231, 76, 60, 0.4);
    color: white;
    text-decoration: none;
}

/* Responsive Design */
@media (max-width: 768px) {
    .table-container {
        border-radius: 8px;
        margin: 10px;
    }
    
    .table td, .table th {
        padding: 10px 8px;
        font-size: 12px;
    }
    
    .btn-sm {
        padding: 4px 8px;
        font-size: 10px;
    }
    
    h2 {
        font-size: 20px;
        margin: 10px;
    }
}

/* Animation for page load */
.table-container {
    animation: slideUp 0.5s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>