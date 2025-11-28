<?php
require_once __DIR__ . '/../../app/models/Product.php';

$keyword = trim($_GET['keyword'] ?? '');

if (!$keyword) {
    echo json_encode([]);
    exit;
}

$productModel = new Product();
$results = $productModel->searchByNameWithImage($keyword); // custom method
echo json_encode($results);
