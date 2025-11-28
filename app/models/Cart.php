<?php
require_once __DIR__ . '/../../config/database.php';

class Cart {
    private $conn;

    public function __construct() {
        $this->conn = connectDB(); // Đây là một PDO object
    }

   public function addToCart($userId, $productId, $size, $color, $quantity, $price) {
    // Kiểm tra số lượng tồn kho
    $stmt = $this->conn->prepare("
        SELECT soluong 
        FROM sanpham_chitiet 
        WHERE masanpham = ? AND kichthuoc = ? AND mausac = ?
    ");
    $stmt->execute([$productId, $size, $color]);
    $available = $stmt->fetchColumn();

    if ($available === false || $available < $quantity) {
        return false; // Không đủ hàng hoặc không tồn tại biến thể
    }

    // Thêm vào giỏ hàng
    $stmt = $this->conn->prepare("
        INSERT INTO giohang (manguoidung, masanpham, kichthuoc, mausac, soluong, giatien, trangthai)
        VALUES (?, ?, ?, ?, ?, ?, 'đang chờ')
    ");
    $stmt->execute([$userId, $productId, $size, $color, $quantity, $price]);
    return true;
}
public function getMiniCartByUser($manguoidung) {
    $sql = "SELECT gh.*, sp.tensanpham, sp.giatien,
                (SELECT link_anh FROM sanpham_anh WHERE masanpham = gh.masanpham LIMIT 1) AS anhchinh
            FROM giohang gh
            JOIN sanpham sp ON gh.masanpham = sp.masanpham
            WHERE gh.manguoidung = ? AND gh.trangthai = 'đang chờ'
            ORDER BY gh.updated_at DESC
            LIMIT 5";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$manguoidung]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getCartByUser($manguoidung) {
    $sql = "SELECT gh.*, sp.tensanpham, sp.giatien, 
                   (SELECT link_anh FROM sanpham_anh WHERE masanpham = gh.masanpham LIMIT 1) AS anh
            FROM giohang gh
            JOIN sanpham sp ON gh.masanpham = sp.masanpham
            WHERE gh.manguoidung = ? AND gh.trangthai = 'đang chờ'";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$manguoidung]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function removeItem($id) {
    $sql = "DELETE FROM giohang WHERE id = ?";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$id]);
}
public function updateQuantity($id, $quantity) {
    $sql = "UPDATE giohang SET soluong = ? WHERE id = ?";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$quantity, $id]);
}
public function markAsOrdered($ids) {
    $in = str_repeat('?,', count($ids) - 1) . '?';
    $sql = "UPDATE giohang SET trangthai = 'đã đặt' WHERE id IN ($in)";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute($ids);
}

}
