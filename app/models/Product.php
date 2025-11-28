<?php
require_once __DIR__ . '/../../config/database.php';

class Product {
    private $conn;

    public function __construct() {
        $this->conn = connectDB();
    }

    public function insert($data, $files) {
    $sql = "INSERT INTO sanpham (madanhmuc, tensanpham, trangthai, giatien, mota) VALUES (?, ?, ?, ?, ?)";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([
        $data['madanhmuc'],
        $data['tensanpham'],
        $data['trangthai'],
        $data['giatien'],
        $data['mota']
    ]);
    $id = $this->conn->lastInsertId();

    // Xử lý ảnh chính
    if (!empty($files['anh_chinh']['name'])) {
        $name = time() . '_' . basename($files['anh_chinh']['name']);
        $target = '../uploads/products/' . $name;
        if (move_uploaded_file($files['anh_chinh']['tmp_name'], $target)) {
            $this->conn->prepare("INSERT INTO sanpham_anh (masanpham, link_anh) VALUES (?, ?)")
                ->execute([$id, $name]);
        }
    }

    // Xử lý ảnh phụ
    if (!empty($files['anh_phu']['name'][0])) {
        foreach ($files['anh_phu']['tmp_name'] as $index => $tmp_name) {
            $name = time() . '_' . basename($files['anh_phu']['name'][$index]);
            $target = '../uploads/products/' . $name;
            if (move_uploaded_file($tmp_name, $target)) {
                $this->conn->prepare("INSERT INTO sanpham_anh (masanpham, link_anh) VALUES (?, ?)")
                    ->execute([$id, $name]);
            }
        }
    }

    // Kích thước sản phẩm
    if (!empty($data['kichthuoc']) && !empty($data['soluong']) && !empty($data['mausac'])) {
    foreach ($data['kichthuoc'] as $i => $size) {
        $soluong = $data['soluong'][$i];
        $mausac = $data['mausac'][$i];
        $this->conn->prepare("INSERT INTO sanpham_chitiet (masanpham, kichthuoc, soluong, mausac) VALUES (?, ?, ?, ?)")
            ->execute([$id, $size, $soluong, $mausac]);
    }
}


    return true;
}


    public function getAll() {
    $sql = "SELECT sp.*, dm.tendanhmuc,
        (SELECT link_anh FROM sanpham_anh WHERE masanpham = sp.masanpham LIMIT 1) AS anhchinh
        FROM sanpham sp
        LEFT JOIN danhmuc dm ON sp.madanhmuc = dm.madanhmuc";
    $stmt = $this->conn->query($sql);
    $products = $stmt->fetchAll();

    // Gắn chi tiết size và ảnh phụ cho từng sản phẩm
    foreach ($products as &$product) {
        $id = $product['masanpham'];

        // Chi tiết size
        $stmtDetail = $this->conn->prepare("SELECT kichthuoc, soluong, mausac FROM sanpham_chitiet WHERE masanpham = ?");
        $stmtDetail->execute([$id]);
        $product['chitiet'] = $stmtDetail->fetchAll();

        // Ảnh phụ
        $stmtImgs = $this->conn->prepare("SELECT link_anh FROM sanpham_anh WHERE masanpham = ? LIMIT 10 OFFSET 1");
        $stmtImgs->execute([$id]);
        $product['anh_phu'] = $stmtImgs->fetchAll(PDO::FETCH_COLUMN); // Trả về mảng các link ảnh
    }

    return $products;
}


   public function getByIdFull($id) {
    // Lấy sản phẩm chính + tên danh mục
    $stmt = $this->conn->prepare("SELECT sp.*, dm.tendanhmuc
        FROM sanpham sp
        LEFT JOIN danhmuc dm ON sp.madanhmuc = dm.madanhmuc
        WHERE sp.masanpham = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$product) return null;

    // Lấy ảnh chính (ảnh đầu tiên)
    $stmtImgMain = $this->conn->prepare("SELECT link_anh FROM sanpham_anh WHERE masanpham = ? ORDER BY id ASC LIMIT 1");
    $stmtImgMain->execute([$id]);
    $product['anhchinh'] = $stmtImgMain->fetchColumn();

    // Lấy ảnh phụ (các ảnh còn lại)
    $stmtImgsPhu = $this->conn->prepare("SELECT link_anh FROM sanpham_anh WHERE masanpham = ? ORDER BY id ASC LIMIT 100 OFFSET 1");
    $stmtImgsPhu->execute([$id]);
    $product['anh_phu'] = $stmtImgsPhu->fetchAll(PDO::FETCH_COLUMN);

    // Lấy chi tiết sản phẩm (kichthuoc, soluong, mausac)
    $stmtDetail = $this->conn->prepare("SELECT kichthuoc, soluong, mausac FROM sanpham_chitiet WHERE masanpham = ?");
    $stmtDetail->execute([$id]);
    $product['chitiet'] = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

    return $product;
}


    public function delete($id) {
        $this->conn->prepare("DELETE FROM sanpham_anh WHERE masanpham = ?")->execute([$id]);
        $this->conn->prepare("DELETE FROM sanpham_chitiet WHERE masanpham = ?")->execute([$id]);
        $this->conn->prepare("DELETE FROM sanpham WHERE masanpham = ?")->execute([$id]);
    }

   public function toggleStatus($id) {
    // Lấy trạng thái hiện tại
    $stmt = $this->conn->prepare("SELECT trangthai FROM sanpham WHERE masanpham = ?");
    $stmt->execute([$id]);
    $current = $stmt->fetchColumn();

    // Xác định trạng thái kế tiếp hợp lệ
    $validStatus = ['Đang bán', 'Hết hàng', 'Ngưng bán'];
    if (!in_array($current, $validStatus)) {
        $next = 'Đang bán'; // fallback nếu sai trạng thái
    } else {
        // Chuyển vòng
        $index = array_search($current, $validStatus);
        $next = $validStatus[($index + 1) % count($validStatus)];
    }

    // Cập nhật trạng thái
    $update = $this->conn->prepare("UPDATE sanpham SET trangthai = ? WHERE masanpham = ?");
    $update->execute([$next, $id]);
}



   public function update($id, $data, $files) {
    // Cập nhật các thông tin chính của sản phẩm
    $stmt = $this->conn->prepare("UPDATE sanpham SET madanhmuc=?, tensanpham=?, trangthai=?, giatien=?, mota=? WHERE masanpham = ?");
    $stmt->execute([
        $data['madanhmuc'],
        $data['tensanpham'],
        $data['trangthai'],
        $data['giatien'],
        $data['mota'],
        $id
    ]);

    // 1. Xử lý ảnh chính (nếu có ảnh mới thì thay thế ảnh chính cũ)
    if (!empty($files['anh_chinh']['name'])) {
        // Xoá ảnh chính cũ (ảnh chính là ảnh đầu tiên trong sanpham_anh với masanpham)
        // Nếu bạn xác định ảnh chính theo cách khác thì điều chỉnh lại
        $stmtDelMainImg = $this->conn->prepare("DELETE FROM sanpham_anh WHERE masanpham = ? LIMIT 1");
        $stmtDelMainImg->execute([$id]);

        $nameMain = time() . '_' . basename($files['anh_chinh']['name']);
        $targetMain = '../uploads/products/' . $nameMain;
        if (move_uploaded_file($files['anh_chinh']['tmp_name'], $targetMain)) {
            $this->conn->prepare("INSERT INTO sanpham_anh (masanpham, link_anh) VALUES (?, ?)")->execute([$id, $nameMain]);
        }
    }

    // 2. Xử lý ảnh phụ (thêm mới, giữ nguyên ảnh cũ)
    if (!empty($files['anh_phu']['name'][0])) {
        foreach ($files['anh_phu']['tmp_name'] as $index => $tmp_name) {
            if ($files['anh_phu']['error'][$index] === 0) {
                $namePhu = time() . '_' . basename($files['anh_phu']['name'][$index]);
                $targetPhu = '../uploads/products/' . $namePhu;
                if (move_uploaded_file($tmp_name, $targetPhu)) {
                    $this->conn->prepare("INSERT INTO sanpham_anh (masanpham, link_anh) VALUES (?, ?)")->execute([$id, $namePhu]);
                }
            }
        }
    }

    // 3. Cập nhật chi tiết sản phẩm (kichthuoc, soluong, mausac)
    // Xoá chi tiết cũ
    $this->conn->prepare("DELETE FROM sanpham_chitiet WHERE masanpham = ?")->execute([$id]);

    // Thêm chi tiết mới
    if (!empty($data['kichthuoc']) && !empty($data['soluong']) && !empty($data['mausac'])) {
        foreach ($data['kichthuoc'] as $i => $kichthuoc) {
            $soluong = $data['soluong'][$i];
            $mausac = $data['mausac'][$i];
            $this->conn->prepare("INSERT INTO sanpham_chitiet (masanpham, kichthuoc, soluong, mausac) VALUES (?, ?, ?, ?)")
                ->execute([$id, $kichthuoc, $soluong, $mausac]);
        }
    }

    return true;
}
///khach hang
public function getNew() {
    $sql = "SELECT sp.*, 
                (SELECT link_anh FROM sanpham_anh WHERE masanpham = sp.masanpham LIMIT 1) AS anhchinh 
            FROM sanpham sp
            WHERE trangthai IN ('Đang bán', 'Hết hàng')
            ORDER BY masanpham DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as &$product) {
        $product['chitiet'] = $this->getAvailableVariants($product['masanpham']);
    }

    return $products;
}

public function getByCategory($madanhmuc) {
    $sql = "
        SELECT sp.*, 
               dm.tendanhmuc,
               (SELECT link_anh FROM sanpham_anh WHERE masanpham = sp.masanpham LIMIT 1) AS anhchinh,
               (SELECT AVG(sao) FROM danhgia WHERE masanpham = sp.masanpham) AS sao
        FROM sanpham sp
        LEFT JOIN danhmuc dm ON sp.madanhmuc = dm.madanhmuc
        WHERE sp.madanhmuc = ? AND sp.trangthai = 'Đang bán'
    ";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$madanhmuc]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Sử dụng lại hàm có sẵn
    foreach ($products as &$product) {
        $product['chitiet'] = $this->getAvailableVariants($product['masanpham']);
    }

    return $products;
}

public function getAvailableVariants($masanpham) {
    $sql = "SELECT DISTINCT kichthuoc, mausac, soluong 
            FROM sanpham_chitiet 
            WHERE masanpham = ? AND soluong > 0";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$masanpham]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getFirstImage($masanpham) {
    $sql = "SELECT link_anh FROM sanpham_anh WHERE masanpham = ? LIMIT 1";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$masanpham]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['link_anh'] : null;
}
/// goi y
public function getBestSellers($limit = 5) {
    $sql = "SELECT 
                sp.masanpham,
                sp.tensanpham,
                sp.giatien,
                MAX(spa.link_anh) AS anhchinh, 
                SUM(ct.soluong) AS tongban
            FROM chitiet_donhang ct
            JOIN sanpham sp ON ct.masanpham = sp.masanpham
            LEFT JOIN sanpham_anh spa ON sp.masanpham = spa.masanpham
            GROUP BY sp.masanpham, sp.tensanpham, sp.giatien
            ORDER BY tongban DESC
            LIMIT ?";
    
    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    // 2. Gợi ý theo lịch sử người dùng
    public function getSuggestedByUser($userId, $limit = 5) {
        $sql = "SELECT sp.*, COUNT(*) AS solan
                FROM donhang d
                JOIN chitiet_donhang ct ON d.madonhang = ct.madonhang
                JOIN sanpham sp ON ct.masanpham = sp.masanpham
                WHERE d.manguoidung = ?
                GROUP BY ct.masanpham
                ORDER BY solan DESC
                LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Sắp xếp theo giá
public function getAllSortedByPrice($order = 'asc') {
    $order = strtolower($order) === 'desc' ? 'DESC' : 'ASC';

    $sql = "SELECT sp.*, 
                (SELECT link_anh FROM sanpham_anh WHERE masanpham = sp.masanpham LIMIT 1) AS anhchinh 
            FROM sanpham sp
            WHERE trangthai IN ('Đang bán', 'Hết hàng')
            ORDER BY sp.giatien $order";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as &$product) {
        $product['chitiet'] = $this->getProductDetails($product['masanpham']);
    }

    return $products;
}

public function getProductDetails($masp) {
    $sql = "SELECT * FROM sanpham_chitiet WHERE masanpham = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$masp]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
//tim kiem
public function searchByNameWithImage($keyword) {
    $sql = "SELECT sp.masanpham, sp.tensanpham, sp.giatien, img.link_anh AS anhchinh
            FROM sanpham sp
            LEFT JOIN sanpham_anh img ON img.masanpham = sp.masanpham
            WHERE sp.tensanpham LIKE ? AND sp.trangthai != 'Ngưng bán'
            GROUP BY sp.masanpham
            LIMIT 10";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute(["%" . $keyword . "%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    
/// xem chi tiet
public function getByIdWithDetails($id) {
    // Lấy thông tin sản phẩm chính
    $sql = "SELECT * FROM sanpham WHERE masanpham = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) return null;

    // Lấy danh sách ảnh
    $stmt = $this->conn->prepare("SELECT link_anh FROM sanpham_anh WHERE masanpham = ?");
    $stmt->execute([$id]);
    $product['anhphu'] = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Lấy chi tiết kích thước & màu sắc & số lượng
    $stmt = $this->conn->prepare("SELECT * FROM sanpham_chitiet WHERE masanpham = ?");
    $stmt->execute([$id]);
    $product['chitiet'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $product;
}

    
public function getAverageRating($masanpham) {
    // Ép kiểu an toàn
    $masanpham = (int)$masanpham;

    // Lấy trung bình số sao của sản phẩm
    $sql = "SELECT AVG(sao) AS avg_rating FROM danhgia WHERE masanpham = $masanpham";
    $result = $this->conn->query($sql);

    if ($result && ($row = $result->fetch(PDO::FETCH_ASSOC))) {
        return $row['avg_rating'] !== null ? round($row['avg_rating'], 1) : 0;
    }

    return 0;
}




}