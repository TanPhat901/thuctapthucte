<?php
require_once __DIR__ . '/../../models/RatingModel.php';
require_once __DIR__ . '/../../controllers/Customer/HomeController.php';
class ReviewController {
    private $ratingModel;

    public function __construct() {
        $this->ratingModel = new RatingModel();
        
    }

    public function write() {
        
        if (!isset($_SESSION['user'])) {
            header("Location: ?mod=auth&act=login");
            exit;
        }
        $userId = $_SESSION['user']['manguoidung'];
        $unratedProducts = $this->ratingModel->getUnratedProducts($userId);
        $ratedProducts = $this->ratingModel->getRatedProducts($userId);
         $homeController = new HomeController();
    $miniCartItems = $homeController->getMiniCartItems();
    $categories = $homeController->getAllActiveCategories();
        $content = __DIR__ . '/../../views/Customer/review.php';
        include __DIR__ . '/../../views/Customer/layout.php';
    }

       public function submit() {
    if (!isset($_SESSION['user'])) {
        header("Location: ?mod=auth&act=login");
        exit;
    }

    $userId = $_SESSION['user']['manguoidung'];
    $masanpham = $_POST['masanpham'];
    $sao = $_POST['sao'];
    $noidung = $_POST['noidung'];
    $hinhanh = null;

    // Xử lý upload ảnh nếu có
    if (!empty($_FILES['hinhanh']['name'])) {
        $uploadDir = str_replace('\\', '/', realpath(__DIR__ . '/../../../')) . '/uploads/reviews/';
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['hinhanh']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt)) {
            $_SESSION['error'] = "Chỉ chấp nhận ảnh JPG, PNG, GIF hoặc WEBP.";
            header("Location: ?mod=review&act=write");
            exit;
        }

        if ($_FILES['hinhanh']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "Lỗi khi upload ảnh.";
            header("Location: ?mod=review&act=write");
            exit;
        }

        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        if (!is_writable($uploadDir)) {
            $_SESSION['error'] = "Thư mục upload không có quyền ghi.";
            header("Location: ?mod=review&act=write");
            exit;
        }

        $fileName = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
        $targetPath = $uploadDir . $fileName;

        if (!move_uploaded_file($_FILES['hinhanh']['tmp_name'], $targetPath)) {
            $_SESSION['error'] = "Không thể lưu ảnh vào thư mục uploads/reviews.";
            header("Location: ?mod=review&act=write");
            exit;
        }

        $hinhanh = $fileName;
    }

    // Lưu vào cơ sở dữ liệu
    $result = $this->ratingModel->insertRating([
        'masanpham' => $masanpham,
        'manguoidung' => $userId,
        'sao' => $sao,
        'noidung' => $noidung,
        'hinhanh' => $hinhanh
    ]);

    if (!$result) {
        $_SESSION['error'] = "Lỗi khi lưu đánh giá.";
        header("Location: ?mod=review&act=write");
        exit;
    }

    $_SESSION['success'] = "Đánh giá đã được gửi thành công.";
    header("Location: ?mod=review&act=write&status=success");
    exit;
}

}
