    <?php
    require_once __DIR__ . '/../../models/Product.php';
    require_once __DIR__ . '/../../models/Slider.php';
    require_once __DIR__ . '/../../models/Category.php';
    require_once __DIR__ . '/../../models/Cart.php';
    class HomeController {
        public function index() {
    $productModel = new Product();
    $sliderModel = new Slider();
    $categoryModel = new Category();
    $cartModel = new Cart();
    $sliders = $sliderModel->getVisible();
    $products = $productModel->getNew();
    $categories = $categoryModel->getAllActive();
    $suggestedProducts = [
        'banchay' => $productModel->getBestSellers(5),
        'lichsu' => [],
    ];
$sortBy = $_GET['sort_by'] ?? 'asc';
$products = $productModel->getAllSortedByPrice($sortBy);
foreach ($products as &$p) {
    $p['sao'] = $productModel->getAverageRating($p['masanpham']);
}

    $miniCartItems = [];
        if (isset($_SESSION['user'])) {
            $miniCartItems = $cartModel->getMiniCartByUser($_SESSION['user']['manguoidung']);
        }
    $content = __DIR__ . '/../../views/Customer/home.php';
    include __DIR__ . '/../../views/Customer/layout.php';
    
}

        public function about() {
            $content = __DIR__ . '/../../views/Customer/about.php';
            $miniCartItems = $this->getMiniCartItems();
            $categories = $this->getAllActiveCategories();
            include __DIR__ . '/../../views/Customer/layout.php';
        }
    
    public function contact() {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $name = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $message = trim($_POST['message'] ?? '');

                if ($name && $email && $message) {
                    $to = "marketing@taiyangshoes.com.vn"; // thay email thật ở đây
                    $subject = "Liên hệ từ khách hàng: $name";
                    $headers = "From: $email\r\n";
                    $headers .= "Reply-To: $email\r\n";
                    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";

                    $body = "Tên: $name\nEmail: $email\n\nNội dung:\n$message";

                    if (mail($to, $subject, $body, $headers)) {
                        $_SESSION['toast'] = "✅ Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm.";
                    } else {
                        $_SESSION['toast'] = "❌ Gửi mail thất bại. Vui lòng thử lại.";
                    }
                    header("Location: ?mod=home&act=contact");
                    exit;
                } else {
                    $_SESSION['toast'] = "❌ Vui lòng điền đầy đủ thông tin.";
                }
            }

            $content = __DIR__ . '/../../views/Customer/contact.php';
            $miniCartItems = $this->getMiniCartItems();
$categories = $this->getAllActiveCategories();
            include __DIR__ . '/../../views/Customer/layout.php';
        }
function getMiniCartItems() {
    if (isset($_SESSION['user'])) {
        $cartModel = new Cart();
        return $cartModel->getMiniCartByUser($_SESSION['user']['manguoidung']);
    }
    return [];
}
function getAllActiveCategories() {
    $categoryModel = new Category();
    return $categoryModel->getAllActive();
}


  }