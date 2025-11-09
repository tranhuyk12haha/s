

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Ted Exe - Shop Game Uy Tín</title>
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
.blog-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 30px 0;
}
.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    margin-top: 30px;
}
.blog-card {
    background: var(--card-bg);
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
}
.blog-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}
.blog-card-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    background: rgba(255, 255, 255, 0.05);
}
.blog-card-body {
    padding: 25px;
}
.blog-card-title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--text-color);
}
.blog-card-date {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin-bottom: 15px;
}
.blog-card-content {
    color: var(--text-secondary);
    line-height: 1.6;
}
@media (max-width: 768px) {
    .blog-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="blog-container">
    <h1 style="text-align: center; margin-bottom: 10px;">
        <i class="fas fa-blog"></i> Blog
    </h1>
    <p style="text-align: center; color: var(--text-secondary); margin-bottom: 40px;">
        Tin tức và bài viết mới nhất
    </p>
    
            <div class="blog-grid">
                            <div class="blog-card">
                                            <img src="https://tedexe.shop/assets/images/tedexene.gif" class="blog-card-image" alt="FIX LỖI BẢN PANEL TED EXE">
                                        
                    <div class="blog-card-body">
                        <h2 class="blog-card-title">FIX LỖI BẢN PANEL TED EXE</h2>
                        <div class="blog-card-date">
                            <i class="far fa-calendar"></i> 08/11/2025                        </div>
                                                    <div class="blog-card-content">
                                FIX LỖI BẬT Ted Exe.exe không lên và bật là nháy xong tắt<br />
AE HÃY TẢI LẠI FILE DƯỚI ĐÂY NHÉ<br />
https://www.mediafire.com/file/mgdu17add3qqndp/Ted+Exe.exe/file                            </div>
                                            </div>
                </div>
                    </div>
    </div>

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


