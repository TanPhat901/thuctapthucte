<?php
require_once __DIR__ . '/../../models/Feedback.php';

class FeedbackController {
    public function reply() {
        $feedbackModel = new Feedback();
        $shopOwnerId = $_SESSION['user']['manguoidung'];
        $reviews = $feedbackModel->getAllReviews($shopOwnerId);
        $content = __DIR__ . '/../../views/ShopOwner/feedback/feedback.php'; // đã đúng tên
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }

    public function replyForm() {
        $madanhgia = $_GET['madanhgia'];
        $feedbackModel = new Feedback();
        $reply = $feedbackModel->getReplyByReview($madanhgia);
        $content = __DIR__ . '/../../views/ShopOwner/feedback/reply.php';
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }

    public function sendReply() {
        $data = [
            'madanhgia' => $_POST['madanhgia'],
            'manguoidung' => $_SESSION['user']['manguoidung'],
            'noidung' => $_POST['noidung']
        ];
        $feedbackModel = new Feedback();
        $feedbackModel->sendReply($data);
        // 🔁 Redirect lại action `reply` để hiển thị danh sách phản hồi
        header('Location: index.php?mod=feedback&act=reply');
    }

    public function filter() {
        $filters = [
            'sao' => $_GET['sao'] ?? null,
            'trangthai' => $_GET['trangthai'] ?? null,
            'tensanpham' => $_GET['tensanpham'] ?? null,
        ];
        $shopOwnerId = $_SESSION['user']['manguoidung'];
        $feedbackModel = new Feedback();
        $reviews = $feedbackModel->filterReviews( $filters);
        $content = __DIR__ . '/../../views/ShopOwner/feedback/feedback.php'; // 🔁 sửa lại để load layout đúng
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }
}
