

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - TedExe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .auth-page-light {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        
        .auth-container-light {
            width: 100%;
            max-width: 420px;
        }
        
        .auth-box-light {
            background: white;
            border-radius: 20px;
            padding: 45px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }
        
        .auth-header-light {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .auth-logo-light img {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
        }
        
        .auth-header-light h1 {
            font-size: 1.8rem;
            margin: 0 0 8px 0;
            color: #1a1a1a;
        }
        
        .auth-header-light p {
            color: #666;
            font-size: 0.95rem;
            margin: 0;
        }
        
        .auth-form-light .form-group {
            margin-bottom: 20px;
        }
        
        .auth-form-light label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            color: #333;
        }
        
        .auth-form-light input[type="text"],
        .auth-form-light input[type="email"],
        .auth-form-light input[type="password"] {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #e8f0fe;
            color: #1a1a1a;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .auth-form-light input:focus {
            border-color: #4285f4;
            background: #d2e3fc;
            outline: none;
        }
        
        .auth-form-light input::placeholder {
            color: #999;
        }
        
        .password-wrapper-light {
            position: relative;
        }
        
        .password-wrapper-light input {
            padding-right: 50px;
        }
        
        .toggle-password-light {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            color: #666;
            padding: 8px;
        }
        
        .toggle-password-light:hover {
            color: #4285f4;
        }
        
        .form-options-light {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 0.9rem;
        }
        
        .remember-me input[type="checkbox"] {
            width: auto;
        }
        
        .forgot-link-light {
            color: #4285f4;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .forgot-link-light:hover {
            color: #2a56c6;
        }
        
        .btn-login-light {
            width: 100%;
            padding: 14px 24px;
            font-size: 1rem;
            font-weight: 600;
            background: #4285f4;
            border: none;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-login-light:hover {
            background: #2a56c6;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(66, 133, 244, 0.3);
        }
        
        .auth-divider-light {
            position: relative;
            text-align: center;
            margin: 25px 0;
        }
        
        .auth-divider-light::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 1px;
            background: #e0e0e0;
        }
        
        .auth-divider-light span {
            position: relative;
            display: inline-block;
            padding: 0 15px;
            background: white;
            color: #999;
            font-size: 0.85rem;
        }
        
        .auth-footer-light {
            text-align: center;
        }
        
        .auth-footer-light p {
            margin: 0;
            color: #666;
            font-size: 0.95rem;
        }
        
        .auth-footer-light a {
            color: #4285f4;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .auth-footer-light a:hover {
            color: #2a56c6;
        }
        
        .alert-light {
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .alert-error-light {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }
        
        .alert-success-light {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #16a34a;
        }
    </style>
</head>
<body class="auth-page-light">
    <div class="auth-container-light">
        <div class="auth-box-light">
            <div class="auth-header-light">
                <div class="auth-logo-light">
                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="24" height="24" rx="6" fill="#4285f4"/>
                        <path d="M12 7L16 12L12 17M8 12H16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h1>Đăng nhập</h1>
                <p>Chào mừng trở lại TedExe</p>
            </div>
            
                        
            <form method="POST" class="auth-form-light">
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="username" required placeholder="Username" autofocus>
                </div>
                
                <div class="form-group">
                    <label>Mật khẩu</label>
                    <div class="password-wrapper-light">
                        <input type="password" name="password" id="password" required placeholder="••••••••••">
                        <button type="button" class="toggle-password-light" onclick="togglePassword()">
                            <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="form-options-light">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Ghi nhớ đăng nhập
                    </label>
                    <a href="forgot-password.php" class="forgot-link-light">Quên mật khẩu?</a>
                </div>
                
                <button type="submit" class="btn-login-light">Đăng nhập</button>
            </form>
            
            <div class="auth-divider-light">
                <span>hoặc</span>
            </div>
            
            <div class="auth-footer-light">
                <p>Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
            </div>
        </div>
    </div>
    
    <script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle><line x1="1" y1="1" x2="23" y2="23"></line>';
        } else {
            passwordInput.type = 'password';
            eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
        }
    }
    </script>
</body>
</html>
