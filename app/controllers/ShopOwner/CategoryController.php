<?php
require_once __DIR__ . '/../../models/Category.php';

class CategoryController {
    public function add() {
        $msg = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ten = $_POST['tendanhmuc'] ?? '';
            $mota = $_POST['mota'] ?? '';
            $trangthai = $_POST['trangthai'] ?? 'Hiển thị';

            $category = new Category();
            if ($category->insert($ten, $mota, $trangthai)) {
                $_SESSION['toast'] = "✅ Thêm danh mục thành công!";
                header("Location: ?mod=category&act=list");
                exit;
            } else {
                $msg = "❌ Thêm thất bại!";
            }
        }

        $content = __DIR__ . '/../../views/ShopOwner/add_category.php';
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }

    public function list() {
        $category = new Category();

        // Đổi trạng thái
        if (isset($_GET['toggle']) && isset($_GET['id'])) {
            $id = $_GET['id'];
            $current = $_GET['toggle'];
            $new = $current === 'Hiển thị' ? 'Ẩn' : 'Hiển thị';
            $category->changeStatus($id, $new);
            $_SESSION['toast'] = "🔁 Đã đổi trạng thái danh mục!";
            header("Location: ?mod=category&act=list");
            exit;
        }

        // Xoá danh mục
        if (isset($_GET['delete'])) {
            $id = $_GET['delete'];
            $category->delete($id);
            $_SESSION['toast'] = "🗑️ Đã xoá danh mục!";
            header("Location: ?mod=category&act=list");
            exit;
        }

        $data = $category->getAll();
        $content = __DIR__ . '/../../views/ShopOwner/list_category.php';
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo "Không tìm thấy danh mục cần sửa.";
            return;
        }

        $category = new Category();

        // Khi bấm "Lưu thay đổi"
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ten = $_POST['tendanhmuc'] ?? '';
            $mota = $_POST['mota'] ?? '';
            $trangthai = $_POST['trangthai'] ?? 'Hiển thị';

            if ($category->update($id, $ten, $mota, $trangthai)) {
                $_SESSION['toast'] = "✅ Cập nhật danh mục thành công!";
                header("Location: ?mod=category&act=list");
                exit;
            } else {
                $msg = "❌ Cập nhật thất bại!";
            }
        }

        $data = $category->getById($id);
        if (!$data) {
            echo "❌ Danh mục không tồn tại!";
            return;
        }

        $content = __DIR__ . '/../../views/ShopOwner/edit_category.php';
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }
}
