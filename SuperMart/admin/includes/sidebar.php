<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="d-flex align-items-center mb-5 px-3">
        <i data-lucide="shopping-bag" class="text-danger me-2"></i>
        <h4 class="fw-bold mb-0">Super <span class="text-danger">Admin</span></h4>
    </div>

    <style>
        .sidebar {
            background: #1a1a1a;
            min-height: 100vh;
            color: #fff;
            padding: 2rem 1rem;
            position: fixed;
            width: 260px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 0.8rem 1.2rem;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background: #e62e2e;
            color: #fff;
            box-shadow: 0 4px 15px rgba(230, 46, 46, 0.3);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>

    <nav class="nav flex-column">
        <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="index.php">
            <i data-lucide="layout-dashboard" class="me-3" size="18"></i> Dashboard
        </a>
        <a class="nav-link <?php echo $current_page == 'products.php' || $current_page == 'edit_product.php' ? 'active' : ''; ?>"
            href="products.php">
            <i data-lucide="package" class="me-3" size="18"></i> Products
        </a>
        <a class="nav-link <?php echo $current_page == 'categories.php' ? 'active' : ''; ?>" href="categories.php">
            <i data-lucide="list" class="me-3" size="18"></i> Categories
        </a>
        <a class="nav-link <?php echo $current_page == 'orders.php' ? 'active' : ''; ?>" href="orders.php">
            <i data-lucide="shopping-cart" class="me-3" size="18"></i> Orders
        </a>
        <a class="nav-link <?php echo $current_page == 'users.php' ? 'active' : ''; ?>" href="users.php">
            <i data-lucide="users" class="me-3" size="18"></i> Customers
        </a>
        <a class="nav-link <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
            <i data-lucide="bar-chart-2" class="me-3" size="18"></i> Reports
        </a>
        <hr class="my-4 border-secondary">
        <a class="nav-link text-danger" href="<?php echo BASE_URL; ?>pages/logout.php">
            <i data-lucide="log-out" class="me-3" size="18"></i> Logout
        </a>
    </nav>
</div>