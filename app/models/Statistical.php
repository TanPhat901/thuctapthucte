<?php
require_once __DIR__ . '/../../config/database.php';

class Statistical {
    private $conn;

    public function __construct() {
        $this->conn = connectDB();
    }

    // 1. Tổng doanh thu theo ngày / khoảng thời gian
    public function getTongDoanhThu($from = null, $to = null) {
        $sql = "SELECT SUM(tongtien) AS doanhthu FROM donhang WHERE trangthai IN ('Hoàn tất', 'Đã giao')";
        if ($from && $to) {
            $sql .= " AND DATE(ngaydat) BETWEEN :from AND :to";
        }
        $stmt = $this->conn->prepare($sql);
        if ($from && $to) {
            $stmt->bindParam(':from', $from);
            $stmt->bindParam(':to', $to);
        }
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['doanhthu' => 0];
    }

    // 2. Số đơn hàng
    public function getSoDonHang($fromDate = null, $toDate = null) {
        $sql = "SELECT COUNT(*) as tongdon FROM donhang WHERE trangthai IN ('Hoàn tất', 'Đã giao')";
        if ($fromDate && $toDate) {
            $sql .= " AND ngaydat BETWEEN :from AND :to";
        }
        $stmt = $this->conn->prepare($sql);
        if ($fromDate && $toDate) {
            $stmt->bindParam(':from', $fromDate);
            $stmt->bindParam(':to', $toDate);
        }
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3. Tổng số khách hàng
    public function getTongKhachHang() {
        $sql = "SELECT COUNT(DISTINCT manguoidung) as tongkhachhang 
                FROM donhang 
                WHERE trangthai IN ('Hoàn tất', 'Đã giao')";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['tongkhachhang'] ?? 0;
    }

    // 4. Doanh thu theo ngày
    public function getDoanhThuTheoNgay($fromDate = null, $toDate = null) {
        $sql = "SELECT DATE(ngaydat) as ngay, SUM(tongtien) as doanhthu 
                FROM donhang 
                WHERE trangthai IN ('Hoàn tất', 'Đã giao')";
        if ($fromDate && $toDate) {
            $sql .= " AND ngaydat BETWEEN :from AND :to";
        }
        $sql .= " GROUP BY DATE(ngaydat) ORDER BY ngay ASC";
        $stmt = $this->conn->prepare($sql);
        if ($fromDate && $toDate) {
            $stmt->bindParam(':from', $fromDate);
            $stmt->bindParam(':to', $toDate);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 5. Top sản phẩm bán chạy
    public function getTopSanPhamBanChay($limit = 5) {
        $sql = "SELECT sp.tensanpham, SUM(ct.soluong) as soluongban
                FROM chitiet_donhang ct
                JOIN sanpham sp ON ct.masanpham = sp.masanpham
                JOIN donhang dh ON ct.madonhang = dh.madonhang
                WHERE dh.trangthai IN ('Hoàn tất', 'Đã giao')
                GROUP BY sp.masanpham
                ORDER BY soluongban DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 6. Đơn hàng theo trạng thái
    public function getDonHangTheoTrangThai() {
        $sql = "SELECT trangthai as ten, COUNT(*) as soluong FROM donhang GROUP BY trangthai";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 7. Doanh thu theo danh mục
    public function getDoanhThuTheoDanhMuc() {
        $sql = "SELECT dm.tendanhmuc, SUM(cthd.soluong * cthd.dongia) AS tongdoanhthu
                FROM chitiet_donhang cthd
                INNER JOIN sanpham sp ON cthd.masanpham = sp.masanpham
                INNER JOIN danhmuc dm ON sp.madanhmuc = dm.madanhmuc
                INNER JOIN donhang hd ON cthd.madonhang = hd.madonhang
                WHERE hd.trangthai IN ('Hoàn tất', 'Đã giao')
                GROUP BY dm.tendanhmuc";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 8. Tồn kho sản phẩm
    public function getTonKho() {
        $sql = "SELECT 
                    sp.masanpham, 
                    sp.tensanpham, 
                    SUM(ct.soluong) AS tonkho
                FROM sanpham sp
                JOIN sanpham_chitiet ct ON sp.masanpham = ct.masanpham
                GROUP BY sp.masanpham, sp.tensanpham";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}