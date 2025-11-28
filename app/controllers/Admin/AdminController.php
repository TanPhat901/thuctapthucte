<?php
require_once __DIR__ . '/../../models/UserModel.php';

class AdminController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    // Hiển thị danh sách người dùng
    public function index() {
        $users = $this->userModel->getAllUsers();
        $roles = $this->userModel->getAllRoles();
        require_once __DIR__ . '/../../views/Admin/index.php';
    }

    // Xoá người dùng
    public function deleteUser() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $this->userModel->deleteUser($id);
        }
        header("Location: indexadmin.php?page=admin");
        exit();
    }

    // Chỉnh quyền người dùng
    public function updateRole() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['manguoidung'] ?? null;
        $roleid = $_POST['roleid'] ?? null;

        if ($id && $roleid) {
            // Kiểm tra xem roleid có tồn tại trong bảng quyen
            $roles = $this->userModel->getAllRoles();
            $validRole = array_filter($roles, function($role) use ($roleid) {
                return $role['maquyen'] == $roleid;
            });

            if (!empty($validRole)) {
                $result = $this->userModel->updateUserRole($id, $roleid);
                if ($result) {
                    // Thành công, có thể thêm thông báo
                    $_SESSION['message'] = 'Cập nhật quyền thành công!';
                } else {
                    $_SESSION['error'] = 'Lỗi khi cập nhật quyền.';
                }
            } else {
                $_SESSION['error'] = 'Quyền không hợp lệ.';
            }
        } else {
            $_SESSION['error'] = 'Dữ liệu không hợp lệ.';
        }
    }
    header("Location: indexadmin.php?mod=admin&act=index");
    exit();
}
}
