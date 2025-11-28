<?php
class AuthController {
    public function logout() {
        session_start();

        $tenquyen = $_SESSION['user']['tenquyen'] ?? null;
        session_destroy();

        // Chuyển về trang phù hợp
        if ($tenquyen === 'ShopOwner' || $tenquyen === 'Admin') {
            header("Location: indexkh.php");
        } else {
            header("Location: http://localhost:3000/public/indexkh.php?mod=home");
        }
        exit;
    }
}
