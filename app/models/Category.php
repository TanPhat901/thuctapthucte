<?php
require_once __DIR__ . '/../../config/database.php';

class Category {
    private $conn;

    public function __construct() {
        $this->conn = connectDB();
    }

    // Hàm thêm danh mục có cả trạng thái
    public function insert($name, $description, $status) {
        $sql = "INSERT INTO danhmuc (tendanhmuc, mota, trangthai) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$name, $description, $status]);
    }
    public function getAll() {
    $stmt = $this->conn->prepare("SELECT * FROM danhmuc");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
    $stmt = $this->conn->prepare("DELETE FROM danhmuc WHERE madanhmuc = ?");
    return $stmt->execute([$id]);
    }

    public function changeStatus($id, $newStatus) {
    $stmt = $this->conn->prepare("UPDATE danhmuc SET trangthai = ? WHERE madanhmuc = ?");
    return $stmt->execute([$newStatus, $id]);
    }   
    public function getById($id) {
    $stmt = $this->conn->prepare("SELECT * FROM danhmuc WHERE madanhmuc = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $name, $description, $status) {
    $stmt = $this->conn->prepare("UPDATE danhmuc SET tendanhmuc = ?, mota = ?, trangthai = ? WHERE madanhmuc = ?");
    return $stmt->execute([$name, $description, $status, $id]);
    }
    //khach hang
    public function getAllActive() {
        $stmt = $this->conn->prepare("SELECT * FROM danhmuc WHERE trangthai = 'hiển thị'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy tên danh mục theo ID
    public function getName($madanhmuc) {
        $stmt = $this->conn->prepare("SELECT tendanhmuc FROM danhmuc WHERE madanhmuc = ?");
        $stmt->execute([$madanhmuc]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['tendanhmuc'] : '';
    }
}
?>
