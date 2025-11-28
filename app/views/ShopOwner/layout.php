<?php
require_once __DIR__ . '/../../models/OrderModel.php'; // hoặc đường dẫn đúng
$ordermodel = new OrderModel();
$donHangchoxacnhan = $ordermodel->getSoLuongDonHangChoXuLi();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chủ Shop - Nesty</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="'/../../../../public/css/layout.css" class="">
</head>

<body>

    <!-- Mobile Toggle -->
    <button class="mobile-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <!-- Logo Section -->
        <div class="sidebar-header">
            <a href="?mod=dashboard&act=index" class="logo-container">
                <div class="logo-icon">
                    <i class="fas fa-store"></i>
                </div>
                <div class="logo-text">
                    <h4>Nesty</h4>
                    <small>Admin Panel</small>
                </div>
            </a>
        </div>

        <!-- Navigation -->
        <div class="sidebar-nav">
            <!-- Main Navigation -->
            <div class="nav-section">
                <div class="nav-section-title">Tổng quan</div>
                <div class="nav-item">
                    <a href="?mod=dashboard&act=index" class="nav-link active">
                        <i class="fas fa-home"></i>
                        <span>Trang chủ</span>
                    </a>
                </div>
            </div>

            <!-- Product Management -->
            <div class="nav-section">
                <div class="nav-section-title">Quản lý sản phẩm</div>
                <div class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menuDanhMuc">
                        <i class="fas fa-bars"></i>
                        <span>Danh mục</span>
                    </a>
                    <div class="collapse submenu" id="menuDanhMuc">
                        <a href="?mod=category&act=add" class="nav-link">
                            <i class="fas fa-plus"></i>
                            <span>Thêm danh mục</span>
                        </a>
                        <a href="?mod=category&act=list" class="nav-link">
                            <i class="fas fa-list"></i>
                            <span>Danh sách danh mục</span>
                        </a>
                    </div>
                </div>

                <div class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menuSanPham">
                        <i class="fas fa-shoe-prints"></i>
                        <span>Sản phẩm</span>
                    </a>
                    <div class="collapse submenu" id="menuSanPham">
                        <a href="?mod=product&act=add" class="nav-link">
                            <i class="fas fa-plus"></i>
                            <span>Thêm sản phẩm</span>
                        </a>
                        <a href="?mod=product&act=list" class="nav-link">
                            <i class="fas fa-list"></i>
                            <span>Danh sách sản phẩm</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content Management -->
            <div class="nav-section">
                <div class="nav-section-title">Nội dung</div>
                <div class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menuSlider">
                        <i class="fas fa-image"></i>
                        <span>Slider</span>
                    </a>
                    <div class="collapse submenu" id="menuSlider">
                        <a href="?mod=slider&act=add" class="nav-link">
                            <i class="fas fa-plus"></i>
                            <span>Thêm slider</span>
                        </a>
                        <a href="?mod=slider&act=list" class="nav-link">
                            <i class="fas fa-list"></i>
                            <span>Danh sách slider</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Order Management -->
            <div class="nav-section">
                <div class="nav-section-title">Bán hàng</div>
                <div class="nav-item">
                    <a class="nav-link" href="?mod=order&act=list">
                        <i class="fas fa-box-open"></i>
                        <span>Đơn hàng</span>
                        <span class="badge"><?= $donHangchoxacnhan ?></span>
                    </a>
                </div>
                <div class="nav-item">
                    <a class="nav-link" href="?mod=feedback&act=reply">
                        <i class="fas fa-comment-dots"></i>
                        <span>Phản hồi đánh giá</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- User Section -->
        <div class="sidebar-footer">
            <div class="user-profile">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-info">
                    <h6><?= $_SESSION['user']['ten'] ?? 'Người dùng' ?></h6>
                    <small><?= $_SESSION['user']['tenquyen'] ?? 'Vai trò' ?></small>

                </div>
            </div>
            <div class="user-actions">
                <button class="btn-user-action" onclick="location.href='/public/indexkh.php?mod=home'"
                    title="Xem website">
                    <i class="fas fa-external-link-alt"></i>
                    <span>Website</span>
                </button>

                <button class="btn-user-action" onclick="confirmLogout()" title="Đăng xuất">
                    <i class="fas fa-sign-out-alt"></i>
                    <span><a href="indexkh.php?controller=auth&action=logout">Đăng xuất</a>
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="breadcrumb-container">
                <h1 class="page-title">Dashboard</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="?mod=dashboard&act=index">Trang chủ</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <?php if (isset($content)) include $content; ?>
        </div>
    </div>

    <!-- TOAST NOTIFICATIONS -->
    <div class="toast-container">
        <?php if (!empty($_SESSION['toast'])): ?>
        <div class="toast toast-success align-items-center border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= $_SESSION['toast'] ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
        <script>
        setTimeout(() => {
            const toastEl = document.querySelector('.toast');
            if (toastEl) {
                const toast = bootstrap.Toast.getOrCreateInstance(toastEl);
                toast.hide();
            }
        }, 4000);
        </script>
        <?php unset($_SESSION['toast']); ?>
        <?php endif; ?>
    </div>

    <!-- Scripts -->
    <script>
    // Mobile Sidebar Toggle
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('show');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const mobileToggle = document.querySelector('.mobile-toggle');

        if (window.innerWidth <= 768 && sidebar.classList.contains('show')) {
            if (!sidebar.contains(event.target) && !mobileToggle.contains(event.target)) {
                sidebar.classList.remove('show');
            }
        }
    });

    // Logout Confirmation
    function confirmLogout() {
        if (confirm('Bạn có chắc chắn muốn đăng xuất?')) {
            window.location.href = '?mod=auth&act=logout';
        }
    }

    // Update active nav link based on current URL
    function updateActiveNav() {
        const currentURL = window.location.href;
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (currentURL.includes(link.getAttribute('href'))) {
                link.classList.add('active');
            }
        });
    }

    // Update breadcrumb based on current page
    function updateBreadcrumb() {
    const urlParams = new URLSearchParams(window.location.search);
    const mod = urlParams.get('mod') || 'dashboard';
    const act = urlParams.get('act') || 'index';

    const pageTitle = document.querySelector('.page-title');
    const breadcrumb = document.querySelector('.breadcrumb');

    // Danh sách tiêu đề theo module
    const pageTitles = {
        'dashboard': 'Dashboard',
        'category': 'Quản lý danh mục',
        'product': 'Quản lý sản phẩm',
        'slider': 'Quản lý slider',
        'order': 'Quản lý đơn hàng',
        'feedback': 'Phản hồi đánh giá',
    };

    // Cập nhật tiêu đề trang
    if (pageTitle && pageTitles[mod]) {
        pageTitle.textContent = pageTitles[mod];
    }

    // Cập nhật breadcrumb
    if (breadcrumb && pageTitles[mod]) {
        breadcrumb.innerHTML = `
            <li class="breadcrumb-item"><a href="?mod=dashboard&act=index">Trang chủ</a></li>
            <li class="breadcrumb-item active">${pageTitles[mod]}</li>
        `;
    }
}


    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateActiveNav();
        updateBreadcrumb();
    });

    // Auto-hide mobile sidebar when window is resized
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.remove('show');
        }
    });

    // Show toast notification function
    function showToast(message, type = 'success') {
        const toastContainer = document.querySelector('.toast-container');
        const toastClass = type === 'success' ? 'toast-success' : type === 'error' ? 'toast-error' : 'toast-warning';
        const iconClass = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' :
            'fa-exclamation-triangle';

        const toastHTML = `
            <div class="toast ${toastClass} align-items-center border-0 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas ${iconClass} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;

        toastContainer.insertAdjacentHTML('beforeend', toastHTML);

        setTimeout(() => {
            const toastEl = toastContainer.lastElementChild;
            if (toastEl) {
                const toast = bootstrap.Toast.getOrCreateInstance(toastEl);
                toast.hide();
                setTimeout(() => toastEl.remove(), 300);
            }
        }, 4000);
    }
    </script>

</body>

</html>