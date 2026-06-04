<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

if (empty($_SESSION['cart'])) {
    redirect('shop.php');
}

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    redirect('login.php');
}

$pageTitle = 'Secure Checkout - SaveMart';
include '../includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        $total = getCartTotal();
        $discount = 0;
        if (isset($_SESSION['applied_coupon'])) {
            $discount = ($total * $_SESSION['applied_coupon']['discount']) / 100;
            $total -= $discount;
        }

        // Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, payment_method, shipping_address) VALUES (?, ?, 'Pending', ?, ?)");
        $address = cleanInput($_POST['address']) . ", " . cleanInput($_POST['city']) . ", " . cleanInput($_POST['postal_code']);
        $stmt->execute([$_SESSION['user_id'], $total, $_POST['payment'], $address]);
        $order_id = $pdo->lastInsertId();

        // Create Order Items
        $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $product_id => $item) {
            $item_stmt->execute([$order_id, $product_id, $item['quantity'], $item['price']]);
            // Reduce stock if function exists
            if (function_exists('reduceStock')) {
                reduceStock($pdo, $product_id, $item['quantity']);
            }
        }

        // Clear Cart
        $clear_stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $clear_stmt->execute([$_SESSION['user_id']]);
        $_SESSION['cart'] = [];
        unset($_SESSION['applied_coupon']);

        $pdo->commit();
        echo "<script>window.location.href='order_success.php?id=$order_id';</script>";
        exit;

    } catch (Exception $e) {
        if ($pdo->inTransaction())
            $pdo->rollBack();
        $error = "Failed to place order: " . $e->getMessage();
    }
}
?>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-5 pb-2 border-bottom">
                <div class="bg-navy p-3 rounded-4 me-3 d-flex align-items-center justify-content-center shadow-sm"
                    style="background-color: var(--sm-navy); width: 60px; height: 60px;">
                    <i class="fas fa-shield-alt text-white fa-xl"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0" style="color: var(--sm-navy);">Secure Checkout</h2>
                    <p class="text-muted small mb-0">Complete your information to place the order.</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger rounded-4 border-0 mb-4 p-4 shadow-sm"
                    style="background-color: #fef2f2; color: #991b1b;">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form id="checkoutForm" method="POST">
                <!-- Shipping Info -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4">
                    <h5 class="fw-bold mb-4 d-flex align-items-center gap-2" style="color: var(--sm-navy);">
                        <i class="fas fa-truck text-danger"></i> Shipping Information
                    </h5>
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted">Full Name</label>
                            <input type="text"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Street Address</label>
                            <input type="text" name="address"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                placeholder="House #, Street name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">City</label>
                            <input type="text" name="city"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                placeholder="e.g. Lahore" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Postal Code</label>
                            <input type="text" name="postal_code"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                placeholder="00000" required>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                    <h5 class="fw-bold mb-4 d-flex align-items-center gap-2" style="color: var(--sm-navy);">
                        <i class="fas fa-credit-card text-danger"></i> Payment Method
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="radio" class="btn-check" name="payment" value="Credit Card" id="pay-card"
                                checked>
                            <label class="btn btn-outline-light w-100 p-4 rounded-4 text-center border shadow-none"
                                for="pay-card">
                                <i class="fas fa-credit-card d-block mb-3 fa-2x"></i>
                                <span class="fw-bold d-block small">Credit Card</span>
                            </label>
                        </div>
                        <div class="col-md-4">
                            <input type="radio" class="btn-check" name="payment" value="PayPal" id="pay-paypal">
                            <label class="btn btn-outline-light w-100 p-4 rounded-4 text-center border shadow-none"
                                for="pay-paypal">
                                <i class="fab fa-paypal d-block mb-3 fa-2x"></i>
                                <span class="fw-bold d-block small">PayPal</span>
                            </label>
                        </div>
                        <div class="col-md-4">
                            <input type="radio" class="btn-check" name="payment" value="COD" id="pay-cod">
                            <label class="btn btn-outline-light w-100 p-4 rounded-4 text-center border shadow-none"
                                for="pay-cod">
                                <i class="fas fa-truck-loading d-block mb-3 fa-2x"></i>
                                <span class="fw-bold d-block small">Cash on Delivery</span>
                            </label>
                        </div>
                    </div>

                    <div id="cardDetails" class="mt-5 p-4 rounded-4 border-light bg-light">
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Card Number</label>
                                <div class="input-group bg-white rounded-pill border overflow-hidden">
                                    <span class="input-group-text bg-transparent border-0 ps-3"><i
                                            class="far fa-credit-card text-muted"></i></span>
                                    <input type="text" class="form-control border-0 shadow-none px-2 py-3"
                                        placeholder="0000 0000 0000 0000">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Expiry Date</label>
                                <input type="text"
                                    class="form-control rounded-pill border-light bg-white px-4 py-3 shadow-none"
                                    placeholder="MM/YY">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">CVV</label>
                                <input type="text"
                                    class="form-control rounded-pill border-light bg-white px-4 py-3 shadow-none"
                                    placeholder="***">
                            </div>
                        </div>
                    </div>

                    <div id="codMessage" class="mt-5 p-4 rounded-4 bg-light border-0 d-none text-center">
                        <p class="mb-0 text-muted"><i class="fas fa-info-circle me-2 text-danger"></i> Pay with cash
                            upon delivery. No upfront payment required.</p>
                    </div>
                </div>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top overflow-hidden" style="top: 100px;">
                <div class="position-absolute top-0 start-0 w-100 bg-navy py-1"
                    style="background-color: var(--sm-navy);"></div>
                <h5 class="fw-bold mb-4 mt-2" style="color: var(--sm-navy);">Order Summary</h5>
                <div class="mb-4 pe-2" style="max-height: 350px; overflow-y: auto;">
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?php echo $item['image']; ?>" class="rounded-3 me-3 border"
                                style="width: 50px; height: 50px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-0 small" style="color: var(--sm-navy);"><?php echo $item['name']; ?>
                                </h6>
                                <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                            </div>
                            <span class="fw-bold small"
                                style="color: var(--sm-navy);"><?php echo number_format($item['price'] * $item['quantity'], 0); ?>
                                Rs</span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <hr class="my-4 opacity-10">

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold" style="color: var(--sm-navy);"><?php echo number_format(getCartTotal(), 0); ?>
                        Rs</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping</span>
                    <span class="text-success fw-bold">Free</span>
                </div>

                <div class="d-flex justify-content-between mt-4 mb-4 pt-3 border-top">
                    <h5 class="fw-bold mb-0" style="color: var(--sm-navy);">Total Amount</h5>
                    <h4 class="fw-bold mb-0" style="color: var(--sm-red);">
                        <?php echo number_format(getCartTotal(), 0); ?> Rs</h4>
                </div>

                <button type="submit" form="checkoutForm"
                    class="btn btn-lg w-100 rounded-pill py-3 fw-bold text-white shadow-sm mb-3"
                    style="background-color: var(--sm-red); border: none;">
                    PLACE ORDER NOW
                </button>

                <p class="text-center text-muted xsmall mb-0 mt-3" style="font-size: 11px;">
                    <i class="fas fa-lock me-1"></i> Your transaction is secure with 256-bit encryption.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-check:checked+label {
        border-color: var(--sm-red) !important;
        background-color: #fff1f2 !important;
        color: var(--sm-red) !important;
        box-shadow: 0 5px 15px rgba(239, 35, 60, 0.1) !important;
    }

    .btn-outline-light {
        color: var(--sm-navy);
        border-color: #eee !important;
        background-color: #fff;
    }

    .btn-outline-light:hover {
        background-color: #f8f9fa;
        color: var(--sm-red);
    }

    .xsmall {
        font-size: 12px;
    }
</style>

<script>
    document.querySelectorAll('input[name="payment"]').forEach(radio => {
        radio.addEventListener('change', function () {
            const cardDetails = document.getElementById('cardDetails');
            const codMessage = document.getElementById('codMessage');
            if (this.value === 'Credit Card') {
                cardDetails.classList.remove('d-none');
                codMessage.classList.add('d-none');
            } else if (this.value === 'COD') {
                cardDetails.classList.add('d-none');
                codMessage.classList.remove('d-none');
            } else {
                cardDetails.classList.add('d-none');
                codMessage.classList.add('d-none');
            }
        });
    });
</script>

<?php include '../includes/footer.php'; ?>