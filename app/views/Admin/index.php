<?php
// Biến $users và $tongNguoiDung đã được truyền từ AdminController::index()
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản trị viên - Nesty</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/public/css/layout.css">
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="?mod=admin&act=index" class="logo-container">
                <h4>Admin</h4>
                <small>Control Panel</small>
            </a>
        </div>
        <div class="sidebar-nav">
            <div class="nav-item">
                <a href="?mod=admin&act=index" class="nav-link active">
                    Người dùng
                </a>
            </div>
        </div>
        <div class="sidebar-footer">
            <div class="user-profile">
                <div class="user-info">
                    <h6><?= $_SESSION['user']['ten'] ?? 'Admin' ?></h6>
                    <small>Quản trị viên</small>
                </div>
            </div>
            <div class="user-actions">
                <!-- <button class="btn-user-action" onclick="confirmLogout()">Đăng xuất</button> -->
                 <a href="indexkh.php?controller=auth&action=logout">Đăng xuất</a>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar px-3 py-2 border-bottom">
            <h5 class="mb-0">Quản lý người dùng (<?= htmlspecialchars($tongNguoiDung ?? count($users)) ?>)</h5>
        </div>

        <div class="content-area p-3">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>SĐT</th>
                        <th>Quyền</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['manguoidung']) ?></td>
                        <td><?= htmlspecialchars($user['ten']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['sdt']) ?></td>
                        <td>
                            <form method="POST" action="indexadmin.php?page=admin&action=updateRole">
                                <input type="hidden" name="manguoidung" value="<?= $user['manguoidung'] ?>">
                                <select name="roleid">
                                    <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role['maquyen'] ?>"
                                        <?= $user['roleid'] == $role['maquyen'] ? 'selected' : '' ?>>
                                        <?= $role['tenquyen'] ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">Cập nhật</button>
                            </form>



                        </td>
                        <td>
                            <a href="indexadmin.php?controller=admin&action=delete&id=<?= $user['manguoidung'] ?>"
                                onclick="return confirm('Bạn có chắc chắn muốn xoá người dùng này?')">
                                Xoá
                            </a>

                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function confirmLogout() {
        if (confirm('Bạn có chắc chắn muốn đăng xuất?')) {
            window.location.href = '?mod=auth&act=logout';
        }
    }

    function confirmDelete(id) {
        if (confirm('Bạn có chắc muốn xóa người dùng này?')) {
            window.location.href = '?mod=admin&act=delete&id=' + id;
        }
    }
    </script>
</body>

</html>
<style>
    /* Modern Admin Dashboard CSS */
:root {
    --primary-color: #6366f1;
    --primary-dark: #4f46e5;
    --secondary-color: #f8fafc;
    --accent-color: #10b981;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
    --dark-bg: #1e293b;
    --sidebar-bg: #0f172a;
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --text-light: #94a3b8;
    --border-color: #e2e8f0;
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
    --radius: 8px;
    --radius-lg: 12px;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background-color: var(--secondary-color);
    color: var(--text-primary);
    line-height: 1.6;
}

/* Sidebar Styles */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 280px;
    height: 100vh;
    background: var(--sidebar-bg);
    border-right: 1px solid var(--border-color);
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    z-index: 1000;
}

.sidebar-header {
    padding: 2rem 1.5rem 1.5rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.logo-container {
    text-decoration: none;
    color: white;
    display: block;
}

.logo-container h4 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.logo-container small {
    color: var(--text-light);
    font-size: 0.875rem;
    font-weight: 500;
}

.sidebar-nav {
    flex: 1;
    padding: 1rem 0;
}

.nav-item {
    margin: 0.25rem 1rem;
}

.nav-link {
    display: block;
    padding: 0.875rem 1rem;
    color: var(--text-light);
    text-decoration: none;
    border-radius: var(--radius);
    font-weight: 500;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}

.nav-link:hover {
    background-color: rgba(99, 102, 241, 0.1);
    color: #a5b4fc;
    border-color: rgba(99, 102, 241, 0.2);
}

.nav-link.active {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    font-weight: 600;
    box-shadow: var(--shadow-sm);
}

.sidebar-footer {
    padding: 1.5rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.user-profile {
    margin-bottom: 1rem;
}

.user-info h6 {
    color: white;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.user-info small {
    color: var(--text-light);
    font-size: 0.75rem;
}

.user-actions a {
    display: inline-block;
    padding: 0.5rem 1rem;
    background-color: rgba(239, 68, 68, 0.1);
    color: #fca5a5;
    text-decoration: none;
    border-radius: var(--radius);
    font-size: 0.875rem;
    font-weight: 500;
    border: 1px solid rgba(239, 68, 68, 0.2);
    transition: all 0.2s ease;
}

.user-actions a:hover {
    background-color: var(--danger-color);
    color: white;
    transform: translateY(-1px);
}

/* Main Content */
.main-content {
    margin-left: 280px;
    min-height: 100vh;
}

.top-bar {
    background: white;
    border-bottom: 1px solid var(--border-color);
    padding: 1.5rem 2rem !important;
    box-shadow: var(--shadow-sm);
    position: sticky;
    top: 0;
    z-index: 100;
}

.top-bar h5 {
    font-weight: 700;
    color: var(--text-primary);
    font-size: 1.25rem;
}

.content-area {
    padding: 2rem !important;
}

/* Table Styles */
.table {
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    border: none;
    margin-bottom: 0;
}

.table thead th {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border: none;
    padding: 1.25rem 1rem;
    font-weight: 600;
    color: var(--text-primary);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    border-bottom: 2px solid var(--border-color);
}

.table tbody td {
    padding: 1.25rem 1rem;
    border: none;
    border-bottom: 1px solid var(--border-color);
    vertical-align: middle;
    color: var(--text-primary);
}

.table tbody tr:last-child td {
    border-bottom: none;
}

.table tbody tr:hover {
    background-color: #f8fafc;
}

/* Form Elements */
select {
    padding: 0.5rem 0.75rem;
    border: 2px solid var(--border-color);
    border-radius: var(--radius);
    font-size: 0.875rem;
    color: var(--text-primary);
    background: white;
    transition: border-color 0.2s ease;
    min-width: 120px;
}

select:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

/* Buttons */
button[type="submit"] {
    padding: 0.5rem 1rem;
    background: linear-gradient(135deg, var(--accent-color), #059669);
    color: white;
    border: none;
    border-radius: var(--radius);
    font-weight: 500;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-left: 0.5rem;
}

button[type="submit"]:hover {
    background: linear-gradient(135deg, #059669, #047857);
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}

/* Delete Link */
td a[onclick*="confirm"] {
    color: var(--danger-color);
    text-decoration: none;
    padding: 0.5rem 1rem;
    border-radius: var(--radius);
    font-weight: 500;
    font-size: 0.875rem;
    border: 2px solid rgba(239, 68, 68, 0.2);
    background: rgba(239, 68, 68, 0.05);
    transition: all 0.2s ease;
    display: inline-block;
}

td a[onclick*="confirm"]:hover {
    background-color: var(--danger-color);
    color: white;
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}

/* Form Container */
td form {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

/* Responsive Design */
@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }
    
    .main-content {
        margin-left: 0;
    }
    
    .top-bar {
        padding: 1rem !important;
    }
    
    .content-area {
        padding: 1rem !important;
    }
    
    .table {
        font-size: 0.875rem;
    }
    
    .table thead th,
    .table tbody td {
        padding: 0.75rem 0.5rem;
    }
    
    td form {
        flex-direction: column;
        align-items: stretch;
    }
    
    select,
    button[type="submit"] {
        margin: 0.25rem 0;
        width: 100%;
    }
}

/* Status badges for roles */
select option {
    padding: 0.5rem;
}

/* Scrollbar Styling */
.sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 3px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* Loading state (optional enhancement) */
.table tbody tr.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Success message styling (if needed) */
.alert-success {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    border: 1px solid var(--accent-color);
    color: #065f46;
    padding: 1rem;
    border-radius: var(--radius);
    margin-bottom: 1rem;
}

/* Error message styling (if needed) */
.alert-error {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    border: 1px solid var(--danger-color);
    color: #991b1b;
    padding: 1rem;
    border-radius: var(--radius);
    margin-bottom: 1rem;
}
</style>