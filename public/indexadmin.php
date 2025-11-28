<?php
require_once __DIR__. '/../app/controllers/Admin/AdminController.php';

$controller = new AdminController();

$page = $_GET['page'] ?? 'admin';
$action = $_GET['action'] ?? null;

if ($page === 'admin') {
    if ($action === 'delete') {
        $controller->deleteUser();
    } elseif ($action === 'updateRole') {
        $controller->updateRole();
    } else {
        $controller->index();
    }
}
