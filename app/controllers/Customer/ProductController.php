<?php
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Category.php';
require_once __DIR__ . '/../../models/Cart.php';
 require_once __DIR__ . '/../../models/Feedback.php';
class ProductController {
public function byCategory() {
        $categoryId = $_GET['id'] ?? null;
        if (!$categoryId) {
            echo "❌ Thiếu ID danh mục.";
            return;
        }

        $productModel = new Product();
        $categoryModel = new Category();
        $category = $categoryModel->getById($categoryId);
        $products = $productModel->getByCategory($categoryId);
        $categories = $categoryModel->getAllActive();
        $categoryName = $category ? $category['tendanhmuc'] : 'Không xác định';

        $content = __DIR__ . '/../../views/Customer/product_by_category.php';
        include __DIR__ . '/../../views/Customer/layout.php';
    }
    
public function detail() {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        $_SESSION['toast'] = '❌ Không tìm thấy sản phẩm.';
        header("Location: indexkh.php");
        exit;
    }

    $productModel = new Product();
    $cartModel = new Cart(); // ✅ thêm dòng này

    $product = $productModel->getByIdWithDetails($id);
    if (!$product) {
        $_SESSION['toast'] = '❌ Sản phẩm không tồn tại.';
        header("Location: indexkh.php");
        exit;
    }

    // ✅ Lấy giỏ hàng mini nếu đã đăng nhập
    $miniCartItems = [];
    if (isset($_SESSION['user'])) {
        $miniCartItems = $cartModel->getMiniCartByUser($_SESSION['user']['manguoidung']);
    }

    $feedbackModel = new Feedback();
$feedbacks = $feedbackModel->getReviewsWithReplies($product['masanpham']); // SỬA TÊN BIẾN


    $content = __DIR__ . '/../../views/Customer/product_detail.php';
    include __DIR__ . '/../../views/Customer/layout.php';
}

}
