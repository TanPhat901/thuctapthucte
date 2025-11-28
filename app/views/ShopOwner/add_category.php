<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Danh Mục Mới</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

       

        .form-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .form-header h2 {
            color: #1a202c;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #718096;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-label {
            display: block;
            color: #2d3748;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: #667eea;
            font-size: 16px;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #fff;
            color: #2d3748;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .form-control:hover {
            border-color: #cbd5e0;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
            font-family: inherit;
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23667eea' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 20px;
            padding-right: 48px;
        }

        .btn {
            width: 100%;
            padding: 18px 24px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .required-asterisk {
            color: #e53e3e;
            margin-left: 4px;
        }

        .form-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
        }

        .form-footer p {
            color: #718096;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 24px;
                margin: 10px;
            }

            .form-header h2 {
                font-size: 24px;
            }

            .form-control {
                padding: 14px 16px;
                font-size: 16px;
            }

            .btn {
                padding: 16px 20px;
            }
        }

        /* Animation for form appearance */
        .form-container {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Floating label effect */
        .form-group.floating {
            position: relative;
        }

        .form-group.floating .form-control:focus + .floating-label,
        .form-group.floating .form-control:not(:placeholder-shown) + .floating-label {
            transform: translateY(-25px) scale(0.8);
            color: #667eea;
        }

        .floating-label {
            position: absolute;
            top: 16px;
            left: 20px;
            color: #718096;
            font-size: 16px;
            transition: all 0.3s ease;
            pointer-events: none;
            background: white;
            padding: 0 4px;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <div class="form-header">
            <h2>Thêm Danh Mục Mới</h2>
            <p>Tạo danh mục mới cho hệ thống của bạn</p>
        </div>

        <form method="post" action="?mod=category&act=add">
            <div class="form-group">
                <label for="tendanhmuc" class="form-label">
                    <i class="fas fa-tag"></i>
                    Tên danh mục
                    <span class="required-asterisk">*</span>
                </label>
                <input type="text" class="form-control" id="tendanhmuc" name="tendanhmuc" required placeholder="Nhập tên danh mục">
            </div>

            <div class="form-group">
                <label for="mota" class="form-label">
                    <i class="fas fa-align-left"></i>
                    Mô tả
                </label>
                <textarea class="form-control" id="mota" name="mota" placeholder="Mô tả chi tiết về danh mục (tùy chọn)"></textarea>
            </div>

            <div class="form-group">
                <label for="trangthai" class="form-label">
                    <i class="fas fa-eye"></i>
                    Trạng thái
                </label>
                <select class="form-control" id="trangthai" name="trangthai">
                    <option value="Hiển thị">Hiển thị</option>
                    <option value="Ẩn">Ẩn</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Thêm danh mục
            </button>
        </form>

        <div class="form-footer">
            <p>Tất cả các trường có dấu <span class="required-asterisk">*</span> là bắt buộc</p>
        </div>
    </div>

    <script>
        // Add subtle interactions
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Form submission with loading state
        document.querySelector('form').addEventListener('submit', function(e) {
            const btn = document.querySelector('.btn-primary');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
            btn.disabled = true;
            
            // Reset after 2 seconds for demo (remove in production)
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 2000);
        });
    </script>
    <?php if (!empty($msg)): ?>
  <div id="alert-box" class="alert alert-info"><?= $msg ?></div>

  <script>
    setTimeout(function() {
      var alertBox = document.getElementById('alert-box');
      if (alertBox) {
        alertBox.style.display = 'none';
      }
    }, 5000); // 5 giây
  </script>
<?php endif; ?>
</body>
</html>