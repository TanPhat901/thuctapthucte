<?php
// Router chính cho hệ thống Chủ Shop (ShopOwner)
session_start(); 
// Lấy tham số từ URL hoặc gán mặc định
$mod = $_GET['mod'] ?? 'dashboard';
$act = $_GET['act'] ?? 'index';

// Đường dẫn đến controller tương ứng
$controllerFile = "../app/controllers/ShopOwner/" . ucfirst($mod) . "Controller.php";
$controllerClass = ucfirst($mod) . "Controller";

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    if (class_exists($controllerClass)) {
        $controller = new $controllerClass();

        if (method_exists($controller, $act)) {
            $controller->$act();
        } else {
            echo "<h3 style='color: red;'>❌ Không tìm thấy hành động '<b>$act</b>' trong controller '<b>$controllerClass</b>'</h3>";
        }

    } else {
        echo "<h3 style='color: red;'>❌ Controller class '<b>$controllerClass</b>' không tồn tại trong file $controllerFile</h3>";
    }

} else {
    echo "<h3 style='color: red;'>❌ Không tìm thấy file controller: <b>$controllerFile</b></h3>";
}
?>
