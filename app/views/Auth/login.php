<div class="row justify-content-center mt-5">
  <div class="col-md-6">
    <h3 class="text-center">Đăng nhập</h3>
    <form method="POST" action="?mod=auth&act=login">
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Mật khẩu</label>
        <input type="password" name="matkhau" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
      <div class="text-center mt-2">
        <a href="?mod=auth&act=showRegister">Chưa có tài khoản? Đăng ký</a>
      </div>
    </form>
  </div>
</div>
<style>
       
        .row {
            /* min-height: 100vh; */
            display: flex;
            align-items: center;
        }

        .col-md-6 {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .col-md-6:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        h3 {
            color: #333;
            font-weight: 700;
            margin-bottom: 30px;
            position: relative;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        h3::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .mb-3 {
            position: relative;
            margin-bottom: 25px;
        }

        label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            padding: 15px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            position: relative;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background: #fff;
            transform: translateY(-2px);
        }

        .form-control::placeholder {
            color: #aaa;
            font-style: italic;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }

        .btn-primary:active {
            transform: translateY(-1px);
        }

        .text-center a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .text-center a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }

        .text-center a:hover::after {
            width: 100%;
        }

        .text-center a:hover {
            color: #764ba2;
            transform: translateY(-1px);
        }

        /* Animation cho form khi load */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .col-md-6 {
            animation: slideInUp 0.6s ease-out;
        }

        /* Floating label effect */
        .mb-3 {
            position: relative;
        }

        .form-control:focus + .floating-label,
        .form-control:not(:placeholder-shown) + .floating-label {
            transform: translateY(-25px) scale(0.8);
            color: #667eea;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .col-md-6 {
                margin: 20px;
                padding: 30px 25px;
            }
            
            h3 {
                font-size: 24px;
            }
        }

        /* Subtle animations */
        .form-control, .btn-primary, label, a {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Focus states */
        .form-control:focus {
            outline: none;
        }

        /* Additional hover effects */
        .mb-3:hover label {
            color: #667eea;
        }
    </style>