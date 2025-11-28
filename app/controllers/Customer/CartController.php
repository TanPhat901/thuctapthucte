<?php
require_once __DIR__ . '/../../models/Cart.php';
require_once __DIR__ . '/../../../config/database.php';
 // thêm kết nối DB để lấy giá
require_once __DIR__ . '/../../controllers/Customer/HomeController.php';
class CartController {
    public function index() {
    if (!isset($_SESSION['user'])) {
        header('Location: indexkh.php?mod=auth&act=showLogin');
        exit;
    }

    $cartModel = new Cart();
    $cartItems = $cartModel->getCartByUser($_SESSION['user']['manguoidung']);
$homeController = new HomeController();
    $miniCartItems = $homeController->getMiniCartItems();
    $categories = $homeController->getAllActiveCategories();
    $content = __DIR__ . '/../../views/Customer/cart.php';
    include __DIR__ . '/../../views/Customer/layout.php';
}

    public function add() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['masanpham'] ?? null;
            $size = $_POST['kichthuoc'] ?? null;
            $color = $_POST['mausac'] ?? null;
            $quantity = $_POST['soluong'] ?? 1;
            $userId = $_SESSION['user']['manguoidung'] ?? null;

            if ($userId && $productId) {
                $conn = connectDB();
                $stmt = $conn->prepare("SELECT giatien FROM sanpham WHERE masanpham = ?");
                $stmt->execute([$productId]);
                $price = $stmt->fetchColumn();

                if ($price === false) {
                    $_SESSION['toast'] = "Không tìm thấy giá sản phẩm!";
                } else {
                    $cartModel = new Cart();
                    if ($cartModel->addToCart($userId, $productId, $size, $color, $quantity, $price)) {
                        $_SESSION['toast'] = "Đã thêm vào giỏ hàng!";
                    } else {
                        $_SESSION['toast'] = "Sản phẩm không đủ số lượng tồn kho!";
                    }
                }
            } else {
                $_SESSION['toast'] = "❌ Vui lòng đăng nhập trước khi thêm vào giỏ!";
            }

            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }
    }
   public function update() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'] ?? null;
        $soluong = intval($_POST['soluong'] ?? 1);

        if ($id && $soluong > 0) {
            $cartModel = new Cart();
            $cartModel->updateQuantity($id, $soluong);
            echo "OK";
        } else {
            echo "INVALID";
        }

        exit; // Quan trọng khi xử lý AJAX
    }
}

public function delete() {
    $id = $_GET['id'] ?? null;

    if ($id) {
        $cartModel = new Cart();
        if ($cartModel->removeItem($id)) {
            $_SESSION['toast'] = "Đã xoá sản phẩm khỏi giỏ hàng.";
        } else {
            $_SESSION['toast'] = "Không thể xoá sản phẩm.";
        }
    }

    // ✅ Redirect về trang giỏ hàng đúng action
    header("Location: ?mod=cart&act=index");
    exit;
}


}