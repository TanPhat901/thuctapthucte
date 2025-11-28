<?php
require_once __DIR__ . '/../../config/database.php';

class OrderModel {
    private $conn;

    public function __construct() {
        $this->conn = connectDB();
    }

   public function createOrder($manguoidung, $tongtien, $diachiGiao, $phuongthucthanhtoan) {
    $sql = "INSERT INTO donhang (manguoidung, tongtien, diachi_giao, payment_method) 
            VALUES (?, ?, ?, ?)";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$manguoidung, $tongtien, $diachiGiao, $phuongthucthanhtoan]);
    return $this->conn->lastInsertId();
}


    public function addOrderDetail($orderId, $item) {
        $sql = "INSERT INTO chitiet_donhang (madonhang, masanpham, kichthuoc, mausac, soluong, dongia)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $orderId,
            $item['masanpham'],
            $item['kichthuoc'],
            $item['mausac'],
            $item['soluong'],
            $item['dongia']
        ]);
    }
    public function getOrdersByUser($userId, $status = 'all') {
    if ($status === 'all') {
        $sql = "SELECT * FROM donhang WHERE manguoidung = ? ORDER BY ngaydat DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId]);
    } else {
        $sql = "SELECT * FROM donhang WHERE manguoidung = ? AND trangthai = ? ORDER BY ngaydat DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId, $status]);
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getOrderDetails($orderId) {
    $sql = "SELECT ct.*, sp.tensanpham 
            FROM chitiet_donhang ct
            JOIN sanpham sp ON ct.masanpham = sp.masanpham
            WHERE ct.madonhang = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$orderId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getAllOrders() {
    $sql = "SELECT dh.madonhang, nd.ten AS tenkhachhang, dh.ngaydat, dh.trangthai,
               SUM(ct.soluong * ct.dongia) AS tongtien
        FROM donhang dh
        JOIN nguoidung nd ON dh.manguoidung = nd.manguoidung
        JOIN chitiet_donhang ct ON ct.madonhang = dh.madonhang
        GROUP BY dh.madonhang
        ORDER BY dh.ngaydat DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
public function getOrderDetail($madonhang) {
    $sql = "SELECT dh.madonhang, dh.ngaydat, dh.trangthai, dh.diachi_giao, dh.payment_method,
                   nd.ten AS tenkhachhang, nd.sdt, nd.email
            FROM donhang dh
            JOIN nguoidung nd ON dh.manguoidung = nd.manguoidung
            WHERE dh.madonhang = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$madonhang]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function getOrderItems($madonhang) {
    $sql = "SELECT ct.masanpham, sp.tensanpham, ct.kichthuoc, ct.mausac, ct.soluong, ct.dongia,
                   (ct.soluong * ct.dongia) AS thanhtien
            FROM chitiet_donhang ct
            JOIN sanpham sp ON sp.masanpham = ct.masanpham
            WHERE ct.madonhang = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$madonhang]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function updateStatus($madonhang, $trangthai) {
    $sql = "UPDATE donhang SET trangthai = ? WHERE madonhang = ?";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$trangthai, $madonhang]);
}
public function getSoLuongDonHangChoXuLi() {
    $sql = "SELECT COUNT(*) AS total FROM donhang WHERE trangthai = 'Chờ xác nhận'";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    $row = $stmt->fetch();
    return $row['total'] ?? 0;
}


public function reduceStock($masanpham, $kichthuoc, $mausac, $soluong)
{
    $sql = "UPDATE sanpham_chitiet 
            SET soluong = GREATEST(soluong - ?, 0)
            WHERE masanpham = ? AND kichthuoc = ? AND mausac = ?";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([$soluong, $masanpham, $kichthuoc, $mausac]);
}

public function getOrderStatus($madonhang) {
    $sql = "SELECT trangthai FROM donhang WHERE madonhang = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$madonhang]);
    return $stmt->fetchColumn();
}

}
