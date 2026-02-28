// index.php
<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZamLuxy Addon Center</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="glass">
        <nav style="display: flex; justify-content: space-between; align-items: center;">
            <div class="logo">⚡ ZamLuxy Addon Center</div>
            <div style="display: flex; gap: 30px;">
                <a href="#" style="color: white; text-decoration: none; font-weight: 500;">Home</a>
                <a href="#categories" style="color: white; text-decoration: none; font-weight: 500;">Categories</a>
                <a href="#popular" style="color: white; text-decoration: none; font-weight: 500;">Popular</a>
            </div>
        </nav>
    </header>
    
    <!-- Main Content -->
    <main>
        <!-- Search Section -->
        <section class="search-section">
            <div class="search-container glass">
                <h2 style="text-align: center; margin-bottom: 20px; font-size: 2em;">Temukan Konten Keren Disini! 🎮</h2>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Cari addon, texture pack, shader, skin, atau map...">
                    <button id="searchButton">Cari</button>
                </div>
            </div>
        </section>
        
        <!-- Categories -->
        <div id="categories" class="categories">
            <button class="category-btn active" data-category="all">Semua</button>
            <button class="category-btn" data-category="addon">Addons</button>
            <button class="category-btn" data-category="texture">Texture Packs</button>
            <button class="category-btn" data-category="shader">Shaders</button>
            <button class="category-btn" data-category="skin">Skins</button>
            <button class="category-btn" data-category="map">Maps</button>
        </div>
        
        <!-- Action Bar / Slide Bar -->
        <div class="action-bar glass">
            <div class="social-links">
                <a href="<?php echo $random_whatsapp; ?>" target="_blank" class="social-btn whatsapp">
                    <span>📱</span> Join Channel WhatsApp
                </a>
                <a href="<?php echo $random_donate; ?>" target="_blank" class="social-btn donate">
                    <span>💰</span> Donasi
                </a>
            </div>
            <div class="popular-stats">
                <span>⭐</span>
                <span>Addon Popular Hari Ini</span>
            </div>
        </div>
        
        <!-- Items Grid -->
        <div id="itemsGrid" class="items-grid">
            <!-- Items will be loaded here via JavaScript -->
        </div>
    </main>
    
    <!-- Footer -->
    <footer style="text-align: center; padding: 40px; margin-top: 50px;">
        <p>© <span id="currentYear"></span> ZamLuxy Addon Center By ZamLuxy</p>
    </footer>
    
    <!-- Hidden Admin Link -->
    <div class="admin-link">
        <a href="admin.php" title="Admin Panel">⚙️</a>
    </div>
    
    <script src="script.js"></script>
</body>
</html>