<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$pageTitle = 'My Orders - SaveMart';
include '../includes/header.php';

// Fetch orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Dashboard Sidebar -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 100px;">
                <div class="card-body text-center p-4">
                    <div class="d-inline-block p-4 rounded-circle mb-3" style="background-color: var(--sm-light);">
                        <i class="fas fa-user-circle fa-3x" style="color: var(--sm-red);"></i>
                    </div>
                    <h5 class="fw-bold mb-1" style="color: var(--sm-navy);"><?php echo $_SESSION['user_name']; ?></h5>
                    <p class="text-muted small mb-0">Premium Member</p>
                </div>
                <div class="list-group list-group-flush border-top">
                    <a href="account.php"
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center">
                        <i class="fas fa-user-edit me-3 text-muted"></i> My Profile
                    </a>
                    <a href="orders.php"
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center active"
                        style="background-color: #fff1f2; color: var(--sm-red); font-weight: bold;">
                        <i class="fas fa-shopping-bag me-3"></i> My Orders
                    </a>
                    <a href="wishlist.php"
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center">
                        <i class="fas fa-heart me-3 text-muted"></i> My Wishlist
                    </a>
                    <a href="../auth/logout.php"
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center text-danger">
                        <i class="fas fa-sign-out-alt me-3"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0" style="color: var(--sm-navy);">
                            <i class="fas fa-history text-danger me-2"></i> Purchase History
                        </h4>
                        <span class="badge rounded-pill px-3 py-2"
                            style="background-color: var(--sm-light); color: var(--sm-navy);"><?php echo count($orders); ?>
                            Orders Placed</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead style="background-color: var(--sm-light);">
                                <tr style="color: var(--sm-navy); font-size: 13px; text-transform: uppercase;">
                                    <th class="border-0 px-4 py-3">Order ID</th>
                                    <th class="border-0 py-3">Date</th>
                                    <th class="border-0 py-3">Amount</th>
                                    <th class="border-0 py-3">Status</th>
                                    <th class="border-0 text-end px-4 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($orders)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="py-4">
                                                <img src="https://img.icons8.com/dotty/80/null/box.png"
                                                    class="mb-3 opacity-25">
                                                <p class="text-muted fw-bold mb-4">You haven't placed any orders yet.</p>
                                                <a href="shop.php"
                                                    class="btn rounded-pill px-5 py-2 text-white fw-bold shadow-sm"
                                                    style="background-color: var(--sm-red); border: none;">Start
                                                    Shopping</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $order): ?>
                                        <tr class="border-bottom">
                                            <td class="px-4 py-4 fw-bold" style="color: var(--sm-navy);">
                                                #ORD-<?php echo $order['id']; ?></td>
                                            <td class="text-muted small">
                                                <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                                            </td>
                                            <td class="fw-bold" style="color: var(--sm-navy);">
                                                <?php echo number_format($order['total_amount'], 0); ?> Rs
                                            </td>
                                            <td>
                                                <?php
                                                $statusClass = 'bg-warning';
                                                if ($order['status'] == 'Completed' || $order['status'] == 'Delivered')
                                                    $statusClass = 'bg-success';
                                                if ($order['status'] == 'Cancelled')
                                                    $statusClass = 'bg-danger';
                                                if ($order['status'] == 'Processing')
                                                    $statusClass = 'bg-info text-white';
                                                ?>
                                                <span
                                                    class="badge <?php echo $statusClass; ?> px-3 py-2 rounded-pill small fw-normal">
                                                    <?php echo strtoupper($order['status']); ?>
                                                </span>
                                            </td>
                                            <td class="text-end px-4">
                                                <a href="order_detail.php?id=<?php echo $order['id']; ?>"
                                                    class="btn btn-outline-navy btn-sm rounded-pill px-4 fw-bold"
                                                    style="color: var(--sm-navy); border-color: var(--sm-navy);">View
                                                    Details</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-outline-navy:hover {
        background-color: var(--sm-navy);
        color: #fff !important;
    }
</style>

<?php include '../includes/footer.php'; ?>