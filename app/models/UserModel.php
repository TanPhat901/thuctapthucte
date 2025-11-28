<?php
require_once __DIR__ . '/../../config/database.php';

// Định nghĩa hằng số cho đường dẫn
define('UPLOAD_DIR', realpath(__DIR__ . '/../../uploads/avatar') . '/');
define('UPLOAD_URL', '/uploads/avatar/');

class UserModel {
  private $conn;

  public function __construct() {
    $this->conn = connectDB();
  }

  public function findByEmail($email) {
    $stmt = $this->conn->prepare("SELECT nd.*, q.tenquyen FROM nguoidung nd LEFT JOIN quyen q ON nd.roleid = q.maquyen WHERE nd.email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function insert($data) {
    $stmt = $this->conn->prepare("INSERT INTO nguoidung (ten, email, matkhau, roleid) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$data['ten'], $data['email'], $data['matkhau'], $data['roleid']]);
  }

  public function findById($id) {
    $stmt = $this->conn->prepare("SELECT * FROM nguoidung WHERE manguoidung = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update($id, $data, $files = null) {
    // Xử lý ảnh đại diện nếu có
    if (!empty($files['anhdaidien']['name'])) {
      // Kiểm tra lỗi upload
      if ($files['anhdaidien']['error'] !== UPLOAD_ERR_OK) {
        error_log("Upload error in UserModel: " . $files['anhdaidien']['error']);
        die("❌ Lỗi tải lên file: " . $files['anhdaidien']['error']);
      }

      // Tạo thư mục nếu chưa tồn tại
      if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
      }

      // Xóa ảnh cũ
      $user = $this->findById($id);
      if (!empty($user['anhdaidien']) && file_exists(UPLOAD_DIR . $user['anhdaidien'])) {
        unlink(UPLOAD_DIR . $user['anhdaidien']);
      }

      // Lưu ảnh mới
      $filename = time() . '_' . basename($files['anhdaidien']['name']);
      $target = UPLOAD_DIR . $filename;
      if (move_uploaded_file($files['anhdaidien']['tmp_name'], $target)) {
        $data['anhdaidien'] = $filename;
      } else {
        error_log("Failed to move uploaded file to $target");
        die("❌ Upload thất bại. Không thể di chuyển file.");
      }
    }

    // Tạo câu SQL động
    $fields = [];
    $params = [];

    foreach ($data as $key => $value) {
      $fields[] = "$key = :$key";
      $params[":$key"] = $value;
    }

    $params[':id'] = $id;

    $sql = "UPDATE nguoidung SET " . implode(', ', $fields) . " WHERE manguoidung = :id";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute($params);
  }
//admin
public function getAllUsers() {
   $sql = "SELECT nguoidung.*, quyen.tenquyen 
        FROM nguoidung 
        LEFT JOIN quyen ON nguoidung.roleid = quyen.maquyen";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM nguoidung WHERE manguoidung = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   public function updateUserRole($id, $roleid) {
    $stmt = $this->conn->prepare("UPDATE nguoidung SET roleid = ? WHERE manguoidung = ?");
    return $stmt->execute([$roleid, $id]);
}


    public function deleteUser($id) {
        $stmt = $this->conn->prepare("DELETE FROM nguoidung WHERE manguoidung = ?");
        return $stmt->execute([$id]);
    }

    public function getAllRoles() {
        $sql = "SELECT * FROM quyen";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}