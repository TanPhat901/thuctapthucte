<?php
require_once __DIR__ . '/../../models/UserModel.php';
require_once __DIR__ . '/../../controllers/Customer/HomeController.php';
if (!defined('UPLOAD_DIR')) {
  define('UPLOAD_DIR', realpath(__DIR__ . '/../../uploads/avatar') . '/');
}

if (!defined('UPLOAD_URL')) {
  define('UPLOAD_URL', '/uploads/avatar/');
}


class AuthController {
  private $model;

  public function __construct() {
    $this->model = new UserModel();
  }

  public function showLogin() {
    $content = __DIR__ . '/../../views/Auth/login.php';
    include __DIR__ . '/../../views/Customer/layout.php';
  }

  public function showRegister() {
    $content = __DIR__ . '/../../views/Auth/register.php';
    include __DIR__ . '/../../views/Customer/layout.php';
  }

  public function login() {
    $email = $_POST['email'] ?? '';
    $matkhau = $_POST['matkhau'] ?? '';
    $user = $this->model->findByEmail($email);

    if ($user && password_verify($matkhau, $user['matkhau'])) {
      $_SESSION['user'] = [
        'manguoidung' => $user['manguoidung'],
        'ten' => $user['ten'],
        'email' => $user['email'],
        'roleid' => $user['roleid'],
        'tenquyen' => $user['tenquyen'],
        'anhdaidien' => $user['anhdaidien'] // Thêm để lưu ảnh vào session
      ];

      switch ($user['tenquyen']) {
        case 'Admin':
          header('Location: indexadmin.php');
          break;
        case 'ShopOwner':
          header('Location: index.php');
          break;
        default:
          header('Location: indexkh.php');
      }
      exit;
    } else {
      echo "<script>alert('❌ Sai tài khoản hoặc mật khẩu');history.back();</script>";
    }
  }

  public function register() {
    // Kiểm tra phương thức POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      echo "<script>alert('❌ Yêu cầu không hợp lệ');location.href='indexkh.php?mod=auth&act=showRegister';</script>";
      exit;
    }

    // Kiểm tra các trường bắt buộc
    $ten = $_POST['ten'] ?? '';
    $email = $_POST['email'] ?? '';
    $matkhau = $_POST['matkhau'] ?? '';
    $xacnhan = $_POST['xacnhan'] ?? '';

    if (empty($ten) || empty($email) || empty($matkhau) || empty($xacnhan)) {
      echo "<script>alert('❌ Vui lòng điền đầy đủ thôngkeyboard_arrow_right thông tin');history.back();</script>";
      exit;
    }

    // Kiểm tra định dạng email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "<script>alert('❌ Email không hợp lệ');history.back();</script>";
      exit;
    }

    // Kiểm tra mật khẩu và xác nhận mật khẩu
    if ($matkhau !== $xacnhan) {
      echo "<script>alert('❌ Mật khẩu và xác nhận mật khẩu không khớp');history.back();</script>";
      exit;
    }

    // Kiểm tra độ dài mật khẩu
    if (strlen($matkhau) < 6) {
      echo "<script>alert('❌ Mật khẩu phải có ít nhất 6 ký tự');history.back();</script>";
      exit;
    }

    // Kiểm tra email đã tồn tại
    if ($this->model->findByEmail($email)) {
      echo "<script>alert('❌ Email đã được sử dụng');history.back();</script>";
      exit;
    }

    // Chuẩn bị dữ liệu để chèn
    $data = [
      'ten' => $ten,
      'email' => $email,
      'matkhau' => password_hash($matkhau, PASSWORD_DEFAULT),
      'roleid' => 3 // Khách hàng
    ];

    // Thực hiện chèn dữ liệu
    if ($this->model->insert($data)) {
      echo "<script>alert('✅ Đăng ký thành công');location.href='indexkh.php?mod=auth&act=showLogin';</script>";
    } else {
      echo "<script>alert('❌ Lỗi khi đăng ký, vui lòng thử lại');history.back();</script>";
    }
  }

  public function logout() {
    $tenquyen = $_SESSION['user']['tenquyen'] ?? null;
    session_destroy();

    if ($tenquyen === 'ShopOwner' || $tenquyen === 'Admin') {
      header("Location: indexkh.php");
    } else {
      header("Location: indexkh.php");
    }
    exit;
  }

  public function profile() {
    $user = $this->model->findById($_SESSION['user']['manguoidung']);
    $content = __DIR__ . '/../../views/Auth/profile.php';

    $homeController = new HomeController();
    $miniCartItems = $homeController->getMiniCartItems();
    $categories = $homeController->getAllActiveCategories();
    include __DIR__ . '/../../views/Customer/layout.php';
  }

  public function updateProfile() {
    $id = $_SESSION['user']['manguoidung'];
    $user = $this->model->findById($id);

    $data = [
      'ten' => $_POST['ten'],
      'tinhthanh' => $_POST['tinhthanh'],
        'phuongxa' => $_POST['phuongxa'],
        'diachi_chitiet' => $_POST['diachi_chitiet'],
      'sdt' => $_POST['sdt'],
      'gioitinh' => $_POST['gioitinh'],
      'ngaysinh' => $_POST['ngaysinh'],
    ];

    // Xử lý ảnh đại diện nếu có
    if (!empty($_FILES['anhdaidien']['name'])) {
      // Kiểm tra lỗi upload
      if ($_FILES['anhdaidien']['error'] !== UPLOAD_ERR_OK) {
        error_log("Upload error: " . $_FILES['anhdaidien']['error']);
        die("❌ Lỗi tải lên file: " . $_FILES['anhdaidien']['error']);
      }

      // Kiểm tra định dạng ảnh
      $ext = strtolower(pathinfo($_FILES['anhdaidien']['name'], PATHINFO_EXTENSION));
      $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
      if (!in_array($ext, $allowedExt)) {
        die("❌ Chỉ chấp nhận ảnh JPG, PNG hoặc GIF.");
      }

      // Tạo thư mục nếu chưa tồn tại
      if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
      }

      // Xóa ảnh cũ nếu có
      if (!empty($user['anhdaidien']) && file_exists(UPLOAD_DIR . $user['anhdaidien'])) {
        unlink(UPLOAD_DIR . $user['anhdaidien']);
      }

      // Lưu ảnh mới
      $filename = time() . '_' . basename($_FILES['anhdaidien']['name']);
      $targetPath = UPLOAD_DIR . $filename;
      if (move_uploaded_file($_FILES['anhdaidien']['tmp_name'], $targetPath)) {
        $data['anhdaidien'] = $filename;
      } else {
        error_log("Failed to move uploaded file to $targetPath");
        die("❌ Không thể lưu file ảnh đại diện.");
      }
    }

    $this->model->update($id, $data);

    // Cập nhật lại session
    $_SESSION['user']['ten'] = $data['ten'];
    if (!empty($data['anhdaidien'])) {
      $_SESSION['user']['anhdaidien'] = $data['anhdaidien'];
    }

    echo "<script>alert('✅ Cập nhật thành công!');location.href='indexkh.php?mod=auth&act=profile';</script>";
  }
}