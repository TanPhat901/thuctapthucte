<link rel="stylesheet" href="/public/css/oder.css">

<div class="container">
    <!-- Header -->
    <div class="page-header">
        <h3>🧾 Đơn hàng của bạn</h3>
    </div>

    <!-- Thanh phân loại đơn hàng -->
    <?php
        $statusFilter = $_GET['status'] ?? 'all';
        $trangthais = [
            'all' => 'Tất cả',
            'cho-xac-nhan' => 'Chờ xác nhận',
            'da-xac-nhan' => 'Đã xác nhận',
            'dang-giao' => 'Đang giao',
            'hoan-tat' => 'Hoàn tất',
            'da-huy' => 'Đã hủy'
        ];
    ?>
    <div class="order-filters">
        <ul class="order-tab-container">
            <?php foreach ($trangthais as $slug => $label): ?>
            <li class="order-tab-item">
                <a class="order-tab-link <?= ($statusFilter == $slug) ? 'active-filter' : '' ?>" 
                   href="?mod=order&act=history&status=<?= $slug ?>">
                    <?= $label ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Danh sách đơn hàng -->
    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <div class="empty-icon">🔍</div>
            <div class="empty-title">Chưa có đơn hàng nào</div>
            <div class="empty-text">Bạn chưa có đơn hàng nào. Hãy khám phá các sản phẩm của chúng tôi!</div>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): 
            $details = $this->orderModel->getOrderDetails($order['madonhang']);
            $status = $order['trangthai'];
            $step = match ($status) {
                'Chờ xác nhận' => 1,
                'Đã xác nhận' => 2,
                'Đang giao' => 3,
                'Chờ khách nhận' => 4,
                'Hoàn tất' => 5,
                'Yêu cầu huỷ', 'Đã hủy' => 0,
                default => 0
            };
        ?>
        <div class="order-card">
            <div class="order-header">
                <div class="d-flex">
                    <div><strong>🧾 Mã đơn hàng:</strong> #<?= $order['madonhang'] ?></div>
                    <span class="badge bg-<?= $status === 'Đã hủy' ? 'danger' : ($status === 'Hoàn tất' ? 'success' : 'info') ?>">
                        <?= $status ?>
                    </span>
                </div>
            </div>

            <div class="order-body">
                <p><strong>📅 Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['ngaydat'])) ?></p>
                <p><strong>📦 Phương thức thanh toán:</strong> <?= ucfirst($order['payment_method']) ?></p>
                <p><strong>📍 Địa chỉ giao hàng:</strong> <?= htmlspecialchars($order['diachi_giao']) ?></p>
                <p><strong>💰 Tổng tiền:</strong> <?= number_format($order['tongtien'], 0, ',', '.') ?>đ</p>

                <!-- Stepper + List trạng thái -->
                <div class="tracking-section">
                    <h5 class="tracking-title">📍 Theo dõi đơn hàng:</h5>

                    <?php if ($status === 'Đã hủy'): ?>
                        <div class="alert alert-danger">❌ Đơn hàng đã bị huỷ</div>
                    <?php else: ?>
                        <div class="progress">
                            <div class="progress-bar" style="width: <?= ($step * 20) ?>%;">
                                <?= $status ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Chi tiết sản phẩm -->
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Size</th>
                                <th>Màu</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($details as $d): ?>
                            <tr>
                                <td><?= htmlspecialchars($d['tensanpham']) ?></td>
                                <td><?= $d['kichthuoc'] ?></td>
                                <td><?= $d['mausac'] ?></td>
                                <td><?= $d['soluong'] ?></td>
                                <td><?= number_format($d['dongia'], 0, ',', '.') ?>đ</td>
                                <td><?= number_format($d['dongia'] * $d['soluong'], 0, ',', '.') ?>đ</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Nút hành động -->
                <div class="action-buttons">
                    <?php if ($order['trangthai'] === 'Chờ khách nhận'): ?>
                        <form action="?mod=order&act=confirmReceived" method="post">
                            <input type="hidden" name="madonhang" value="<?= $order['madonhang'] ?>">
                            <button class="btn btn-success">✅ Tôi đã nhận hàng</button>
                        </form>
                    <?php endif; ?>

                    <?php if (in_array($order['trangthai'], ['Chờ xác nhận'])): ?>
                        <form action="?mod=order&act=requestCancel" method="post">
                            <input type="hidden" name="madonhang" value="<?= $order['madonhang'] ?>">
                            <button class="btn btn-outline-danger">🛑 Yêu cầu huỷ đơn</button>
                        </form>
                    <?php endif; ?>

                    <?php if ($order['trangthai'] === 'Hoàn tất'): ?>
                        <a href="?mod=review&act=write&id=<?= $order['madonhang'] ?>" class="btn btn-warning">
                            ✍️ Đánh giá sản phẩm
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>