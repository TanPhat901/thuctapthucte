<?php
require_once __DIR__ . '/../../models/OrderModel.php';

class OrderController {
  public function list() {
    $orderModel = new OrderModel();
    $orders = $orderModel->getAllOrders();

    $content = __DIR__. '/../../views/ShopOwner/order/order_list.php';
    require_once __DIR__.  '/../../views/ShopOwner/layout.php';
  }
  public function detail() {
        $madonhang = $_GET['id'] ?? null;
        if (!$madonhang) {
            $_SESSION['toast'] = "Không tìm thấy đơn hàng.";
            header('Location: ?mod=order&act=list');
            exit;
        }

        $orderModel = new OrderModel();
        $order = $orderModel->getOrderDetail($madonhang);
        $items = $orderModel->getOrderItems($madonhang);

        $content = __DIR__ . '/../../views/ShopOwner/order/order_detail.php';
        require_once __DIR__ . '/../../views/ShopOwner/layout.php';
    }
    public function updateStatus() {
        $madonhang = $_POST['madonhang'];
        $trangthai = $_POST['trangthai'];

        $orderModel = new OrderModel();
        $success = $orderModel->updateStatus($madonhang, $trangthai);
if ($success && $trangthai === 'Hoàn tất') {
    $items = $orderModel->getOrderItems($madonhang);
    foreach ($items as $item) {
        $masanpham = $item['masanpham'];
        $kichthuoc = $item['kichthuoc'];
        $mausac = $item['mausac'];
        $soluong = $item['soluong'];

        // Gọi model để trừ kho
        $orderModel->reduceStock($masanpham, $kichthuoc, $mausac, $soluong);
    }
}

        $_SESSION['toast'] = $success ? "✅ Cập nhật trạng thái thành công!" : "❌ Cập nhật thất bại!";
        header("Location: ?mod=order&act=detail&id=$madonhang");
        exit;
    }
}
