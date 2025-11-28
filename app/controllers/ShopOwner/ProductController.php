<?php
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Category.php';

class ProductController {
    public function add() {
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productModel = new Product();
            $result = $productModel->insert($_POST, $_FILES);
            if ($result) {
                $_SESSION['toast'] = "✅ Thêm sản phẩm thành công!";
                header("Location: ?mod=product&act=list");
                exit;
            } else {
                $_SESSION['toast'] = "❌ Lỗi khi thêm sản phẩm.";
            }
        }

        $content = __DIR__ . '/../../views/ShopOwner/product/add_product.php';
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }

    public function list() {
        $productModel = new Product();
        $products = $productModel->getAll();
        $content = __DIR__ . '/../../views/ShopOwner/product/list_product.php';
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }

    public function delete() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $productModel = new Product();
            $productModel->delete($id);
            $_SESSION['toast'] = "🗑️ Đã xoá sản phẩm.";
        } else {
            $_SESSION['toast'] = "❌ Không tìm thấy sản phẩm để xoá.";
        }
        header("Location: ?mod=product&act=list");
        exit;
    }

    public function toggle() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $productModel = new Product();
            $productModel->toggleStatus($id);
            $_SESSION['toast'] = "🔁 Đã đổi trạng thái sản phẩm!";
        } else {
            $_SESSION['toast'] = "❌ Không tìm thấy sản phẩm để đổi trạng thái!";
        }
        header("Location: ?mod=product&act=list");
        exit;
    }

    public function edit() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['toast'] = "❌ Không tìm thấy sản phẩm để sửa!";
            header("Location: ?mod=product&act=list");
            exit;
        }

        $productModel = new Product();
        $product = $productModel->getByIdFull($id);
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $success = $productModel->update($id, $_POST, $_FILES);
            $_SESSION['toast'] = $success ? "✅ Cập nhật thành công!" : "❌ Có lỗi xảy ra khi cập nhật!";
            header("Location: ?mod=product&act=list");
            exit;
        }

        $content = __DIR__ . '/../../views/ShopOwner/product/edit_product.php';
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }
}
