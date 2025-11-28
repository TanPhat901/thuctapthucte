<?php
require_once __DIR__ . '/../../models/Slider.php';

class SliderController {
    public function add() {
        $msg = '';
        $result = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sliderModel = new Slider();
            $result = $sliderModel->insert($_POST, $_FILES);
            if ($result) {
                $_SESSION['toast'] = "✅ Thêm slider thành công!";
                header("Location: ?mod=slider&act=add");
                exit;
            } else {
                $msg = "❌ Lỗi khi thêm slider!";
            }
        }

        $content = __DIR__ . '/../../views/ShopOwner/slider/add_slider.php';
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }

    public function list() {
    $sliderModel = new Slider();
    $sliders = $sliderModel->getAll();

    // Thống kê
    $total = count($sliders);
    $active = count(array_filter($sliders, fn($s) => $s['trangthai'] === 'hiển thị'));
    $inactive = $total - $active;

    $content = __DIR__ . '/../../views/ShopOwner/slider/list_slider.php';
    include __DIR__ . '/../../views/ShopOwner/layout.php';
}


    public function delete() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $sliderModel = new Slider();
            $sliderModel->delete($id);
            $_SESSION['toast'] = "✅ Đã xóa slider!";
        }
        header("Location: ?mod=slider&act=list");
        exit;
    }

    public function toggle() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            $sliderModel = new Slider();
            $sliderModel->toggleStatus($id);
            $_SESSION['toast'] = "✅ Đã đổi trạng thái slider!";
        }
        header("Location: ?mod=slider&act=list");
        exit;
    }

    public function edit() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header("Location: ?mod=slider&act=list");
            exit;
        }

        $sliderModel = new Slider();
        $slider = $sliderModel->getById($id);
        if (!$slider) {
            $_SESSION['toast'] = "❌ Slider không tồn tại!";
            header("Location: ?mod=slider&act=list");
            exit;
        }

        $msg = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $success = $sliderModel->update($id, $_POST, $_FILES);
            if ($success) {
                $_SESSION['toast'] = "✅ Cập nhật slider thành công!";
                header("Location: ?mod=slider&act=list");
                exit;
            } else {
                $msg = "❌ Lỗi khi cập nhật slider!";
            }
        }

        $content = __DIR__ . '/../../views/ShopOwner/slider/edit_slider.php';
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }
}
