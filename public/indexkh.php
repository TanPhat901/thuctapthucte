<?php
session_start();
$mod = $_GET['mod'] ?? 'home';
$act = $_GET['act'] ?? 'index';

$controllerFile = __DIR__ . '/../app/controllers/Customer/' . ucfirst($mod) . 'Controller.php';
$controllerClass = ucfirst($mod) . 'Controller';

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    if (class_exists($controllerClass)) {
        $controller = new $controllerClass();
        if (method_exists($controller, $act)) {
            $controller->$act();
        } else {
            echo "❌ Không tìm thấy hành động <b>$act</b> trong $controllerClass.";
        }
    } else {
        echo "❌ Không tìm thấy class $controllerClass.";
    }
} else {
    echo "❌ Không tìm thấy file controller: $controllerFile";
}
