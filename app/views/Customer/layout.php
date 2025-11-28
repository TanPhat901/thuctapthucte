<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Nesty - Trang Khách Hàng</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Bootstrap + Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
 <link rel="stylesheet" href="/public/css/layoutkh.css">
</head>
<body>
  <!-- Header Top -->
  <div class="header-top">
    <div class="container">
      <div class="header-contact">
        <span><i class="fas fa-phone"></i> 1900 1234</span>
        <span><i class="fas fa-envelope"></i> info@nesty.com</span>
      </div>
      <div class="header-social">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
      </div>
    </div>
  </div>

  <!-- Main Header -->
  <header class="main-header">
    <div class="container">
      <div class="header-content">
        <!-- Logo -->
        <a href="index.php?mod=home" class="logo">
          <i class="fas fa-home"></i>
          <span>Nesty</span>
        </a>

        <!-- Navigation - Đặt bên trái thanh tìm kiếm -->
        <nav class="header-nav">
          <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
            <i class="fas fa-bars"></i>
          </button>
          <ul class="nav-menu" id="navMenu">
            <li class="nav-item">
              <a class="nav-link" href="?mod=home">
                <i class="fas fa-home"></i> Trang chủ
              </a>
            </li>
  
       <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="fas fa-list"></i> Danh mục
  </a>
  <ul class="dropdown-menu">
    <?php if (!empty($categories)): ?>
      <?php foreach ($categories as $cat): ?>
        <li>
          <a class="dropdown-item" href="?mod=product&act=byCategory&id=<?= $cat['madanhmuc'] ?>">
            <?= htmlspecialchars($cat['tendanhmuc']) ?>
          </a>
        </li>
      <?php endforeach; ?>
    <?php else: ?>
      <li><span class="dropdown-item text-muted">Không có danh mục</span></li>
    <?php endif; ?>
  </ul>
</li>

            <li class="nav-item">
              <a class="nav-link" href="?mod=home&act=about">
                <i class="fas fa-info-circle"></i> Giới thiệu
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="?mod=home&act=contact">
                <i class="fas fa-phone"></i> Liên hệ
              </a>
            </li>
          </ul>
        </nav>

        <!-- Search Bar -->
        <div class="search-container">
          <!-- Thanh tìm kiếm -->
<div class="search-container position-relative">
  <input type="text" class="search-input form-control" placeholder="Tìm kiếm sản phẩm..." id="searchInput">
  <div id="suggestionsBox" class="search-suggestions border bg-white position-absolute w-100" style="z-index: 9999;"></div>
</div>

        </div>

        <!-- Header Actions -->
        <div class="header-actions d-flex align-items-center gap-3">
          <!-- Mini Cart Dropdown -->
<div class="dropdown">
  <a href="#" class="header-action dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="fas fa-shopping-cart"></i>
    <span>Giỏ hàng</span>
    <span class="cart-badge"><?= isset($miniCartItems) ? count($miniCartItems) : 0 ?></span>
  </a>
  <div class="dropdown-menu p-3" style="min-width: 300px;">
    <?php if (!empty($miniCartItems)): ?>
      <?php foreach ($miniCartItems as $item): ?>
        <div class="d-flex mb-2">
          <img src="../uploads/products/<?= htmlspecialchars($item['anhchinh']) ?>" alt="Ảnh" width="50" class="me-2 rounded border">
          <div>
            <?php
  $words = explode(" ", $item['tensanpham']); // tách thành mảng các từ
  $shortName = implode(" ", array_slice($words, 0, 5)); // lấy 5 từ đầu
?>
<div class="fw-bold"><?= htmlspecialchars($shortName) ?>...</div>
<div class="text-danger"><?= number_format($item['giatien'], 0, ',', '.') ?>đ</div>

          </div>
        </div>
      <?php endforeach; ?>
      <a href="?mod=cart" class="btn btn-sm btn-primary w-100 mt-2">Xem giỏ hàng</a>
    <?php else: ?>
      <div class="text-center text-muted">Giỏ hàng trống</div>
    <?php endif; ?>
  </div>
</div>

          <div class="dropdown">
            <a class="header-action dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?php if (isset($_SESSION['user']) && !empty($_SESSION['user']['anhdaidien'])): ?>
                <img src="<?= defined('UPLOAD_URL') ? UPLOAD_URL : '/uploads/avatar/' ?><?= htmlspecialchars($_SESSION['user']['anhdaidien']) ?>" alt="Avatar" class="rounded-circle" width="32" height="32">
              <?php else: ?>
                <i class="fas fa-user"></i>
              <?php endif; ?>
              <span>
                <?php if (isset($_SESSION['user'])): ?>
                  <?= htmlspecialchars($_SESSION['user']['ten']) ?>
                <?php else: ?>
                  Tài khoản
                <?php endif; ?>
              </span>
            </a>

            <ul class="dropdown-menu dropdown-menu-end">
              <?php if (isset($_SESSION['user'])): ?>
  <?php if ($_SESSION['user']['tenquyen'] === 'ShopOwner'): ?>
    <li><a class="dropdown-item" href="/public/index.php?mod=dashboard">🔁 Chuyển qua quản lý</a></li>
  <?php else: ?>
    <li><a class="dropdown-item" href="?mod=auth&act=profile">Tài khoản của tôi</a></li>
    <li><a class="dropdown-item" href="?mod=order&act=history">Đơn hàng</a></li>
  <?php endif; ?>
  <li><a class="dropdown-item" href="?mod=auth&act=logout">Đăng xuất</a></li>
<?php else: ?>
  <li><a class="dropdown-item" href="indexkh.php?mod=auth&act=showLogin">Đăng nhập</a></li>
  <li><a class="dropdown-item" href="indexkh.php?mod=auth&act=showRegister">Đăng ký</a></li>
<?php endif; ?>

            </ul>
          </div>
        </div>
      </div>
    </div>
<!--  -->
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="main-content"> 
    <div class="container"> 
        <?php if (isset($content)) include $content; ?> 
    </div> 
</main>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <h4>Về Nesty</h4>
          <p>Nesty là cửa hàng nội thất hàng đầu, mang đến những sản phẩm chất lượng cao với thiết kế hiện đại và giá cả hợp lý.</p>
          <div class="footer-social">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        
        <div class="footer-section">
          <h4>Liên kết nhanh</h4>
          <p><a href="?mod=home">Trang chủ</a></p>
          <p><a href="?mod=product">Sản phẩm</a></p>
          <p><a href="#">Khuyến mãi</a></p>
          <p><a href="#">Giới thiệu</a></p>
        </div>
        
        <div class="footer-section">
          <h4>Hỗ trợ khách hàng</h4>
          <p><a href="#">Chính sách bảo hành</a></p>
          <p><a href="#">Hướng dẫn mua hàng</a></p>
          <p><a href="#">Câu hỏi thường gặp</a></p>
          <p><a href="#">Liên hệ</a></p>
        </div>
        
        <div class="footer-section">
          <h4>Thông tin liên hệ</h4>
          <p><i class="fas fa-map-marker-alt"></i> 123 Đường ABC, Quận 1, TP.HCM</p>
          <p><i class="fas fa-phone"></i> 1900 1234</p>
          <p><i class="fas fa-envelope"></i> info@nesty.com</p>
          <p><i class="fas fa-clock"></i> 8:00 - 22:00 (Thứ 2 - Chủ nhật)</p>
        </div>
      </div>
      
      <div class="footer-bottom">
        <p>&copy; 2025 Nesty Shop. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    function toggleMobileMenu() {
      const navMenu = document.getElementById('navMenu');
      navMenu.classList.toggle('active');
    }

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(e) {
      const navMenu = document.getElementById('navMenu');
      const toggle = document.querySelector('.mobile-menu-toggle');
      
      if (!navMenu.contains(e.target) && !toggle.contains(e.target)) {
        navMenu.classList.remove('active');
      }
    });
  </script>
</body>
</html>
<?php if (!empty($_SESSION['toast'])): ?>
  <div id="toast-notify" class="toast-message">
    <?= $_SESSION['toast'] ?>
  </div>
  <?php unset($_SESSION['toast']); ?>
<?php endif; ?>
<script>
const input = document.getElementById('searchInput');
const suggestionsBox = document.getElementById('suggestionsBox');

input.addEventListener('keyup', async function () {
  const keyword = this.value.trim();

  if (!keyword) {
    suggestionsBox.innerHTML = '';
    return;
  }

  try {
    const res = await fetch(`/public/ajax/search_suggest.php?keyword=${encodeURIComponent(keyword)}`);
    const data = await res.json();

    if (data.length === 0) {
      suggestionsBox.innerHTML = '<div class="p-2 text-muted">Không tìm thấy sản phẩm</div>';
      return;
    }

    suggestionsBox.innerHTML = data.map(item => {
      const regex = new RegExp(`(${keyword})`, 'gi');
      const highlighted = item.tensanpham.replace(regex, '<b>$1</b>');
      return `
        <a href="?mod=product&act=detail&id=${item.masanpham}" class="d-flex align-items-center gap-2 p-2 border-bottom text-decoration-none text-dark">
          <img src="../uploads/products/${item.anhchinh}" alt="${item.tensanpham}" width="50" class="rounded border">
          <div>
            <div>${highlighted}</div>
            <div class="text-danger fw-bold">${Number(item.giatien).toLocaleString()}₫</div>
          </div>
        </a>
      `;
    }).join('');
  } catch (err) {
    suggestionsBox.innerHTML = '<div class="p-2 text-danger">Lỗi tìm kiếm</div>';
  }
});
</script>
