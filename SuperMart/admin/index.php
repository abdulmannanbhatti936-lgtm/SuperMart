<?php
$pageTitle = 'Dashboard Overview';
include 'includes/header.php';

// Fetch Real Stats
try {
    $sales_stmt = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status != 'Cancelled'");
    $total_sales = $sales_stmt->fetchColumn() ?: 0;

    $orders_stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $total_orders = $orders_stmt->fetchColumn() ?: 0;

    $products_stmt = $pdo->query("SELECT COUNT(*) FROM products");
    $total_products = $products_stmt->fetchColumn() ?: 0;

    $users_stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'");
    $total_users = $users_stmt->fetchColumn() ?: 0;

    // Fetch Low Stock Products
    $low_stock_stmt = $pdo->query("SELECT * FROM products WHERE stock < 10 ORDER BY stock ASC LIMIT 5");
    $low_stock_items = $low_stock_stmt->fetchAll();

    // Fetch Monthly Sales Data
    $monthly_stmt = $pdo->query("SELECT DATE_FORMAT(created_at, '%b') as month, SUM(total_amount) as total FROM orders WHERE status != 'Cancelled' GROUP BY month ORDER BY created_at ASC LIMIT 6");
    $monthly_data = $monthly_stmt->fetchAll();

    $recent_orders_stmt = $pdo->query("SELECT o.*, u.full_name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 5");
    $recent_orders = $recent_orders_stmt->fetchAll();
} catch (PDOException $e) {
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold">Dashboard Overview</h2>
        <div class="d-flex align-items-center">
            <span class="me-3 text-muted"><?php echo $_SESSION['user_name']; ?></span>
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name']); ?>&background=e62e2e&color=fff"
                class="rounded-circle" width="40">
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card p-4 h-100 border-start border-danger border-5">
                <div class="d-flex justify-content-between mb-3">
                    <div class="stat-icon bg-danger-subtle"><i data-lucide="dollar-sign" class="text-danger"></i></div>
                </div>
                <h3 class="fw-bold mb-1"><?php echo number_format($total_sales, 2); ?> Rs</h3>
                <p class="text-muted small mb-0">Total Sales</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 h-100 border-start border-primary border-5">
                <div class="d-flex justify-content-between mb-3">
                    <div class="stat-icon bg-primary-subtle"><i data-lucide="shopping-cart" class="text-primary"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-1"><?php echo $total_orders; ?></h3>
                <p class="text-muted small mb-0">Total Orders</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 h-100 border-start border-success border-5">
                <div class="d-flex justify-content-between mb-3">
                    <div class="stat-icon bg-success-subtle"><i data-lucide="package" class="text-success"></i></div>
                </div>
                <h3 class="fw-bold mb-1"><?php echo $total_products; ?></h3>
                <p class="text-muted small mb-0">Total Products</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 h-100 border-start border-info border-5">
                <div class="d-flex justify-content-between mb-3">
                    <div class="stat-icon bg-info-subtle"><i data-lucide="users" class="text-info"></i></div>
                </div>
                <h3 class="fw-bold mb-1"><?php echo $total_users; ?></h3>
                <p class="text-muted small mb-0">Total Users</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card p-4">
                <h5 class="fw-bold mb-4">Monthly Sales Overview</h5>
                <canvas id="salesChart" height="150"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4 bg-white">
                <h5 class="fw-bold mb-4 text-danger"><i data-lucide="alert-triangle" class="me-2"></i> Low Stock Alert
                </h5>
                <div class="list-group list-group-flush">
                    <?php if (empty($low_stock_items)): ?>
                        <div class="text-muted small py-3">All products have sufficient stock.</div>
                    <?php endif; ?>
                    <?php foreach ($low_stock_items as $item): ?>
                        <div class="list-group-item px-0 py-3 border-0 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 small fw-bold"><?php echo $item['name']; ?></h6>
                                <span class="text-muted small">ID: #PRO-<?php echo $item['id']; ?></span>
                            </div>
                            <span class="badge bg-danger-subtle text-danger rounded-pill"><?php echo $item['stock']; ?>
                                left</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="products.php" class="btn btn-sm btn-outline-danger rounded-pill mt-3 w-100">Restock Now</a>
            </div>
        </div>
    </div>

    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Recent Orders</h5>
            <a href="orders.php" class="btn btn-sm btn-light rounded-pill px-3">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $ro): ?>
                        <tr>
                            <td class="small fw-bold">#ORD-<?php echo $ro['id']; ?></td>
                            <td class="fw-bold"><?php echo $ro['user_name']; ?></td>
                            <td class="small"><?php echo date('M d, Y', strtotime($ro['created_at'])); ?></td>
                            <td class="fw-bold text-danger"><?php echo number_format($ro['total_amount'], 2); ?> Rs</td>
                            <td>
                                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill small">
                                    <?php echo $ro['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: [<?php echo "'" . implode("','", array_column($monthly_data, 'month')) . "'"; ?>],
                datasets: [{
                    label: 'Sales (Rs)',
                    data: [<?php echo implode(',', array_column($monthly_data, 'total')); ?>],
                    borderColor: '#e62e2e',
                    backgroundColor: 'rgba(230, 46, 46, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>