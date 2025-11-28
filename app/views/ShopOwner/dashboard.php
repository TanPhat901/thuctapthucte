<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê tổng quan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --success-color: #059669;
            --warning-color: #d97706;
            --danger-color: #dc2626;
            --info-color: #0891b2;
            --dark-color: #1e293b;
            --light-bg: #f8fafc;
            --card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --border-radius: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-color);
            line-height: 1.6;
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--secondary-color);
            font-size: 1rem;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            margin-bottom: 2rem;
            border: 1px solid #e2e8f0;
        }

        .filter-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--dark-color);
        }

        .form-control, .btn {
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 500;
            padding: 0.6rem 1.5rem;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        /* KPI Cards */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .kpi-card {
            background: white;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--accent-color);
        }

        .kpi-card.revenue::before { background: var(--success-color); }
        .kpi-card.orders::before { background: var(--info-color); }
        .kpi-card.customers::before { background: var(--warning-color); }
        .kpi-card.aov::before { background: var(--secondary-color); }

        .kpi-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.2rem;
            color: white;
        }

        .kpi-card.revenue .kpi-icon { background: var(--success-color); }
        .kpi-card.orders .kpi-icon { background: var(--info-color); }
        .kpi-card.customers .kpi-icon { background: var(--warning-color); }
        .kpi-card.aov .kpi-icon { background: var(--secondary-color); }

        .kpi-title {
            font-size: 0.9rem;
            color: var(--secondary-color);
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .kpi-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-color);
            line-height: 1.2;
        }

        /* Chart Cards */
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 2rem;
            margin-bottom: 2.5rem;
        }

        .chart-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .chart-header {
            padding: 1.5rem 1.5rem 0;
            border-bottom: none;
        }

        .chart-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-color);
            display: flex;
            align-items: center;
        }

        .chart-title i {
            margin-right: 0.5rem;
            color: var(--primary-color);
        }

        .chart-body {
            padding: 1.5rem;
            height: 300px;
        }

        /* Table Section */
        .table-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 2.5rem;
        }

        .table-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .table-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-color);
            display: flex;
            align-items: center;
        }

        .table-title i {
            margin-right: 0.5rem;
            color: var(--primary-color);
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .modern-table thead th {
            background: #f8fafc;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--secondary-color);
            border-bottom: 2px solid #e2e8f0;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .modern-table tbody td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: var(--dark-color);
        }

        .modern-table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Inventory Section */
        .inventory-section {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .inventory-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .inventory-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-color);
            display: flex;
            align-items: center;
        }

        .inventory-title i {
            margin-right: 0.5rem;
            color: var(--primary-color);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                padding: 1rem;
            }
            
            .kpi-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .chart-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .table-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .chart-body {
                height: 250px;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .nav-link {
                display: flex
;
    align-items: center;
    padding: 0.75rem 1.5rem;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-weight: 500;
    border-radius: 0;
    position: relative;
        }
    </style>
</head>
<body>

<div class="main-container">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">Dashboard Thống Kê</h1>
        <p class="page-subtitle">Tổng quan hoạt động kinh doanh và phân tích dữ liệu</p>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <h3 class="filter-title"><i class="fas fa-filter"></i> Bộ lọc thời gian</h3>
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="from_date" class="form-label">Từ ngày</label>
                <input type="date" id="from_date" name="from_date" class="form-control" value="<?= $_GET['from_date'] ?? '' ?>">
            </div>
            <div class="col-md-4">
                <label for="to_date" class="form-label">Đến ngày</label>
                <input type="date" id="to_date" name="to_date" class="form-control" value="<?= $_GET['to_date'] ?? '' ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block">
                    <i class="fas fa-search"></i> Áp dụng bộ lọc
                </button>
            </div>
        </form>
    </div>

    <!-- KPI Cards -->
    <div class="kpi-grid">
        <div class="kpi-card revenue">
            <div class="kpi-header">
                <div class="kpi-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div>
                    <div class="kpi-title">Tổng doanh thu</div>
                    <div class="kpi-value"><?= number_format($tongdoanhthu ?? 0) ?> ₫</div>
                </div>
            </div>
        </div>
        
        <div class="kpi-card orders">
            <div class="kpi-header">
                <div class="kpi-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div>
                    <div class="kpi-title">Tổng đơn hàng</div>
                    <div class="kpi-value"><?= $tongdonhang ?? 0 ?></div>
                </div>
            </div>
        </div>
        
        <div class="kpi-card customers">
            <div class="kpi-header">
                <div class="kpi-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="kpi-title">Khách hàng</div>
                    <div class="kpi-value"><?= $tongkhachhang ?? 0 ?></div>
                </div>
            </div>
        </div>
        
        <div class="kpi-card aov">
            <div class="kpi-header">
                <div class="kpi-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <div class="kpi-title">Doanh thu TB/đơn</div>
                    <div class="kpi-value"><?= number_format($aov ?? 0) ?> ₫</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="chart-grid">
        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title">
                    <i class="fas fa-chart-area"></i>
                    Doanh thu theo ngày
                </h3>
            </div>
            <div class="chart-body">
                <canvas id="doanhthuChart"></canvas>
            </div>
        </div>
        
        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title">
                    <i class="fas fa-chart-bar"></i>
                    Top sản phẩm bán chạy
                </h3>
            </div>
            <div class="chart-body">
                <canvas id="topProductChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tables -->
    <div class="table-grid">
        <div class="table-card">
            <div class="table-header">
                <h3 class="table-title">
                    <i class="fas fa-tasks"></i>
                    Đơn hàng theo trạng thái
                </h3>
            </div>
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Trạng thái</th>
                            <th>Số đơn</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trangthai ?? [] as $tt): ?>
                            <tr>
                                <td><?= htmlspecialchars($tt['ten']) ?></td>
                                <td><strong><?= number_format($tt['soluong']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h3 class="table-title">
                    <i class="fas fa-folder-open"></i>
                    Doanh thu theo danh mục
                </h3>
            </div>
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Danh mục</th>
                            <th>Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($danhmuc ?? [] as $dm): ?>
                            <tr>
                                <td><?= htmlspecialchars($dm['tendanhmuc']) ?></td>
                                <td><strong><?= number_format($dm['tongdoanhthu'] ?? 0) ?> ₫</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Inventory Section -->
    <div class="inventory-section">
        <div class="inventory-header">
            <h3 class="inventory-title">
                <i class="fas fa-warehouse"></i>
                Tình trạng tồn kho
            </h3>
        </div>
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Mã sản phẩm</th>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng tồn</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tonkho ?? [] as $sp): ?>
                        <tr>
                            <td><code><?= htmlspecialchars($sp['masanpham']) ?></code></td>
                            <td><?= htmlspecialchars($sp['tensanpham']) ?></td>
                            <td><strong><?= number_format($sp['tonkho']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Modern chart configurations
    const chartDefaults = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    usePointStyle: true,
                    padding: 20,
                    font: {
                        size: 12
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0,0,0,0.1)'
                },
                ticks: {
                    font: {
                        size: 11
                    }
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    font: {
                        size: 11
                    }
                }
            }
        }
    };

    // Revenue Chart
    const doanhthuChart = new Chart(document.getElementById('doanhthuChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($doanhthu_labels ?? []) ?>,
            datasets: [{
                label: 'Doanh thu (₫)',
                data: <?= json_encode($doanhthu_data ?? []) ?>,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#2563eb',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            ...chartDefaults,
            scales: {
                ...chartDefaults.scales,
                y: {
                    ...chartDefaults.scales.y,
                    ticks: {
                        ...chartDefaults.scales.y.ticks,
                        callback: function(value) {
                            return new Intl.NumberFormat('vi-VN').format(value) + ' ₫';
                        }
                    }
                }
            }
        }
    });

    // Top Products Chart
    const topProductChart = new Chart(document.getElementById('topProductChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($topsanpham ?? [], 'tensanpham')) ?>,
            datasets: [{
                label: 'Số lượng bán',
                data: <?= json_encode(array_column($topsanpham ?? [], 'soluongban')) ?>,
                backgroundColor: '#059669',
                borderColor: '#047857',
                borderWidth: 1,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            ...chartDefaults,
            scales: {
                ...chartDefaults.scales,
                y: {
                    ...chartDefaults.scales.y,
                    ticks: {
                        ...chartDefaults.scales.y.ticks,
                        callback: function(value) {
                            return new Intl.NumberFormat('vi-VN').format(value);
                        }
                    }
                }
            }
        }
    });

    // Add loading states and error handling
    window.addEventListener('load', function() {
        // Charts are loaded
        console.log('Dashboard loaded successfully');
    });
</script>

</body>
</html>