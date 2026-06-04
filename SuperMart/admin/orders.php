<?php
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

// Enforce Admin Authentication
if (!isAdmin()) {
    redirect(BASE_URL . 'pages/login.php');
}

// Update Status
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    header("Location: orders.php?msg=Status Updated");
    exit();
}

$pageTitle = 'Manage Orders';
include 'includes/header.php';

// Fetch Orders
$stmt = $pdo->query("SELECT o.*, u.full_name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY
o.created_at DESC");
$orders = $stmt->fetchAll();
?>

<div class="main-content">
    <h2 class="fw-bold mb-5">Manage Orders</h2>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success rounded-pill px-4 small mb-4"><?php echo $_GET['msg']; ?></div>
    <?php endif; ?>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td class="fw-bold small">#ORD-<?php echo $o['id']; ?></td>
                            <td><span class="small fw-bold"><?php echo $o['user_name']; ?></span></td>
                            <td class="fw-bold text-danger"><?php echo number_format($o['total_amount'], 2); ?> Rs</td>
                            <td><span
                                    class="small badge bg-light text-muted rounded-pill"><?php echo $o['payment_method']; ?></span>
                            </td>
                            <td>
                                <span
                                    class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 small"><?php echo $o['status']; ?></span>
                            </td>
                            <td class="text-muted small"><?php echo date('M d, Y', strtotime($o['created_at'])); ?></td>
                            <td class="text-end">
                                <form action="" method="POST" class="d-inline-block">
                                    <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                    <div class="input-group input-group-sm">
                                        <select name="status" class="form-select rounded-start-pill border-0 bg-light">
                                            <option value="Pending" <?php echo $o['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Processing" <?php echo $o['status'] == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                            <option value="In Transit" <?php echo $o['status'] == 'In Transit' ? 'selected' : ''; ?>>In Transit</option>
                                            <option value="Delivered" <?php echo $o['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                        </select>
                                        <button type="submit" name="update_status"
                                            class="btn btn-danger rounded-end-pill px-3">Update</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No orders found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>