<?php
require_once __DIR__ . '/../../config/database.php';

class Feedback {
    private $conn;

    public function __construct() {
        $this->conn = connectDB();
    }

public function getAllReviews() {
    $sql = "SELECT 
                dg.id,
                sp.tensanpham,
                nd.ten AS tenkhachhang,
                dg.sao,
                dg.noidung,
                dg.hinhanh,
                dg.ngaydg,
                ph.trangthai,
                ph.noidung AS noidungphanhoi
            FROM danhgia dg
            JOIN sanpham sp ON dg.masanpham = sp.masanpham
            JOIN nguoidung nd ON dg.manguoidung = nd.manguoidung
            LEFT JOIN phanhoi ph ON ph.madanhgia = dg.id
            ORDER BY dg.ngaydg DESC";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    // Kiểm tra đã phản hồi chưa
    public function getReplyByReview($madanhgia) {
        $sql = "SELECT * FROM phanhoi WHERE madanhgia = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$madanhgia]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Gửi phản hồi
   public function sendReply($data) {
    $reply = $this->getReplyByReview($data['madanhgia']);
    if ($reply) {
        $sql = "UPDATE phanhoi SET noidung = ?, manguoidung = ? WHERE madanhgia = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$data['noidung'], $data['manguoidung'], $data['madanhgia']]);
    } else {
        $sql = "INSERT INTO phanhoi (madanhgia, manguoidung, noidung) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$data['madanhgia'], $data['manguoidung'], $data['noidung']]);
    }
}


    // Lọc đánh giá (không cần shopOwnerId)
    public function filterReviews($filters = []) {
        $sql = "SELECT dg.*, sp.tensanpham, nd.ten AS tenkhachhang
                FROM danhgia dg
                JOIN sanpham sp ON dg.masanpham = sp.masanpham
                JOIN nguoidung nd ON dg.manguoidung = nd.manguoidung
                WHERE 1=1";
        $params = [];

        if (!empty($filters['sao'])) {
            $sql .= " AND dg.sao = ?";
            $params[] = $filters['sao'];
        }
        if (!empty($filters['trangthai'])) {
            $sql .= " AND dg.id " . ($filters['trangthai'] == 'Đã phản hồi' ? 'IN' : 'NOT IN') .
                    " (SELECT madanhgia FROM phanhoi)";
        }
        if (!empty($filters['tensanpham'])) {
            $sql .= " AND sp.tensanpham LIKE ?";
            $params[] = "%" . $filters['tensanpham'] . "%";
        }
    
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
   public function getReviewsWithReplies($masanpham) {
    $sql = "SELECT 
                dg.id,
                nd.ten AS tenkhachhang,
                dg.sao,
                dg.noidung AS noidung_danhgia,
                dg.hinhanh,
                dg.ngaydg AS ngay_danhgia,
                ph.noidung AS phanhoi,
                ph.thoigian AS ngay_phanhoi
            FROM danhgia dg
            LEFT JOIN nguoidung nd ON dg.manguoidung = nd.manguoidung
            LEFT JOIN phanhoi ph ON ph.madanhgia = dg.id
            WHERE dg.masanpham = ?
            ORDER BY dg.ngaydg DESC";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$masanpham]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
