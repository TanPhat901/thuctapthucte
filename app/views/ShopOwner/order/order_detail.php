<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .header-section h2 {
            margin: 0;
            font-size: 2rem;
            font-weight: 600;
        }
        
        .info-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            border: 1px solid #e9ecef;
        }
        
        .info-card h4 {
            color: #495057;
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-card h4 i {
            color: #667eea;
            font-size: 1.2rem;
        }
        
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .info-list li {
            padding: 12px 0;
            border-bottom: 1px solid #f1f3f4;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .info-list li:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #6c757d;
            min-width: 150px;
        }
        
        .info-value {
            color: #212529;
            flex: 1;
            text-align: right;
        }
        
        .badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .bg-info {
            background: #cce5ff !important;
            color: #004085 !important;
        }
        
        .products-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            border: 1px solid #e9ecef;
        }
        
        .table-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 25px;
            margin: 0;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .table-header i {
            font-size: 1.2rem;
        }
        
        .table-bordered {
            margin: 0;
            border: none;
        }
        
        .table-bordered th {
            background: #f8f9fa;
            color: #495057;
            font-weight: 600;
            padding: 15px;
            border: none;
            border-bottom: 2px solid #dee2e6;
        }
        
        .table-bordered td {
            padding: 15px;
            border: none;
            border-bottom: 1px solid #f1f3f4;
            vertical-align: middle;
        }
        
        .table-bordered tbody tr:hover {
            background: #f8f9fa;
        }
        
        .total-section {
            background: #f8f9fa;
            padding: 20px 25px;
            border-top: 2px solid #dee2e6;
            text-align: right;
        }
        
        .total-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: #dc3545;
        }
        
        .update-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            border: 1px solid #e9ecef;
        }
        
        .update-section h5 {
            color: #495057;
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .update-section h5 i {
            color: #28a745;
            font-size: 1.2rem;
        }
        
        .form-select {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
            color: white;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-1px);
            color: white;
        }
        
        .back-button {
            margin-top: 20px;
        }
        
        .price-text {
            font-weight: 600;
            color: #dc3545;
        }
        
        .product-name {
            font-weight: 600;
            color: #495057;
        }
        
        .product-details {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .quantity-badge {
            background: #e9ecef;
            color: #495057;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        @media (max-width: 768px) {
            .main-container {
                padding: 15px;
            }
            
            .header-section {
                padding: 20px;
            }
            
            .header-section h2 {
                font-size: 1.5rem;
            }
            
            .info-card {
                padding: 20px;
            }
            
            .info-list li {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .info-value {
                text-align: left;
            }
            
            .table-bordered {
                font-size: 0.875rem;
            }
            
            .table-bordered th,
            .table-bordered td {
                padding: 10px 8px;
            }
            
            .total-section {
                padding: 15px;
            }
            
            .total-amount {
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Header Section -->
        <div class="header-section">
            <h2><i class="fas fa-receipt"></i> Chi tiết đơn hàng #<?= $order['madonhang'] ?></h2>
        </div>

        <!-- Customer Information -->
        <div class="info-card">
            <h4><i class="fas fa-user"></i> Thông tin người đặt</h4>
            <ul class="info-list">
                <li>
                    <span class="info-label">Họ tên:</span>
                    <span class="info-value"><?= $order['tenkhachhang'] ?></span>
                </li>
                <li>
                    <span class="info-label">SĐT:</span>
                    <span class="info-value"><?= $order['sdt'] ?></span>
                </li>
                <li>
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?= $order['email'] ?></span>
                </li>
                <li>
                    <span class="info-label">Địa chỉ giao hàng:</span>
                    <span class="info-value"><?= $order['diachi_giao'] ?></span>
                </li>
                <li>
                    <span class="info-label">Ngày đặt:</span>
                    <span class="info-value"><?= $order['ngaydat'] ?></span>
                </li>
                <li>
                    <span class="info-label">Trạng thái hiện tại:</span>
                    <span class="info-value">
                        <span class="badge bg-info">
                            <i class="fas fa-info-circle"></i> <?= $order['trangthai'] ?>
                        </span>
                    </span>
                </li>
                <li>
                    <span class="info-label">Thanh toán:</span>
                    <span class="info-value"><?= $order['payment_method'] ?: 'Chưa có' ?></span>
                </li>
            </ul>
        </div>

        <!-- Product List -->
        <div class="products-table">
            <div class="table-header">
                <i class="fas fa-shopping-cart"></i>
                <span>Danh sách sản phẩm</span>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tên sản phẩm</th>
                        <th>Kích thước</th>
                        <th>Màu sắc</th>
                        <th>Số lượng</th>
                        <th>Đơn giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $tong = 0; foreach ($items as $item): $tong += $item['thanhtien']; ?>
                    <tr>
                        <td>
                            <div class="product-name"><?= $item['tensanpham'] ?></div>
                        </td>
                        <td><span class="product-details"><?= $item['kichthuoc'] ?></span></td>
                        <td><span class="product-details"><?= $item['mausac'] ?></span></td>
                        <td><span class="quantity-badge"><?= $item['soluong'] ?></span></td>
                        <td><span class="price-text"><?= number_format($item['dongia']) ?>₫</span></td>
                        <td><span class="price-text"><?= number_format($item['thanhtien']) ?>₫</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="total-section">
                <span class="total-amount">Tổng tiền: <?= number_format($tong) ?>₫</span>
            </div>
        </div>

        <!-- Update Status -->
        <div class="update-section">
            <h5><i class="fas fa-edit"></i> Cập nhật trạng thái đơn hàng</h5>
            <form method="POST" action="?mod=order&act=updateStatus" class="row g-2">
                <input type="hidden" name="madonhang" value="<?= $order['madonhang'] ?>">
                <div class="col-md-6">
                    <select class="form-select" name="trangthai">
                        <?php
                            $trangthai_arr = ['Chờ xác nhận', 'Đã xác nhận', 'Đang giao', 'Hoàn tất', 'Đã hủy'];
                            foreach ($trangthai_arr as $value):
                        ?>
                            <option value="<?= $value ?>" <?= $order['trangthai'] == $value ? 'selected' : '' ?>>
                                <?= $value ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-success" type="submit">
                        <i class="fas fa-save"></i> Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
<?php if ($order['trangthai'] === 'Yêu cầu huỷ'): ?>
<div class="mt-3 d-flex justify-content-end gap-2">
    <form method="POST" action="?mod=order&act=updateStatus">
        <input type="hidden" name="madonhang" value="<?= $order['madonhang'] ?>">
        <input type="hidden" name="trangthai" value="Đã hủy">
        <button class="btn btn-danger">✔️ Duyệt huỷ</button>
    </form>
</div>
<?php endif; ?>

        <!-- Back Button -->
        <div class="back-button">
            <a href="?mod=order&act=list" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách
            </a>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>