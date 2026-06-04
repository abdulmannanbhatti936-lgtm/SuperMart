<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect(BASE_URL . 'pages/login.php');
}

$order_id = $_GET['id'] ?? null;
if (!$order_id) {
    redirect('orders.php');
}

// Fetch order
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('orders.php');
}

// Fetch items
$item_stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$item_stmt->execute([$order['id']]);
$items = $item_stmt->fetchAll();

$pageTitle = 'Order Details #' . $order['id'] . ' - SaveMart';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <h3 class="fw-bold mb-0" style="color: var(--sm-navy);">Order Details</h3>
                <div class="d-flex gap-2">
                    <a href="track_order.php?order_id=ORD-<?php echo $order['id']; ?>"
                        class="btn btn-outline-danger rounded-pill px-4 fw-bold">
                        <i class="fas fa-truck-moving me-2"></i> Track Package
                    </a>
                    <a href="orders.php" class="btn btn-navy rounded-pill px-4 fw-bold text-white shadow-sm"
                        style="background-color: var(--sm-navy); border: none;">
                        <i class="fas fa-list me-2"></i> All Orders
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div class="card-header p-4 position-relative border-0" style="background-color: var(--sm-navy);">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <h5 class="fw-bold mb-1">Order #ORD-<?php echo $order['id']; ?></h5>
                            <p class="small mb-0 opacity-75">Placed on
                                <?php echo date('M d, Y | h:i A', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div>
                            <?php
                            $statusClass = 'bg-warning text-dark';
                            if ($order['status'] == 'Completed' || $order['status'] == 'Delivered')
                                $statusClass = 'bg-success text-white';
                            if ($order['status'] == 'Cancelled')
                                $statusClass = 'bg-danger text-white';
                            if ($order['status'] == 'Processing')
                                $statusClass = 'bg-info text-white';
                            ?>
                            <span class="badge <?php echo $statusClass; ?> px-4 py-2 rounded-pill fw-bold">
                                <?php echo strtoupper($order['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4 p-md-5">
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 h-100" style="background-color: var(--sm-light);">
                                <h6 class="fw-bold text-navy text-uppercase small mb-3 letter-spacing-1"
                                    style="color: var(--sm-navy);">Shipping Address</h6>
                                <p class="text-muted mb-0 small lh-base">
                                    <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                    <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 h-100" style="background-color: var(--sm-light);">
                                <h6 class="fw-bold text-navy text-uppercase small mb-3 letter-spacing-1"
                                    style="color: var(--sm-navy);">Payment Information</h6>
                                <div class="mb-2">
                                    <span class="small text-muted">Method:</span>
                                    <span class="small fw-bold ms-1"
                                        style="color: var(--sm-navy);"><?php echo $order['payment_method']; ?></span>
                                </div>
                                <div>
                                    <span class="small text-muted">Amount:</span>
                                    <span class="small fw-bold ms-1"
                                        style="color: var(--sm-red);"><?php echo number_format($order['total_amount'], 0); ?>
                                        Rs</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-navy text-uppercase small mb-4 letter-spacing-1"
                        style="color: var(--sm-navy);">Order Items</h6>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="bg-light">
                                <tr style="font-size: 13px; text-transform: uppercase;">
                                    <th class="border-0 px-4 py-3">Product</th>
                                    <th class="border-0 text-center py-3">Price</th>
                                    <th class="border-0 text-center py-3">Qty</th>
                                    <th class="border-0 text-end px-4 py-3">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr class="border-bottom">
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $item['image']; ?>"
                                                    class="rounded-3 me-3 border shadow-sm"
                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                                <div>
                                                    <h6 class="fw-bold mb-0 small" style="color: var(--sm-navy);">
                                                        <?php echo $item['name']; ?></h6>
                                                    <small class="text-muted">High Quality</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center small"><?php echo number_format($item['price'], 0); ?> Rs
                                        </td>
                                        <td class="text-center small fw-bold">x<?php echo $item['quantity']; ?></td>
                                        <td class="text-end fw-bold px-4" style="color: var(--sm-navy);">
                                            <?php echo number_format($item['price'] * $item['quantity'], 0); ?> Rs
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <div class="text-end bg-light p-4 rounded-4" style="min-width: 250px;">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Subtotal:</span>
                                <span class="fw-bold small"><?php echo number_format($order['total_amount'], 0); ?>
                                    Rs</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Shipping:</span>
                                <span class="text-success fw-bold small">Free</span>
                            </div>
                            <hr class="opacity-10">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold" style="color: var(--sm-navy);">Total Amount:</span>
                                <span class="fw-bold fs-4"
                                    style="color: var(--sm-red);"><?php echo number_format($order['total_amount'], 0); ?>
                                    Rs</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <button onclick="window.print()" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                    <i class="fas fa-print me-2"></i> Print Order Receipt
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .letter-spacing-1 {
        letter-spacing: 1px;
    }
</style>

<?php include '../includes/footer.php'; ?>