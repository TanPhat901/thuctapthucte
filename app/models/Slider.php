<?php
require_once __DIR__ . '/../../config/database.php';

class Slider {
    private $conn;

    public function __construct() {
        $this->conn = connectDB();
    }

    public function insert($data, $files) {
        $sql = "INSERT INTO slider (tieude, mota, hinhanh, trangthai) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);

        // Xử lý ảnh
        if (!empty($files['hinhanh']['name'])) {
            $name = time() . '_' . basename($files['hinhanh']['name']);
            $target = '../uploads/sliders/' . $name;
            if (move_uploaded_file($files['hinhanh']['tmp_name'], $target)) {
                return $stmt->execute([
                    $data['tieude'],
                    $data['mota'] ?? '',
                    $name,
                    $data['trangthai'] ?? 'hiển thị'
                ]);
            } else {
                return false;
            }
        }
        return false;
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM slider ORDER BY ngaytao DESC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM slider WHERE maslider = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $data, $files) {
        // Nếu có ảnh mới thì upload, không thì giữ ảnh cũ
        $slider = $this->getById($id);
        $imageName = $slider['hinhanh'];

        if (!empty($files['hinhanh']['name'])) {
            $name = time() . '_' . basename($files['hinhanh']['name']);
            $target = '../uploads/sliders/' . $name;
            if (move_uploaded_file($files['hinhanh']['tmp_name'], $target)) {
                $imageName = $name;
            }
        }

        $sql = "UPDATE slider SET tieude=?, mota=?, hinhanh=?, trangthai=? WHERE maslider=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data['tieude'],
            $data['mota'] ?? '',
            $imageName,
            $data['trangthai'] ?? 'hiển thị',
            $id
        ]);
    }

    public function delete($id) {
        // Xoá ảnh cũ trước
        $slider = $this->getById($id);
        if ($slider && file_exists('../uploads/sliders/' . $slider['hinhanh'])) {
            unlink('../uploads/sliders/' . $slider['hinhanh']);
        }
        $stmt = $this->conn->prepare("DELETE FROM slider WHERE maslider = ?");
        return $stmt->execute([$id]);
    }

    public function toggleStatus($id) {
        $slider = $this->getById($id);
        if (!$slider) return false;

        $newStatus = $slider['trangthai'] === 'hiển thị' ? 'ẩn' : 'hiển thị';
        $stmt = $this->conn->prepare("UPDATE slider SET trangthai = ? WHERE maslider = ?");
        return $stmt->execute([$newStatus, $id]);
    }
public function getVisible() {
    $sql = "SELECT * FROM slider WHERE trangthai = 'hiển thị' ORDER BY ngaytao DESC";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
