// script.js
document.addEventListener('DOMContentLoaded', function() {
    let currentCategory = 'all';
    let currentSearch = '';
    let items = [];
    
    // DOM Elements
    const itemsGrid = document.getElementById('itemsGrid');
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');
    const categoryBtns = document.querySelectorAll('.category-btn');
    
    // Load items with animation
    function loadItems(category = 'all', search = '') {
        itemsGrid.style.opacity = '0.5';
        itemsGrid.innerHTML = `
            <div class="loading">
                <div class="loading-spinner"></div>
                <p>Memuat semua mod...</p>
            </div>
        `;
        
        let url = `api.php?action=get_items`;
        if (category !== 'all') {
            url += `&category=${category}`;
        }
        if (search) {
            url += `&search=${encodeURIComponent(search)}`;
        }
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    items = data.data;
                    displayItems(items);
                }
                itemsGrid.style.opacity = '1';
            })
            .catch(error => {
                console.error('Error:', error);
                itemsGrid.innerHTML = '<p style="text-align: center; grid-column: 1/-1; padding: 50px;">Error loading items 😢</p>';
                itemsGrid.style.opacity = '1';
            });
    }
    
    // Display items with staggered animation
    function displayItems(items) {
        if (items.length === 0) {
            itemsGrid.innerHTML = '<p style="text-align: center; grid-column: 1/-1; padding: 50px; font-size: 1.2em;">No items found 🤔</p>';
            return;
        }
        
        itemsGrid.innerHTML = items.map((item, index) => `
            <div class="item-card" style="animation-delay: ${index * 0.1}s" onclick="incrementView(${item.id})">
                ${item.is_popular ? '<span class="popular-badge">🔥 POPULAR</span>' : ''}
                <div class="item-image">
                    <img src="${item.image_url}" alt="${item.name}" loading="lazy">
                </div>
                <div class="item-info">
                    <h3>${item.name}</h3>
                    <span class="item-category">📁 ${item.category.toUpperCase()}</span>
                    <span class="view-count">👁️ ${item.views} views</span>
                    <a href="${item.download_url}" class="download-btn" target="_blank" onclick="event.stopPropagation()">Download</a>
                </div>
            </div>
        `).join('');
    }
    
    // Increment view count
    window.incrementView = function(id) {
        fetch(`api.php?action=increment_view&id=${id}`);
    };
    
    // Search with debounce
    let searchTimeout;
    searchInput.addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentSearch = e.target.value;
            loadItems(currentCategory, currentSearch);
        }, 500);
    });
    
    searchButton.addEventListener('click', function() {
        currentSearch = searchInput.value;
        loadItems(currentCategory, currentSearch);
    });
    
    searchInput.addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            currentSearch = this.value;
            loadItems(currentCategory, currentSearch);
        }
    });
    
    // Category click
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            categoryBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentCategory = this.dataset.category;
            loadItems(currentCategory, currentSearch);
            
            // Add click animation
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 200);
        });
    });
    
    // Load initial items
    loadItems();
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Parallax effect on scroll
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        document.body.style.backgroundPositionY = -(scrolled * 0.3) + 'px';
    });
    
    // Add floating animation to cards on hover
    const cards = document.querySelectorAll('.item-card');
    cards.forEach(card => {
        card.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const angleX = (y - centerY) / 20;
            const angleY = (centerX - x) / 20;
            
            this.style.transform = `perspective(1000px) rotateX(${angleX}deg) rotateY(${angleY}deg) translateY(-10px)`;
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateY(0)';
        });
    });
    
    // Dynamic year for footer
    const yearElement = document.getElementById('currentYear');
    if (yearElement) {
        yearElement.textContent = new Date().getFullYear();
    }
});