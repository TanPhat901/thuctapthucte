<?php
function connectDB() {
    $host = 'localhost';
    $port = '3307'; 
    $dbname = 'webbanhang_nesty';
    $user = 'root';
    $pass = '';
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8"; 

    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("❌ Lỗi kết nối DB: " . $e->getMessage());
    }
}
