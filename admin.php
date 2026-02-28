// admin.php
<?php
require_once 'config.php';

// Simple login check
$isLoggedIn = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if ($_POST['username'] === ADMIN_USERNAME && $_POST['password'] === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        $isLoggedIn = true;
    } else {
        $error = 'Username atau password salah!';
    }
}

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    $isLoggedIn = true;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - ZamLuxy Addon Center</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container {
            max-width: 900px;
            margin: 100px auto 50px;
            padding: 40px;
        }
        
        .admin-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .admin-form input,
        .admin-form select,
        .admin-form textarea {
            padding: 15px 20px;
            border-radius: 12px;
            border: 2px solid var(--light-glass);
            background: rgba(0, 0, 0, 0.3);
            color: white;
            font-size: 1em;
            transition: all 0.3s;
        }
        
        .admin-form input:focus,
        .admin-form select:focus {
            border-color: var(--primary-blue);
            outline: none;
            box-shadow: 0 0 20px rgba(0, 102, 255, 0.3);
        }
        
        .admin-form label {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            cursor: pointer;
        }
        
        .admin-form button {
            background: linear-gradient(45deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border: none;
            padding: 18px;
            border-radius: 12px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .admin-form button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 102, 255, 0.4);
        }
        
        .items-list {
            margin-top: 50px;
        }
        
        .admin-item {
            background: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid var(--light-glass);
            transition: all 0.3s;
            animation: slideIn 0.5s ease-out;
        }
        
        .admin-item:hover {
            border-color: var(--primary-blue);
            transform: translateX(5px);
        }
        
        .admin-item-info h4 {
            color: var(--primary-blue);
            margin-bottom: 5px;
        }
        
        .admin-item-info p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9em;
        }
        
        .delete-btn {
            background: linear-gradient(45deg, #ff4444, #ff6b6b);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .delete-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(255, 68, 68, 0.4);
        }
        
        .login-box {
            max-width: 450px;
            margin: 150px auto;
            padding: 40px;
        }
        
        .error-message {
            background: rgba(255, 68, 68, 0.2);
            border: 1px solid #ff4444;
            color: #ff4444;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success-message {
            background: rgba(0, 255, 0, 0.1);
            border: 1px solid #00ff00;
            color: #00ff00;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            animation: fadeOut 3s forwards;
        }
        
        @keyframes fadeOut {
            0% { opacity: 1; }
            70% { opacity: 1; }
            100% { opacity: 0; }
        }
        
        .stats-card {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-item {
            background: rgba(0, 102, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid var(--primary-blue);
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: var(--primary-blue);
        }
    </style>
</head>
<body>
    <header class="glass">
        <nav style="display: flex; justify-content: space-between; align-items: center;">
            <div class="logo">⚡ ZamLuxy Admin</div>
            <?php if ($isLoggedIn): ?>
            <a href="?logout=1" style="color: #ff4444; text-decoration: none; padding: 10px 20px; background: rgba(255,68,68,0.1); border-radius: 10px;">Logout</a>
            <?php endif; ?>
        </nav>
    </header>
    
    <?php if (!$isLoggedIn): ?>
        <!-- Login Form -->
        <div class="login-box glass">
            <h2 style="margin-bottom: 30px; color: var(--primary-blue); text-align: center;">Admin Login</h2>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="admin-form">
                <input type="text" name="username" placeholder="Username" required autofocus>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login ke Admin Panel</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px; color: rgba(255,255,255,0.5);">Hint: username: zamluxy | password: admin123</p>
        </div>
    <?php else: ?>
        <!-- Admin Panel -->
        <div class="admin-container glass">
            <h2 style="color: var(--primary-blue); margin-bottom: 30px;">✨ Tambah Item Baru</h2>
            
            <div id="message" style="display: none;"></div>
            
            <form id="addItemForm" class="admin-form">
                <input type="text" name="name" placeholder="Nama Item" required>
                
                <select name="category" required>
                    <option value="">Pilih Kategori</option>
                    <option value="addon">📦 Addon</option>
                    <option value="texture">🎨 Texture Pack</option>
                    <option value="shader">✨ Shader</option>
                    <option value="skin">👕 Skin</option>
                    <option value="map">🗺️ Map</option>
                </select>
                
                <input type="url" name="image_url" placeholder="URL Gambar" required>
                <input type="url" name="download_url" placeholder="URL Download" required>
                
                <label>
                    <input type="checkbox" name="is_popular"> ⭐ Tandai sebagai Popular
                </label>
                
                <button type="submit">➕ Tambah Item</button>
            </form>
            
            <!-- Stats -->
            <div class="stats-card" id="stats">
                <!-- Stats will be loaded here -->
            </div>
            
            <!-- Items List -->
            <div class="items-list">
                <h3 style="color: var(--primary-blue); margin: 30px 0 20px;">📋 Daftar Items</h3>
                <div id="itemsList">
                    <!-- Items will be loaded here -->
                </div>
            </div>
        </div>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                loadItemsForAdmin();
                loadStats();
                
                document.getElementById('addItemForm').addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    
                    fetch('api.php?action=add_item', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        const messageDiv = document.getElementById('message');
                        messageDiv.style.display = 'block';
                        
                        if (data.success) {
                            messageDiv.className = 'success-message';
                            messageDiv.textContent = '✅ Item berhasil ditambahkan!';
                            this.reset();
                            loadItemsForAdmin();
                            loadStats();
                        } else {
                            messageDiv.className = 'error-message';
                            messageDiv.textContent = '❌ Error: ' + data.message;
                        }
                        
                        setTimeout(() => {
                            messageDiv.style.display = 'none';
                        }, 3000);
                    });
                });
            });
            
            function loadStats() {
                fetch('api.php?action=get_items')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const total = data.data.length;
                            const popular = data.data.filter(item => item.is_popular).length;
                            const categories = {};
                            
                            data.data.forEach(item => {
                                categories[item.category] = (categories[item.category] || 0) + 1;
                            });
                            
                            const statsHtml = `
                                <div class="stat-item">
                                    <div class="stat-number">${total}</div>
                                    <div>Total Items</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">${popular}</div>
                                    <div>Popular Items</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">${Object.keys(categories).length}</div>
                                    <div>Categories</div>
                                </div>
                            `;
                            
                            document.getElementById('stats').innerHTML = statsHtml;
                        }
                    });
            }
            
            function loadItemsForAdmin() {
                fetch('api.php?action=get_items')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const list = document.getElementById('itemsList');
                            
                            if (data.data.length === 0) {
                                list.innerHTML = '<p style="text-align: center; padding: 30px;">Belum ada items 😢</p>';
                                return;
                            }
                            
                            list.innerHTML = data.data.map(item => `
                                <div class="admin-item">
                                    <div class="admin-item-info">
                                        <h4>${item.name} ${item.is_popular ? '⭐' : ''}</h4>
                                        <p>Kategori: ${item.category} | Views: ${item.views} | ID: ${item.id}</p>
                                    </div>
                                    <button class="delete-btn" onclick="deleteItem(${item.id})">Hapus</button>
                                </div>
                            `).join('');
                        }
                    });
            }
            
            function deleteItem(id) {
                if (confirm('Yakin ingin menghapus item ini?')) {
                    const formData = new FormData();
                    formData.append('id', id);
                    
                    fetch('api.php?action=delete_item', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            loadItemsForAdmin();
                            loadStats();
                            
                            const messageDiv = document.getElementById('message');
                            messageDiv.style.display = 'block';
                            messageDiv.className = 'success-message';
                            messageDiv.textContent = '✅ Item berhasil dihapus!';
                            
                            setTimeout(() => {
                                messageDiv.style.display = 'none';
                            }, 3000);
                        }
                    });
                }
            }
        </script>
    <?php endif; ?>
    
    <div class="admin-link">
        <a href="#" onclick="window.location.href='index.php'">🏠</a>
    </div>
</body>
</html>