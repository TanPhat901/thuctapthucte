<?php
session_start();
require_once("./config.php");
require_once __DIR__ . '/../../models/OrderModel.php';
require_once __DIR__ . '/../../models/Cart.php';

$vnp_SecureHash = $_GET['vnp_SecureHash'];
$inputData = array();
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $inputData[$key] = $value;
    }
}

unset($inputData['vnp_SecureHash']);
ksort($inputData);
$i = 0;
$hashData = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

// Kiểm tra tính hợp lệ của chữ ký và trạng thái thanh toán
if ($secureHash == $vnp_SecureHash && $_GET['vnp_ResponseCode'] == '00') {
    // Thanh toán thành công
    
    // Lấy thông tin đơn hàng từ SESSION
    if (isset($_SESSION['vnp_order'])) {
        $orderData = $_SESSION['vnp_order'];
        
        $orderModel = new OrderModel();
        $cartModel = new Cart();
        
        // Tạo đơn hàng với trạng thái đã thanh toán
        $orderId = $orderModel->createOrder(
            $orderData['userId'], 
            $orderData['total'], 
            $orderData['address'], 
            'VNPay',
            'Đã thanh toán' // Trạng thái thanh toán
        );
        
        // Lưu chi tiết đơn hàng
        foreach ($orderData['items'] as $item) {
            $orderModel->addOrderDetail($orderId, [
                'masanpham' => $item['masanpham'],
                'kichthuoc' => $item['kichthuoc'],
                'mausac' => $item['mausac'],
                'soluong' => $item['soluong'],
                'dongia' => $item['giatien']
            ]);
        }
        
        // Lấy danh sách ID để cập nhật giỏ hàng
        $selectedIds = array_column($orderData['items'], 'id');
        $cartModel->markAsOrdered($selectedIds);
        
        // Xóa thông tin tạm khỏi SESSION
        unset($_SESSION['vnp_order']);
        
        // Thiết lập thông báo thành công
        $_SESSION['toast'] = '✅ Thanh toán và đặt hàng thành công! Chúng tôi sẽ liên hệ sớm!';
        
        // Chuyển hướng về giỏ hàng
        header("Location: /public/indexkh.php?mod=cart");
        exit;
    } else {
        // Không có thông tin đơn hàng trong SESSION
        $_SESSION['toast'] = '❌ Có lỗi xảy ra. Vui lòng thử lại.';
        header("Location: /public/indexkh.php?mod=cart");
        exit;
    }
} else {
    // Thanh toán thất bại hoặc chữ ký không hợp lệ
    if (isset($_SESSION['vnp_order'])) {
        unset($_SESSION['vnp_order']); // Xóa thông tin tạm
    }
    
    if ($secureHash != $vnp_SecureHash) {
        $_SESSION['toast'] = '❌ Chữ ký không hợp lệ. Vui lòng thử lại.';
    } else {
        $_SESSION['toast'] = '❌ Thanh toán không thành công. Vui lòng thử lại.';
    }
    
    header("Location: /public/indexkh.php?mod=cart");
    exit;
}
?>