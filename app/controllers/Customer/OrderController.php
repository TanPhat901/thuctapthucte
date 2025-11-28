<?php
require_once __DIR__ . '/../../models/OrderModel.php';
require_once __DIR__ . '/../../models/Cart.php';
require_once __DIR__ . '/../../models/UserModel.php';

class OrderController {
    private $orderModel;
    private $cartModel;
    private $userModel;

    public function __construct() {
        $this->orderModel = new OrderModel();
        $this->cartModel = new Cart();
        $this->userModel = new UserModel();
    }

    public function checkout() {
        $userId = $_SESSION['user']['manguoidung'] ?? null;
        if (!$userId || empty($_POST['chon'])) {
            $_SESSION['toast'] = '❌ Bạn chưa chọn sản phẩm nào để đặt hàng.';
            header("Location: indexkh.php?mod=cart");
            exit;
        }
$paymentMethod = $_POST['payment_method'] ?? null;
if (!$paymentMethod) {
    $_SESSION['toast'] = '❌ Vui lòng chọn phương thức thanh toán';
    header('Location: indexkh.php?mod=cart&act=view');
    exit;
}

        // Lấy thông tin người dùng
        $user = $this->userModel->findById($userId);

        // Kiểm tra thông tin bắt buộc
        if (empty($user['ten']) || empty($user['sdt']) || empty($user['tinhthanh']) || empty($user['phuongxa']) || empty($user['diachi_chitiet'])) {
            $_SESSION['toast'] = '❌ Vui lòng cập nhật đầy đủ thông tin trước khi đặt hàng.';
            header("Location: indexkh.php?mod=auth&act=profile");
            exit;
        }

        $selectedIds = $_POST['chon'];
        $cartItems = $this->cartModel->getCartByUser($userId);

        // Lọc ra sản phẩm được chọn
        $selectedItems = array_filter($cartItems, function ($item) use ($selectedIds) {
            return in_array($item['id'], $selectedIds);
        });

        if (empty($selectedItems)) {
            $_SESSION['toast'] = '❌ Không có sản phẩm hợp lệ để đặt.';
            header("Location: indexkh.php?mod=cart");
            exit;
        }

        // Tính tổng tiền
        $total = 0;
        foreach ($selectedItems as $item) {
            $total += $item['giatien'] * $item['soluong'];
        }

        // Địa chỉ giao hàng
        $diachiGiao = $user['diachi_chitiet'] . ', ' . $user['phuongxa'] . ', ' . $user['tinhthanh'];

        // Tạo đơn hàng
        $orderId = $this->orderModel->createOrder($userId, $total, $diachiGiao, $paymentMethod);
if ($paymentMethod === 'VNPay') {
    // Lưu thông tin tạm vào SESSION
    $_SESSION['vnp_order'] = [
        'userId' => $userId,
        'total' => $total,
        'address' => $diachiGiao,
        'items' => $selectedItems
    ];

    // Chuyển hướng sang file xử lý thanh toán
    header('Location: /app/vnpay/vnpay_php/vnpay_create_payment.php?amount=' . $total);

    exit;
}


        // Lưu chi tiết đơn hàng
        foreach ($selectedItems as $item) {
            $this->orderModel->addOrderDetail($orderId, [
                'masanpham' => $item['masanpham'],
                'kichthuoc' => $item['kichthuoc'],
                'mausac' => $item['mausac'],
                'soluong' => $item['soluong'],
                'dongia' => $item['giatien']
            ]);
        }

        // Cập nhật giỏ hàng
        $this->cartModel->markAsOrdered($selectedIds);

        $_SESSION['toast'] = 'Đặt hàng thành công. Chúng tôi sẽ liên hệ sớm!';
        header("Location: indexkh.php?mod=cart");
        exit;
    }
    public function history() {
    $userId = $_SESSION['user']['manguoidung'] ?? null;
    if (!$userId) {
        $_SESSION['toast'] = '❌ Vui lòng đăng nhập để xem đơn hàng.';
        header("Location: indexkh.php?mod=auth&act=login");
        exit;
    }

    // Lấy trạng thái cần lọc từ URL
    $statusFilter = $_GET['status'] ?? 'all';

    // Map từ slug URL sang giá trị trong DB
    $statusMap = [
        'cho-xac-nhan' => 'Chờ xác nhận',
        'da-xac-nhan' => 'Đã xác nhận',
        'dang-giao' => 'Đang giao',
        'hoan-tat' => 'Hoàn tất',
        'da-huy' => 'Đã hủy'
    ];

    // Lấy giá trị thật để truy vấn
    $trangthaiDB = $statusMap[$statusFilter] ?? 'all';

    // Truy vấn đơn hàng theo trạng thái
    $orders = $this->orderModel->getOrdersByUser($userId, $trangthaiDB);

    // Gọi giao diện
    $content = __DIR__ .'/../../views/Customer/order_history.php';
    include __DIR__ .'/../../views/Customer/layout.php';
}
public function confirmReceived() {
    $madonhang = $_POST['madonhang'] ?? null;

    if (!$madonhang) {
        $_SESSION['toast'] = "❌ Thiếu mã đơn hàng.";
        header("Location: ?mod=order&act=history");
        exit;
    }

    $orderModel = new OrderModel();
    $orderModel->updateStatus($madonhang, 'Hoàn tất');

    $_SESSION['toast'] = "Bạn đã xác nhận nhận hàng thành công!";
    header("Location: ?mod=order&act=history");
}
public function requestCancel() {
    $madonhang = $_POST['madonhang'] ?? null;

    if (!$madonhang) {
        $_SESSION['toast'] = "Thiếu mã đơn hàng.";
        header("Location: ?mod=order&act=history");
        exit;
    }

    $orderModel = new OrderModel();
    $orderModel->updateStatus($madonhang, 'Yêu cầu huỷ');

    $_SESSION['toast'] = "Đã gửi yêu cầu huỷ đến cửa hàng.";
    header("Location: ?mod=order&act=history");
}

}