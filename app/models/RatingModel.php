<?php
require_once __DIR__ . '/../../config/database.php';

class RatingModel {
    private $conn;

    public function __construct() {
        $this->conn = connectDB();
    }
public function getUnratedProducts($userId) {
    $sql = "
        SELECT DISTINCT 
            sp.masanpham, 
            sp.tensanpham, 
            dh.madonhang,
            (
                SELECT link_anh FROM sanpham_anh WHERE masanpham = sp.masanpham LIMIT 1
            ) AS link_anh
        FROM donhang dh
        JOIN chitiet_donhang ct ON dh.madonhang = ct.madonhang
        JOIN sanpham sp ON ct.masanpham = sp.masanpham
        LEFT JOIN danhgia dg ON dg.masanpham = sp.masanpham AND dg.manguoidung = ?
        WHERE dh.manguoidung = ? AND dh.trangthai = 'Hoàn tất' AND dg.id IS NULL
    ";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$userId, $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    public function insertRating($data) {
        $sql = "INSERT INTO danhgia (masanpham, manguoidung, sao, noidung, hinhanh, ngaydg)
                VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data['masanpham'],
            $data['manguoidung'],
            $data['sao'],
            $data['noidung'],
            $data['hinhanh']
        ]);
    }
   public function getRatedProducts($userId) {
    $sql = "SELECT 
                dg.id AS danhgia_id,
                sp.masanpham,
                sp.tensanpham,
                sp.giatien,
                dg.sao,
                dg.noidung,
                dg.hinhanh AS hinhanh_dg,
                dg.ngaydg,
                sa.link_anh,
                dh.madonhang
            FROM danhgia dg
            INNER JOIN sanpham sp ON dg.masanpham = sp.masanpham
            INNER JOIN chitiet_donhang ct ON sp.masanpham = ct.masanpham
            INNER JOIN donhang dh ON ct.madonhang = dh.madonhang AND dh.manguoidung = dg.manguoidung
            LEFT JOIN (
                SELECT masanpham, MIN(link_anh) AS link_anh
                FROM sanpham_anh
                GROUP BY masanpham
            ) sa ON sp.masanpham = sa.masanpham
            WHERE dg.manguoidung = ?
            GROUP BY dg.id";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


}
