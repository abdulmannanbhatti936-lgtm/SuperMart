<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

$orderData = null;
$error = '';

if (isset($_GET['order_id'])) {
    $order_id = cleanInput($_GET['order_id']);
    // Fetch real order from DB
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([str_replace('ORD-', '', $order_id)]);
    $order = $stmt->fetch();

    if ($order) {
        // Fetch order items
        $item_stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $item_stmt->execute([$order['id']]);
        $items = $item_stmt->fetchAll();

        $orderData = [
            'id' => 'ORD-' . $order['id'],
            'status' => $order['status'],
            'date' => date('M d, Y', strtotime($order['created_at'])),
            'estimated_delivery' => date('M d, Y', strtotime($order['created_at'] . ' +3 days')),
            'items' => $items,
            'steps' => [
                ['title' => 'Order Placed', 'desc' => 'Your order has been received.', 'done' => true, 'time' => date('h:i A', strtotime($order['created_at']))],
                ['title' => 'Processing', 'desc' => 'We are preparing your items.', 'done' => ($order['status'] !== 'Pending'), 'time' => '---'],
                ['title' => 'In Transit', 'desc' => 'Your order is on the way.', 'done' => ($order['status'] === 'In Transit' || $order['status'] === 'Delivered'), 'time' => '---'],
                ['title' => 'Delivered', 'desc' => 'Order reached your destination.', 'done' => ($order['status'] === 'Delivered'), 'time' => '---']
            ]
        ];
    } else {
        $error = 'Order ID not found. Please check and try again.';
    }
}

$pageTitle = 'Track Your Order - SaveMart';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-5 overflow-hidden position-relative">
                <div class="position-absolute top-0 end-0 p-5 opacity-10 d-none d-md-block">
                    <i class="fas fa-truck fa-10x" style="transform: rotate(-15deg);"></i>
                </div>

                <div class="text-center mb-5 position-relative">
                    <div class="d-inline-flex align-items-center justify-content-center p-4 rounded-circle mb-3 shadow-sm"
                        style="background-color: var(--sm-light); width: 80px; height: 80px;">
                        <i class="fas fa-truck-moving text-danger fa-2x"></i>
                    </div>
                    <h2 class="fw-bold" style="color: var(--sm-navy);">Track Your Order</h2>
                    <p class="text-muted">Stay updated with your parcel's real-time progress.</p>
                </div>

                <form action="track_order.php" method="GET" class="mb-2 position-relative">
                    <div class="input-group bg-light rounded-pill p-1 border">
                        <input type="text" name="order_id"
                            class="form-control border-0 bg-transparent px-4 py-3 shadow-none"
                            placeholder="Order ID (e.g. ORD-1)" value="<?php echo $_GET['order_id'] ?? ''; ?>" required>
                        <button class="btn rounded-pill px-5 fw-bold text-white shadow-sm"
                            style="background-color: var(--sm-red); border: none;">TRACK NOW</button>
                    </div>
                </form>

                <?php if ($error): ?>
                    <div class="alert alert-danger border-0 rounded-4 mt-4 px-4 py-3 shadow-sm"
                        style="background-color: #fef2f2; color: #991b1b;">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($orderData): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 slide-up">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-5 pb-4 border-bottom">
                        <div class="mb-3 mb-md-0">
                            <h4 class="fw-bold mb-1" style="color: var(--sm-navy);">Order #<?php echo $orderData['id']; ?>
                            </h4>
                            <p class="text-muted small mb-0">Order Placed on <span
                                    class="fw-bold text-dark"><?php echo $orderData['date']; ?></span></p>
                        </div>
                        <div class="text-md-end">
                            <span class="badge px-4 py-2 rounded-pill fw-bold"
                                style="background-color: var(--sm-red); color: #fff;">
                                <?php echo strtoupper($orderData['status']); ?>
                            </span>
                            <p class="text-muted small mt-2 mb-0">Delivery Estimate: <span class="fw-bold"
                                    style="color: var(--sm-navy);"><?php echo $orderData['estimated_delivery']; ?></span>
                            </p>
                        </div>
                    </div>

                    <!-- Tracking Timeline -->
                    <div class="tracking-timeline position-relative ps-4 py-2">
                        <?php foreach ($orderData['steps'] as $index => $step): ?>
                            <div
                                class="timeline-item position-relative mb-5 <?php echo $step['done'] ? 'completed' : 'pending'; ?>">
                                <div class="timeline-dot position-absolute rounded-circle shadow-sm"
                                    style="width: 20px; height: 20px; left: -34px; top: 4px; z-index: 2; border: 4px solid #fff; background-color: <?php echo $step['done'] ? 'var(--sm-red)' : '#ddd'; ?>;">
                                </div>
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="fw-bold mb-1 <?php echo $step['done'] ? 'text-navy' : 'text-muted'; ?>"
                                            style="<?php echo $step['done'] ? 'color: var(--sm-navy);' : ''; ?>">
                                            <?php echo $step['title']; ?>
                                        </h6>
                                        <p class="small mb-0 text-muted"><?php echo $step['desc']; ?></p>
                                    </div>
                                    <span class="small fw-bold <?php echo $step['done'] ? 'text-danger' : 'text-muted'; ?>">
                                        <?php echo $step['time']; ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <!-- Line -->
                        <div class="position-absolute h-100 border-start border-2 opacity-10"
                            style="left: -25px; top: 10px; z-index: 1; border-color: var(--sm-navy) !important;"></div>
                    </div>

                    <div class="bg-light rounded-4 p-4 mt-4">
                        <h6 class="fw-bold text-navy mb-4 text-uppercase small letter-spacing-1">Package Contents</h6>
                        <div class="list-group list-group-flush bg-transparent">
                            <?php foreach ($orderData['items'] as $item): ?>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center py-3 bg-transparent px-0 border-light">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-white p-2 rounded-3 shadow-sm me-3">
                                            <i class="fas fa-box text-danger"></i>
                                        </div>
                                        <span class="fw-bold" style="color: var(--sm-navy);"><?php echo $item['name']; ?></span>
                                    </div>
                                    <span class="badge rounded-pill px-3 py-2 fw-bold"
                                        style="background-color: var(--sm-navy); color: #fff;">Qty:
                                        <?php echo $item['quantity']; ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .letter-spacing-1 {
        letter-spacing: 1px;
    }

    .slide-up {
        animation: slideUp 0.5s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<?php include '../includes/footer.php'; ?>