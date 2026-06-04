<?php
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

// SEO Meta Defaults
$meta_title = isset($meta_title) ? $meta_title : ($pageTitle ?? 'SaveMart - Quality You Trust');
$meta_description = isset($meta_description) ? $meta_description : 'SaveMart offers a wide variety of fresh groceries, fashion, electronics, and daily essentials with fast delivery.';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $meta_title; ?></title>
    <meta name="description" content="<?php echo $meta_description; ?>">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --sm-primary: #0E7C66;
            --sm-secondary: #2EC4B6;
            --sm-accent: #FF7A00;
            --sm-bg: #F7F9FB;
            --sm-text: #1F2937;
            --sm-white: #ffffff;
            --sm-navy: #1F2937;
            /* Updated to match text color for consistency */
            --sm-gray: #6B7280;
            --sm-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            --sm-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--sm-text);
            background-color: var(--sm-bg);
            overflow-x: hidden;
        }

        /* Top Bar */
        .top-bar {
            background-color: var(--sm-primary);
            padding: 10px 0;
            font-size: 13px;
            color: #fff;
        }

        .top-bar a {
            text-decoration: none;
            color: rgba(255, 255, 255, 0.9);
            margin-left: 20px;
            transition: var(--sm-transition);
        }

        .top-bar a:hover {
            color: #fff;
            opacity: 1;
        }

        /* Middle Header */
        .middle-header {
            padding: 15px 0;
            background-color: #fff;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .logo-box {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: var(--sm-primary);
            letter-spacing: -0.5px;
            margin: 0;
        }

        .logo-text span {
            color: var(--sm-secondary);
        }

        .search-container {
            max-width: 650px;
            width: 100%;
            margin: 0 auto;
            position: relative;
        }

        .search-box {
            display: flex;
            border: 1px solid #E5E7EB;
            border-radius: 50px;
            overflow: hidden;
            height: 50px;
            background: #fff;
            transition: var(--sm-transition);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .search-box:focus-within {
            box-shadow: 0 8px 25px rgba(14, 124, 102, 0.1);
            border-color: var(--sm-primary);
        }

        .category-select {
            border: none;
            padding: 0 20px;
            background: #F9FAFB;
            font-size: 14px;
            color: var(--sm-text);
            border-right: 1px solid #E5E7EB;
            outline: none;
            width: 150px;
            cursor: pointer;
        }

        .search-input {
            border: none;
            flex-grow: 1;
            padding: 0 20px;
            font-size: 14px;
            outline: none;
            color: var(--sm-text);
        }

        .search-btn {
            background-color: var(--sm-primary);
            color: #fff;
            border: none;
            width: 70px;
            font-size: 18px;
            cursor: pointer;
            transition: var(--sm-transition);
        }

        .search-btn:hover {
            background-color: var(--sm-secondary);
        }

        /* Suggestions List */
        .search-suggestions {
            position: absolute;
            top: 110%;
            left: 0;
            width: 100%;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            z-index: 1050;
            display: none;
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #F3F4F6;
        }

        .suggestion-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            text-decoration: none;
            color: var(--sm-text);
            border-bottom: 1px solid #F3F4F6;
            transition: var(--sm-transition);
        }

        .suggestion-item:last-child {
            border: none;
        }

        .suggestion-item:hover {
            background: #F0FDFA;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .action-item {
            position: relative;
            text-decoration: none;
            color: var(--sm-text);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            transition: var(--sm-transition);
        }

        .action-item:hover {
            color: var(--sm-primary);
            transform: translateY(-2px);
        }

        .action-icon {
            font-size: 20px;
            position: relative;
        }

        .item-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--sm-accent);
            color: #fff;
            font-size: 10px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .action-label {
            font-size: 11px;
            font-weight: 500;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #0E7C66, #2EC4B6);
            color: white !important;
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
            transition: 0.3s;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(14, 124, 102, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14, 124, 102, 0.3);
            background: linear-gradient(135deg, #2EC4B6, #0E7C66);
        }

        /* Bottom Nav */
        .bottom-nav {
            border-bottom: 1px solid #F3F4F6;
            background-color: #fff;
        }

        .dept-btn {
            background-color: var(--sm-primary);
            color: #fff;
            padding: 14px 25px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            border: none;
            font-size: 14px;
            border-radius: 0;
            transition: var(--sm-transition);
        }

        .dept-btn:hover {
            background-color: var(--sm-secondary);
        }

        .nav-links-box {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-left: 25px;
        }

        .nav-link-sm {
            text-decoration: none;
            color: var(--sm-text);
            font-weight: 500;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: var(--sm-transition);
            padding: 15px 0;
            position: relative;
        }

        .nav-link-sm::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--sm-primary);
            transition: var(--sm-transition);
        }

        .nav-link-sm:hover {
            color: var(--sm-primary);
        }

        .nav-link-sm:hover::after {
            width: 100%;
        }

        .nav-link-sm i {
            color: var(--sm-primary);
            font-size: 14px;
        }

        /* Dropdowns */
        .categories-menu {
            position: absolute;
            top: 100%;
            left: 0;
            width: 280px;
            background: #fff;
            border-radius: 0 0 16px 16px;
            z-index: 1000;
            display: none;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid #F3F4F6;
        }

        .categories-menu.active {
            display: block;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cat-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            text-decoration: none;
            color: var(--sm-text);
            font-size: 14px;
            border-bottom: 1px solid #F9FAFB;
            transition: 0.3s;
        }

        .cat-item:hover {
            background-color: #F0FDFA;
            color: var(--sm-primary);
            padding-left: 28px;
        }

        /* Generic UI Utilities */
        .card-modern {
            background: #fff;
            border-radius: 20px;
            border: none;
            box-shadow: var(--sm-shadow);
            transition: var(--sm-transition);
        }

        .card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body>
    <!-- Top Bar -->
    <div class="top-bar d-none d-md-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div><i class="fas fa-gift me-2"></i> Summer Sale: Get 20% Off on Fresh Groceries!</div>
                <div class="d-flex align-items-center">
                    <a href="<?php echo BASE_URL; ?>pages/track_order.php"><i class="fas fa-truck-moving me-2"></i>
                        Track Order</a>
                    <a href="<?php echo BASE_URL; ?>pages/shop.php"><i class="fas fa-shopping-bag me-2"></i> Shop</a>
                    <a href="<?php echo BASE_URL; ?>pages/account.php"><i class="fas fa-user-circle me-2"></i> My
                        Account</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Middle Header -->
    <header class="middle-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-6 col-lg-3">
                    <a href="<?php echo BASE_URL; ?>index.php" class="logo-box">
                        <img src="https://img.icons8.com/color/48/shopping-cart.png" alt="Logo" width="42">
                        <h1 class="logo-text">SaveMart<span>Online</span></h1>
                    </a>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="search-container">
                        <form action="<?php echo BASE_URL; ?>pages/shop.php" method="GET" class="search-box">
                            <select name="cat" class="category-select" style="outline: none;">
                                <option value="">Categories</option>
                                <option value="fashion">Fashion</option>
                                <option value="grocery">Grocery</option>
                                <option value="electronics">Electronics</option>
                            </select>
                            <input type="text" name="search" id="headerSearch" class="search-input"
                                placeholder="What are you looking for?" autocomplete="off">
                            <button type="submit" class="search-btn">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                        <div id="searchSuggestions" class="search-suggestions"></div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="header-actions justify-content-end">
                        <a href="<?php echo BASE_URL; ?>pages/wishlist.php" class="action-item">
                            <div class="action-icon">
                                <i class="far fa-heart"></i>
                                <span class="item-badge">0</span>
                            </div>
                            <span class="action-label d-none d-md-block">Wishlist</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>pages/cart.php" class="action-item">
                            <div class="action-icon">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="item-badge"><?php echo getCartCount(); ?></span>
                            </div>
                            <span class="action-label d-none d-md-block">Cart</span>
                        </a>
                        <div class="ms-md-3">
                            <div class="cart-info d-none d-md-block">
                                <small class="text-muted d-block" style="font-size: 10px; line-height: 1;">Total
                                    Price</small>
                                <span class="fw-bold"><?php echo number_format(getCartTotal(), 0); ?> Rs</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Bottom Nav -->
    <nav class="bottom-nav d-none d-lg-block">
        <div class="container">
            <div class="d-flex align-items-center">
                <div class="position-relative">
                    <button class="dept-btn" id="deptBtn">
                        <i class="fas fa-bars"></i> All Categories
                    </button>
                    <!-- Categories Dropdown -->
                    <div class="categories-menu shadow-lg" id="deptMenu">
                        <a href="<?php echo BASE_URL; ?>pages/shop.php?cat=new" class="cat-item"><i
                                class="fas fa-bolt me-3 text-warning"></i> New Arrivals</a>
                        <a href="<?php echo BASE_URL; ?>pages/shop.php?cat=accessories" class="cat-item"><i
                                class="fas fa-plug me-3"></i> Accessories <i class="fas fa-chevron-right small"></i></a>
                        <a href="<?php echo BASE_URL; ?>pages/shop.php?cat=fashion" class="cat-item"><i
                                class="fas fa-tshirt me-3"></i> Fashion & Beauty <i
                                class="fas fa-chevron-right small"></i></a>
                        <a href="<?php echo BASE_URL; ?>pages/shop.php?cat=home" class="cat-item"><i
                                class="fas fa-home me-3"></i> Home & Lifestyle <i
                                class="fas fa-chevron-right small"></i></a>
                        <a href="<?php echo BASE_URL; ?>pages/shop.php?cat=baby" class="cat-item"><i
                                class="fas fa-baby me-3"></i> Babys and Toys <i
                                class="fas fa-chevron-right small"></i></a>
                        <a href="<?php echo BASE_URL; ?>pages/shop.php?cat=grocery" class="cat-item"><i
                                class="fas fa-apple-alt me-3 text-success"></i> Grocery <i
                                class="fas fa-chevron-right small"></i></a>
                        <a href="<?php echo BASE_URL; ?>pages/shop.php?cat=food" class="cat-item"><i
                                class="fas fa-utensils me-3"></i> Hygienic Food</a>
                    </div>
                </div>
                <div class="nav-links-box">
                    <a href="<?php echo BASE_URL; ?>index.php" class="nav-link-sm"><i class="fas fa-home"></i> Home</a>
                    <a href="<?php echo BASE_URL; ?>pages/shop.php" class="nav-link-sm"><i
                            class="fas fa-shopping-bag"></i> Shop</a>
                    <a href="<?php echo BASE_URL; ?>pages/track_order.php" class="nav-link-sm"><i
                            class="fas fa-truck"></i> Track Order</a>
                    <a href="#" class="nav-link-sm"><i class="fas fa-download"></i> App</a>
                    <a href="#" class="nav-link-sm"><i class="fas fa-bullhorn"></i> Offers</a>
                </div>
                <div class="ms-auto">
                    <?php if (isLoggedIn()): ?>
                        <div class="dropdown">
                            <a href="#" class="nav-link-sm dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?php echo $_SESSION['user_name']; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                                <li><a class="dropdown-item py-2 px-4" href="<?php echo BASE_URL; ?>pages/account.php"><i
                                            class="fas fa-user me-2"></i> Profile</a></li>
                                <li><a class="dropdown-item py-2 px-4" href="<?php echo BASE_URL; ?>pages/orders.php"><i
                                            class="fas fa-box me-2"></i> My Orders</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item py-2 px-4 text-danger"
                                        href="<?php echo BASE_URL; ?>auth/logout.php"><i
                                            class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>pages/login.php" class="nav-link-sm"><i
                                class="fas fa-sign-in-alt"></i> Login/Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <script>
        // Toggle Department Menu
        const deptBtn = document.getElementById('deptBtn');
        const deptMenu = document.getElementById('deptMenu');

        if (deptBtn) {
            deptBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                deptMenu.classList.toggle('active');
            });
        }

        // Live Search
        const searchInput = document.getElementById('headerSearch');
        const suggestionsBox = document.getElementById('searchSuggestions');

        if (searchInput) {
            searchInput.addEventListener('input', async (e) => {
                const query = e.target.value.trim();
                if (query.length < 2) {
                    suggestionsBox.style.display = 'none';
                    return;
                }
                try {
                    const response = await fetch(`<?php echo BASE_URL; ?>api/search.php?q=${encodeURIComponent(query)}`);
                    const results = await response.json();
                    if (results.length > 0) {
                        suggestionsBox.innerHTML = results.map(item => `
                            <a href="<?php echo BASE_URL; ?>pages/product.php?slug=${item.slug}" class="suggestion-item">
                                <img src="${item.image}" class="rounded me-3" width="40" height="40" style="object-fit: cover;">
                                <div class="flex-grow-1">
                                    <div class="fw-bold small mb-1">${item.name}</div>
                                    <div class="text-danger small fw-bold">${parseFloat(item.price).toFixed(0)} Rs</div>
                                </div>
                                <i class="fas fa-chevron-right small text-muted"></i>
                            </a>
                        `).join('');
                        suggestionsBox.style.display = 'block';
                    } else {
                        suggestionsBox.style.display = 'none';
                    }
                } catch (err) { console.error('Search error:', err); }
            });
        }

        document.addEventListener('click', (e) => {
            if (deptMenu && !deptBtn.contains(e.target) && !deptMenu.contains(e.target)) {
                deptMenu.classList.remove('active');
            }
            if (suggestionsBox && !searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                suggestionsBox.style.display = 'none';
            }
        });

        // AJAX Add to Cart
        async function addToCart(productId, quantity = 1) {
            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('id', productId);
            formData.append('quantity', quantity);

            try {
                const response = await fetch('<?php echo BASE_URL; ?>api/cart.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                }
            } catch (error) { console.error('Cart Error:', error); }
        }

        // AJAX Toggle Wishlist
        async function toggleWishlist(productId, btnElement) {
            const formData = new FormData();
            formData.append('product_id', productId);

            try {
                const response = await fetch('<?php echo BASE_URL; ?>api/wishlist.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    const icon = btnElement.querySelector('i');
                    if (data.action === 'added') {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        btnElement.style.color = 'var(--sm-red)';
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        btnElement.style.color = '';
                    }
                } else {
                    if (data.message.includes('login')) {
                        window.location.href = '<?php echo BASE_URL; ?>pages/login.php';
                    } else {
                        alert(data.message);
                    }
                }
            } catch (error) { console.error('Wishlist Error:', error); }
        }
    </script>