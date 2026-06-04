<?php
$pageTitle = 'Sales Reports';
include 'includes/header.php';

// Fetch Sales Summary
try {
    $daily_stmt = $pdo->query("SELECT DATE(created_at) as date, SUM(total_amount) as total, COUNT(*) as orders FROM orders WHERE status != 'Cancelled' GROUP BY date ORDER BY date DESC LIMIT 30");
    $daily_sales = $daily_stmt->fetchAll();

    $category_stmt = $pdo->query("SELECT c.name, SUM(oi.price * oi.quantity) as revenue FROM order_items oi JOIN products p ON oi.product_id = p.id JOIN categories c ON p.category_id = c.id GROUP BY c.name ORDER BY revenue DESC");
    $category_revenue = $category_stmt->fetchAll();
} catch (PDOException $e) {
}
?>

<div class="main-content">
    <h2 class="fw-bold mb-5">Sales Reports</h2>

    <div class="row g-4 mb-5">
        <div class="col-lg-7">
            <div class="card p-4 h-100">
                <h5 class="fw-bold mb-4">Daily Sales (Last 30 Days)</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>Date</th>
                                <th>Orders</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daily_sales as $day): ?>
                                <tr>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($day['date'])); ?>
                                    </td>
                                    <td><span class="badge bg-light text-dark rounded-pill">
                                            <?php echo $day['orders']; ?>
                                        </span></td>
                                    <td class="fw-bold text-success">
                                        <?php echo number_format($day['total'], 2); ?> Rs
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card p-4 h-100">
                <h5 class="fw-bold mb-4">Revenue by Category</h5>
                <div class="list-group list-group-flush">
                    <?php foreach ($category_revenue as $cat): ?>
                        <div class="list-group-item px-0 py-3 border-0 d-flex justify-content-between align-items-center">
                            <span class="fw-bold small">
                                <?php echo $cat['name']; ?>
                            </span>
                            <span class="text-danger fw-bold">
                                <?php echo number_format($cat['revenue'], 2); ?> Rs
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>