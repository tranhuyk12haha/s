

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation - Ted Exe - Shop Game Uy Tín</title>
    <meta name="description" content="Ted Exe - Shop bán tài khoản game, đồ chơi free fire, cheat, hack ff, hack pc, tối ưu,vật phẩm game giá rẻ, uy tín">
    <meta name="keywords" content="tedexe, hack ff, free fire, shop game, tai khoan game, vat pham game">
    
        <link rel="icon" type="image/x-icon" href="https://tedexe.shop/assets/images/tedlogo.png">
    <link rel="shortcut icon" type="image/x-icon" href="https://tedexe.shop/assets/images/tedlogo.png">
        
    <link rel="stylesheet" href="https://tedexe.shop/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://tedexe.shop/assets/js/custom-select.js" defer></script>
    <style>
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            max-height: 400px;
            overflow-y: auto;
            z-index: 1000;
            margin-top: 8px;
        }
        .search-result-item {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            color: var(--text-color);
        }
        .search-result-item:hover {
            background: rgba(102, 126, 234, 0.05);
        }
        .search-result-item:last-child {
            border-bottom: none;
        }
        .search-result-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: rgba(102, 126, 234, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
        }
        .search-result-icon i {
            color: var(--primary-color);
            font-size: 1.2rem;
        }
        .search-result-info {
            flex: 1;
        }
        .search-result-name {
            font-weight: 600;
            margin-bottom: 4px;
        }
        .search-result-price {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 0.95rem;
        }
        .search-no-results {
            padding: 20px;
            text-align: center;
            color: var(--text-secondary);
        }
        .header-left {
            position: relative;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <a href="https://tedexe.shop/index.php" class="logo-link">
                <div class="logo">
                                            <img style = "width : 100%" src="https://tedexe.shop/assets/images/tedexene.gif" 
                             alt="Ted Exe - Shop Game Uy Tín"
                             class="logo-banner">
                                    </div>
            </a>
            
            <nav class="nav-menu">
                <a href="https://tedexe.shop/index.php" class="nav-item ">
                    <i class="fas fa-home"></i> Trang Chủ
                </a>
                
                <a href="https://tedexe.shop/pages/orders.php" class="nav-item">
                    <i class="fas fa-shopping-bag"></i> Đơn hàng
                </a>
                
                <a href="https://tedexe.shop/pages/transactions.php" class="nav-item">
                    <i class="fas fa-history"></i> Lịch sử giao dịch
                </a>
                
                <a href="https://tedexe.shop/pages/deposit.php" class="nav-item">
                    <i class="fas fa-qrcode"></i> Nạp QR Code
                </a>
                
                <a href="https://tedexe.shop/pages/card-deposit.php" class="nav-item">
                    <i class="fas fa-credit-card"></i> Nạp thẻ cào
                </a>
                
                <a href="https://tedexe.shop/pages/blog.php" class="nav-item">
                    <i class="fas fa-book"></i> Blog
                </a>
                
                <a href="https://tedexe.shop/pages/support.php" class="nav-item">
                    <i class="fas fa-headset"></i> Hỗ Trợ
                </a>
                
                <a href="https://tedexe.shop/pages/api.php" class="nav-item">
                    <i class="fas fa-code"></i> API
                </a>
                
            <a href="https://tedexe.shop/pages/my-api-keys.php" class="nav-item">
                <i class="fas fa-key"></i> API Keys
            </a>
            <a href="https://tedexe.shop/pages/my-bio.php" class="nav-item">
                <i class="fas fa-id-card"></i> Bio Cá Nhân
            </a>
                
                            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-left">
                    <button class="menu-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Tìm kiếm sản phẩm..." onkeyup="searchProducts(this.value)">
                    </div>
                    <div id="searchResults" class="search-results" style="display: none;"></div>
                </div>
                
                <div class="header-right">
                                            <div class="user-menu-container">
                            <button class="user-menu-btn-guest" onclick="toggleUserMenu(event)">
                                <div class="user-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="user-dropdown guest-dropdown" id="userDropdown">
                                <a href="https://tedexe.shop/auth/login.php" class="dropdown-item">
                                    <i class="fas fa-sign-in-alt"></i> Đăng nhập
                                </a>
                                <a href="https://tedexe.shop/auth/register.php" class="dropdown-item">
                                    <i class="fas fa-user-plus"></i> Đăng ký
                                </a>
                            </div>
                        </div>
                                    </div>
            </header>

            <div class="content-wrapper">


<style>
.api-docs-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px 0;
}

/* Hero Section */
.api-hero {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    padding: 60px 40px;
    border-radius: 20px;
    margin-bottom: 40px;
    text-align: center;
    border: 1px solid rgba(102, 126, 234, 0.2);
    position: relative;
    overflow: hidden;
}

.api-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    left: 50%;
    transform: translateX(-50%);
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(102, 126, 234, 0.15), transparent);
    border-radius: 50%;
}

.api-hero h1 {
    font-size: 2.5rem;
    margin-bottom: 15px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    position: relative;
}

.api-hero p {
    font-size: 1.2rem;
    color: var(--text-secondary);
    margin-bottom: 30px;
    position: relative;
}

.api-hero .btn-manage-keys {
    padding: 16px 40px;
    font-size: 1.1rem;
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
}

.api-hero .btn-manage-keys:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 35px rgba(102, 126, 234, 0.6);
}

.api-hero .btn-manage-keys:active {
    transform: translateY(-1px);
}

.api-hero .btn-manage-keys i {
    font-size: 1.2rem;
}

/* Section Styling */
.api-section {
    background: var(--card-bg);
    padding: 35px;
    border-radius: 18px;
    margin-bottom: 30px;
    border: 1px solid rgba(255, 255, 255, 0.05);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.api-section h2 {
    font-size: 1.8rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--text-color);
}

.api-section h2 i {
    color: var(--primary-color);
}

.api-section h3 {
    font-size: 1.3rem;
    margin-top: 30px;
    margin-bottom: 15px;
    color: var(--text-color);
    display: flex;
    align-items: center;
    gap: 10px;
}

.api-section h3 i {
    font-size: 1.1rem;
    color: var(--primary-color);
}

.api-section p {
    color: var(--text-secondary);
    line-height: 1.8;
    margin-bottom: 15px;
}

/* Code Blocks */
.code-block {
    background: var(--background-color);
    padding: 20px;
    border-radius: 12px;
    font-family: 'Courier New', Consolas, monospace;
    font-size: 0.95rem;
    color: var(--primary-color);
    border: 2px solid rgba(102, 126, 234, 0.2);
    overflow-x: auto;
    margin: 15px 0;
    position: relative;
}

.code-block pre {
    margin: 0;
    white-space: pre;
    line-height: 1.6;
}

.code-block .code-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.code-block .code-lang {
    font-weight: 600;
    color: var(--text-color);
    font-size: 0.9rem;
}

.code-block .copy-code-btn {
    background: rgba(102, 126, 234, 0.2);
    border: none;
    color: var(--primary-color);
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.85rem;
    transition: all 0.3s;
}

.code-block .copy-code-btn:hover {
    background: rgba(102, 126, 234, 0.3);
}

/* Parameter Table */
.param-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}

.param-table thead {
    background: rgba(102, 126, 234, 0.1);
}

.param-table th,
.param-table td {
    padding: 14px 18px;
    text-align: left;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.param-table th {
    font-weight: 600;
    color: var(--text-color);
}

.param-table td {
    color: var(--text-secondary);
}

.param-table .param-name {
    font-family: 'Courier New', monospace;
    color: var(--primary-color);
    font-weight: 600;
}

.param-required {
    background: rgba(231, 76, 60, 0.2);
    color: #e74c3c;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
}

.param-optional {
    background: rgba(243, 156, 18, 0.2);
    color: #f39c12;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
}

/* Response Example */
.response-example {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin: 20px 0;
}

.response-box {
    background: var(--background-color);
    padding: 20px;
    border-radius: 12px;
    border: 2px solid rgba(102, 126, 234, 0.2);
}

.response-box h4 {
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 1.05rem;
}

.response-box.success h4 {
    color: #2ecc71;
}

.response-box.error h4 {
    color: #e74c3c;
}

/* Info Boxes */
.info-box {
    padding: 20px 25px;
    border-radius: 10px;
    margin: 20px 0;
    border-left: 4px solid;
}

.info-box.info {
    background: rgba(52, 152, 219, 0.08);
    border-left-color: #3498db;
}

.info-box.warning {
    background: rgba(243, 156, 18, 0.08);
    border-left-color: #f39c12;
}

.info-box.danger {
    background: rgba(231, 76, 60, 0.08);
    border-left-color: #e74c3c;
}

.info-box.success {
    background: rgba(46, 204, 113, 0.08);
    border-left-color: #2ecc71;
}

.info-box strong {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
    font-size: 1.05rem;
}

.info-box ul {
    margin: 10px 0 0 25px;
    color: var(--text-secondary);
    line-height: 1.8;
}

/* Quick Links */
.quick-links {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.quick-link-card {
    background: var(--card-bg);
    padding: 25px;
    border-radius: 15px;
    border: 2px solid rgba(255, 255, 255, 0.05);
    text-align: center;
    transition: all 0.3s;
    cursor: pointer;
}

.quick-link-card:hover {
    border-color: var(--primary-color);
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
}

.quick-link-card i {
    font-size: 2.5rem;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 15px;
}

.quick-link-card h3 {
    font-size: 1.1rem;
    margin-bottom: 8px;
    color: var(--text-color);
}

.quick-link-card p {
    font-size: 0.9rem;
    color: var(--text-secondary);
}

@media (max-width: 768px) {
    .api-hero h1 {
        font-size: 1.8rem;
    }
    
    .response-example {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="api-docs-container">
    <!-- Hero Section -->
    <div class="api-hero">
        <h1>🚀 API Documentation</h1>
        <p>Hướng dẫn chi tiết API tự động mua hàng</p>
        <a href="https://tedexe.shop/pages/my-api-keys.php" class="btn-manage-keys">
            <i class="fas fa-key"></i> Quản lý API Keys
        </a>
    </div>

    <!-- Quick Links -->
    <div class="quick-links">
        <div class="quick-link-card" onclick="scrollToSection('getting-started')">
            <i class="fas fa-rocket"></i>
            <h3>Bắt đầu</h3>
            <p>Hướng dẫn nhanh</p>
        </div>
        <div class="quick-link-card" onclick="scrollToSection('authentication')">
            <i class="fas fa-shield-alt"></i>
            <h3>Xác thực</h3>
            <p>API Keys</p>
        </div>
        <div class="quick-link-card" onclick="scrollToSection('endpoints')">
            <i class="fas fa-code"></i>
            <h3>Endpoints</h3>
            <p>Các API có sẵn</p>
        </div>
        <div class="quick-link-card" onclick="scrollToSection('examples')">
            <i class="fas fa-book-open"></i>
            <h3>Ví dụ</h3>
            <p>Code mẫu</p>
        </div>
    </div>

    <!-- Getting Started -->
    <div class="api-section" id="getting-started">
        <h2><i class="fas fa-rocket"></i> Bắt đầu</h2>
        <p>API tự động mua hàng cho phép bạn tích hợp chức năng mua hàng vào website hoặc ứng dụng của riêng bạn.</p>
        
        <div class="info-box info">
            <strong><i class="fas fa-info-circle"></i> Yêu cầu</strong>
            <ul>
                <li>Có tài khoản đã đăng ký trên hệ thống</li>
                <li>Có API Key (tự động tạo khi đăng ký)</li>
                <li>Đủ số dư trong tài khoản</li>
            </ul>
        </div>

        <h3><i class="fas fa-link"></i> Base URL</h3>
        <div class="code-block">
            <pre>https://tedexe.shop/api/</pre>
        </div>
    </div>

    <!-- Authentication -->
    <div class="api-section" id="authentication">
        <h2><i class="fas fa-shield-alt"></i> Xác thực (Authentication)</h2>
        <p>Tất cả các API request đều cần API Key để xác thực. Bạn có thể lấy API Key tại trang <a href="https://tedexe.shop/pages/my-api-keys.php" style="color: var(--primary-color); font-weight: 600;">Quản lý API Keys</a>.</p>
        
        <div class="info-box warning">
            <strong><i class="fas fa-exclamation-triangle"></i> Bảo mật</strong>
            <ul>
                <li>🔒 Không bao giờ chia sẻ API Key công khai</li>
                <li>🔑 Mỗi API Key gắn liền với tài khoản của bạn</li>
                <li>⚡ Có thể bật/tắt hoặc xóa API Key bất cứ lúc nào</li>
                <li>🔄 Tạo nhiều API Keys cho các mục đích khác nhau</li>
            </ul>
        </div>

        <h3><i class="fas fa-code"></i> Cách sử dụng</h3>
        <p>Gửi API Key trong body của request dưới dạng JSON:</p>
        <div class="code-block">
            <pre>{
  "api_key": "your_64_character_api_key_here",
  ...
}</pre>
        </div>
    </div>

    <!-- Endpoints -->
    <div class="api-section" id="endpoints">
        <h2><i class="fas fa-code"></i> Endpoints</h2>
        
        <h3><i class="fas fa-shopping-cart"></i> Tự động mua hàng</h3>
        <div class="code-block">
            <div class="code-header">
                <span class="code-lang">POST</span>
            </div>
            <pre>https://tedexe.shop/api/auto-purchase.php</pre>
        </div>

        <p><strong>Mô tả:</strong> Mua sản phẩm tự động và nhận thông tin tài khoản ngay lập tức.</p>

        <h4 style="margin-top: 25px;">Parameters:</h4>
        <table class="param-table">
            <thead>
                <tr>
                    <th>Tên</th>
                    <th>Loại</th>
                    <th>Bắt buộc</th>
                    <th>Mô tả</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="param-name">api_key</span></td>
                    <td>string</td>
                    <td><span class="param-required">Required</span></td>
                    <td>API Key của bạn (64 ký tự)</td>
                </tr>
                <tr>
                    <td><span class="param-name">product_id</span></td>
                    <td>integer</td>
                    <td><span class="param-required">Required</span></td>
                    <td>ID sản phẩm muốn mua</td>
                </tr>
                <tr>
                    <td><span class="param-name">quantity</span></td>
                    <td>integer</td>
                    <td><span class="param-optional">Optional</span></td>
                    <td>Số lượng (mặc định: 1)</td>
                </tr>
            </tbody>
        </table>

        <h4 style="margin-top: 25px;">Responses:</h4>
        <div class="response-example">
            <div class="response-box success">
                <h4><i class="fas fa-check-circle"></i> Success (200)</h4>
                <div class="code-block" style="margin: 0; border: none;">
                    <pre>{
  "success": true,
  "message": "Mua hàng thành công!",
  "data": {
    "order_id": 123,
    "order_code": "AUTO1699123456",
    "product_name": "Tài khoản Free Fire",
    "quantity": 1,
    "total": 50000,
    "accounts": [
      "username1|password1"
    ],
    "remaining_balance": 950000
  }
}</pre>
                </div>
            </div>

            <div class="response-box error">
                <h4><i class="fas fa-times-circle"></i> Error (4xx/5xx)</h4>
                <div class="code-block" style="margin: 0; border: none;">
                    <pre>{
  "success": false,
  "message": "API key không hợp lệ!"
}

// Hoặc

{
  "success": false,
  "message": "Số dư không đủ!",
  "balance": 10000,
  "required": 50000
}</pre>
                </div>
            </div>
        </div>

        <div class="info-box danger">
            <strong><i class="fas fa-exclamation-circle"></i> Error Codes</strong>
            <ul>
                <li><strong>API key không hợp lệ:</strong> API key sai hoặc đã bị vô hiệu hóa</li>
                <li><strong>Sản phẩm không tồn tại:</strong> Product ID không có trong hệ thống</li>
                <li><strong>Sản phẩm hết hàng:</strong> Không còn tài khoản để bán</li>
                <li><strong>Số dư không đủ:</strong> Tài khoản không có đủ tiền</li>
            </ul>
        </div>
    </div>

    <!-- Code Examples -->
    <div class="api-section" id="examples">
        <h2><i class="fas fa-book-open"></i> Ví dụ Code</h2>

        <h3><i class="fab fa-php"></i> PHP</h3>
        <div class="code-block">
            <div class="code-header">
                <span class="code-lang">PHP</span>
                <button class="copy-code-btn" onclick="copyCode(this)">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
            <pre>&lt;?php
$url = 'https://tedexe.shop/api/auto-purchase.php';

$data = [
    'api_key' => 'your_64_character_api_key_here',
    'product_id' => 1,
    'quantity' => 1
];

$options = [
    'http' => [
        'header' => "Content-type: application/json\r\n",
        'method' => 'POST',
        'content' => json_encode($data)
    ]
];

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);
$response = json_decode($result, true);

if ($response['success']) {
    echo "✅ Mua hàng thành công!\n";
    echo "Order Code: " . $response['data']['order_code'] . "\n";
    echo "Tài khoản:\n";
    print_r($response['data']['accounts']);
} else {
    echo "❌ Lỗi: " . $response['message'] . "\n";
}
?&gt;</pre>
        </div>

        <h3><i class="fab fa-js"></i> JavaScript (Node.js)</h3>
        <div class="code-block">
            <div class="code-header">
                <span class="code-lang">JavaScript</span>
                <button class="copy-code-btn" onclick="copyCode(this)">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
            <pre>const axios = require('axios');

const data = {
  api_key: 'your_64_character_api_key_here',
  product_id: 1,
  quantity: 1
};

axios.post('https://tedexe.shop/api/auto-purchase.php', data)
  .then(response => {
    if (response.data.success) {
      console.log('✅ Mua hàng thành công!');
      console.log('Order Code:', response.data.data.order_code);
      console.log('Tài khoản:', response.data.data.accounts);
    } else {
      console.log('❌ Lỗi:', response.data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
  });</pre>
        </div>

        <h3><i class="fab fa-python"></i> Python</h3>
        <div class="code-block">
            <div class="code-header">
                <span class="code-lang">Python</span>
                <button class="copy-code-btn" onclick="copyCode(this)">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
            <pre>import requests
import json

url = 'https://tedexe.shop/api/auto-purchase.php'

data = {
    'api_key': 'your_64_character_api_key_here',
    'product_id': 1,
    'quantity': 1
}

response = requests.post(url, json=data)
result = response.json()

if result['success']:
    print('✅ Mua hàng thành công!')
    print('Order Code:', result['data']['order_code'])
    print('Tài khoản:', result['data']['accounts'])
else:
    print('❌ Lỗi:', result['message'])</pre>
        </div>

        <h3><i class="fas fa-terminal"></i> cURL</h3>
        <div class="code-block">
            <div class="code-header">
                <span class="code-lang">Bash</span>
                <button class="copy-code-btn" onclick="copyCode(this)">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
            <pre>curl -X POST "https://tedexe.shop/api/auto-purchase.php" \
  -H "Content-Type: application/json" \
  -d '{
    "api_key": "your_64_character_api_key_here",
    "product_id": 1,
    "quantity": 1
  }'</pre>
        </div>
    </div>

    <!-- Best Practices -->
    <div class="api-section">
        <h2><i class="fas fa-lightbulb"></i> Best Practices</h2>
        
        <div class="info-box success">
            <strong><i class="fas fa-check-circle"></i> Khuyến nghị</strong>
            <ul>
                <li>✅ Luôn kiểm tra <code>success</code> trong response trước khi xử lý</li>
                <li>✅ Xử lý lỗi một cách thích hợp (try-catch)</li>
                <li>✅ Lưu trữ API Key an toàn (environment variables)</li>
                <li>✅ Kiểm tra số dư trước khi gọi API</li>
                <li>✅ Log tất cả transactions để theo dõi</li>
            </ul>
        </div>

        <div class="info-box warning">
            <strong><i class="fas fa-exclamation-triangle"></i> Tránh</strong>
            <ul>
                <li>❌ Hard-code API Key trong code</li>
                <li>❌ Chia sẻ API Key công khai</li>
                <li>❌ Gửi quá nhiều request liên tục (spam)</li>
                <li>❌ Không kiểm tra response trước khi sử dụng</li>
            </ul>
        </div>
    </div>

    <!-- Support -->
    <div class="api-section">
        <h2><i class="fas fa-headset"></i> Hỗ trợ</h2>
        <p>Nếu bạn gặp vấn đề hoặc cần hỗ trợ thêm:</p>
        <ul style="color: var(--text-secondary); line-height: 2;">
            <li>📞 <strong>Zalo:</strong> 0916891554</li>
            <li>💬 <strong>Support Chat:</strong> <a href="https://tedexe.shop/pages/support.php" style="color: var(--primary-color);">Nhắn tin hỗ trợ</a></li>
            <li>🔑 <strong>API Keys:</strong> <a href="https://tedexe.shop/pages/my-api-keys.php" style="color: var(--primary-color);">Quản lý API Keys</a></li>
        </ul>
    </div>
</div>

<script>
function scrollToSection(id) {
    const element = document.getElementById(id);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function copyCode(button) {
    const codeBlock = button.closest('.code-block');
    const code = codeBlock.querySelector('pre').textContent;
    
    navigator.clipboard.writeText(code).then(function() {
        showToast('Đã copy code vào clipboard!', 'success');
        button.innerHTML = '<i class="fas fa-check"></i> Copied!';
        setTimeout(() => {
            button.innerHTML = '<i class="fas fa-copy"></i> Copy';
        }, 2000);
    }, function() {
        showToast('Không thể copy code!', 'error');
    });
}
</script>

            </div>
            
            <!-- Footer -->
            <footer class="footer">
                <div class="footer-content">
                    <p>&copy; 2025 TedExe. All rights reserved.</p>
                    <p>Liên hệ Zalo: <a href="https://zalo.me/0916891554" target="_blank">0916891554</a></p>
                </div>
            </footer>
        </main>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <script src="https://tedexe.shop/assets/js/script.js"></script>
    <script>
        // Toast Notification System
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            
            const icons = {
                success: 'fa-check-circle',
                error: 'fa-exclamation-circle',
                info: 'fa-info-circle',
                warning: 'fa-exclamation-triangle'
            };
            
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                <div class="toast-icon">
                    <i class="fas ${icons[type]}"></i>
                </div>
                <div class="toast-content">${message}</div>
                <button class="toast-close" onclick="closeToast(this)">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            container.appendChild(toast);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                closeToast(toast.querySelector('.toast-close'));
            }, 3000);
        }
        
        function closeToast(btn) {
            const toast = btn.closest('.toast');
            toast.classList.add('hiding');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }
    </script>
    <script>
        let searchTimeout;
        
        function searchProducts(query) {
            clearTimeout(searchTimeout);
            
            const searchResults = document.getElementById('searchResults');
            
            if (query.length < 2) {
                searchResults.style.display = 'none';
                return;
            }
            
            searchTimeout = setTimeout(() => {
                // AJAX request to search
                fetch('https://tedexe.shop/api/search.php?q=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(data => {
                        displaySearchResults(data);
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        searchResults.style.display = 'none';
                    });
            }, 300);
        }
        
        function displaySearchResults(results) {
            const searchResults = document.getElementById('searchResults');
            
            if (!results || results.length === 0) {
                searchResults.innerHTML = '<div class="search-no-results"><i class="fas fa-search"></i><br>Không tìm thấy sản phẩm nào</div>';
                searchResults.style.display = 'block';
                return;
            }
            
            let html = '';
            results.forEach(item => {
                const price = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(item.price);
                html += `
                    <a href="https://tedexe.shop/pages/buy-account.php?slug=${item.slug}" class="search-result-item">
                        <div class="search-result-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="search-result-info">
                            <div class="search-result-name">${item.name}</div>
                            <div class="search-result-price">${price}</div>
                        </div>
                    </a>
                `;
            });
            
            searchResults.innerHTML = html;
            searchResults.style.display = 'block';
        }
        
        // Click outside to close search results
        document.addEventListener('click', function(event) {
            const searchBox = document.querySelector('.search-box');
            const searchResults = document.getElementById('searchResults');
            
            if (searchBox && !searchBox.contains(event.target) && !searchResults.contains(event.target)) {
                searchResults.style.display = 'none';
            }
        });

        // ===== CHAT SUPPORT FUNCTIONS =====
        let chatRefreshInterval = null;

        function toggleChatBox() {
            const chatBox = document.getElementById('chatBox');
            const isVisible = chatBox.style.display === 'block';
            chatBox.style.display = isVisible ? 'none' : 'block';
            
            if (!isVisible) {
                loadChatHistory();
                // Bật auto-refresh mỗi 10 giây khi chat box mở
                if (chatRefreshInterval) clearInterval(chatRefreshInterval);
                chatRefreshInterval = setInterval(loadChatHistory, 10000);
            } else {
                // Tắt auto-refresh khi đóng chat box
                if (chatRefreshInterval) {
                    clearInterval(chatRefreshInterval);
                    chatRefreshInterval = null;
                }
            }
        }

        function loadChatHistory() {
            const refreshBtn = document.querySelector('.chat-refresh-btn i');
            if (refreshBtn) {
                refreshBtn.classList.add('fa-spin');
            }
            
            fetch('https://tedexe.shop/api/chat-messages.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.messages && data.messages.length > 0) {
                        displayChatHistory(data.messages);
                    }
                })
                .catch(error => console.error('Error loading chat:', error))
                .finally(() => {
                    if (refreshBtn) {
                        setTimeout(() => refreshBtn.classList.remove('fa-spin'), 500);
                    }
                });
        }

        function displayChatHistory(messages) {
            const chatMessages = document.getElementById('chatMessages');
            let html = '<div class="chat-welcome"><i class="fas fa-comments"></i><h3>Tin nhắn của bạn</h3></div>';
            
            messages.forEach(msg => {
                const date = new Date(msg.created_at).toLocaleString('vi-VN');
                
                // Tin nhắn người dùng
                html += `
                    <div class="message-wrapper">
                        <div class="chat-message user-message">
                            <div class="message-content">${escapeHtml(msg.message)}</div>
                            ${msg.file_url ? generateFileAttachment(msg.file_url, msg.file_type) : ''}
                            <div class="message-time">${date}</div>
                            ${msg.status === 'pending' ? '<div class="message-status">Đang chờ phản hồi...</div>' : ''}
                        </div>
                    </div>
                `;
                
                // Phản hồi của admin
                if (msg.admin_reply) {
                    const replyDate = new Date(msg.replied_at).toLocaleString('vi-VN');
                    html += `
                        <div class="message-wrapper">
                            <div class="chat-message admin-message">
                                <div class="message-sender"><i class="fas fa-user-shield"></i> Admin</div>
                                <div class="message-content">${escapeHtml(msg.admin_reply)}</div>
                                <div class="message-time">${replyDate}</div>
                            </div>
                        </div>
                    `;
                }
            });
            
            chatMessages.innerHTML = html;
            
            // Scroll xuống cuối cùng
            setTimeout(() => {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 100);
        }

        function generateFileAttachment(fileUrl, fileType) {
            if (fileType === 'image') {
                return `
                    <div class="message-attachment">
                        <a href="${fileUrl}" target="_blank">
                            <img src="${fileUrl}" alt="Ảnh đính kèm" class="attachment-image">
                        </a>
                    </div>
                `;
            } else {
                return `
                    <div class="message-attachment">
                        <a href="${fileUrl}" target="_blank" class="attachment-file">
                            <i class="fas fa-file"></i>
                            <span>Xem file đính kèm</span>
                        </a>
                    </div>
                `;
            }
        }

        let selectedFile = null;

        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (!file) return;
            
            // Kiểm tra kích thước file (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('❌ File quá lớn! Vui lòng chọn file dưới 5MB.');
                event.target.value = '';
                return;
            }
            
            selectedFile = file;
            
            // Hiển thị preview
            const preview = document.getElementById('filePreview');
            const fileName = preview.querySelector('.file-name');
            const icon = preview.querySelector('i');
            
            fileName.textContent = file.name;
            
            // Đổi icon theo loại file
            if (file.type.startsWith('image/')) {
                icon.className = 'fas fa-image';
            } else if (file.type === 'application/pdf') {
                icon.className = 'fas fa-file-pdf';
            } else if (file.type.includes('word')) {
                icon.className = 'fas fa-file-word';
            } else if (file.type.includes('zip') || file.type.includes('rar')) {
                icon.className = 'fas fa-file-archive';
            } else {
                icon.className = 'fas fa-file';
            }
            
            preview.style.display = 'block';
        }

        function removeFile() {
            selectedFile = null;
            document.getElementById('chatFileInput').value = '';
            document.getElementById('filePreview').style.display = 'none';
        }

        async function sendSupportMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            
            if (!message && !selectedFile) {
                showToast('Vui lòng nhập tin nhắn hoặc đính kèm file!', 'warning');
                return;
            }
            
            // Disable button while sending
            const sendBtn = document.querySelector('.chat-send-btn');
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            try {
                let fileUrl = null;
                let fileType = null;
                
                // Upload file nếu có
                if (selectedFile) {
                    const formData = new FormData();
                    formData.append('file', selectedFile);
                    
                    const uploadResponse = await fetch('https://tedexe.shop/api/upload-chat-file.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const uploadData = await uploadResponse.json();
                    
                    if (uploadData.success) {
                        fileUrl = uploadData.file_url;
                        fileType = uploadData.file_type;
                    } else {
                        throw new Error(uploadData.message || 'Upload file thất bại');
                    }
                }
                
                // Gửi tin nhắn
                const response = await fetch('https://tedexe.shop/api/send-support-message.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ 
                        message: message || '(Đã gửi file đính kèm)',
                        file_url: fileUrl,
                        file_type: fileType
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    input.value = '';
                    removeFile();
                    loadChatHistory();
                    showToast('Tin nhắn đã gửi! Admin sẽ trả lời sớm nhất.', 'success');
                } else {
                    throw new Error(data.message || 'Không thể gửi tin nhắn');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Lỗi: ' + error.message, 'error');
            } finally {
                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Enter to send (Shift+Enter for new line)
        document.addEventListener('DOMContentLoaded', function() {
            const chatInput = document.getElementById('chatInput');
            if (chatInput) {
                chatInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        sendSupportMessage();
                    }
                });
            }
        });
    </script>
</body>
</html>


