<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

$pageTitle = 'Shopping Cart - SaveMart';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white py-4 px-4 border-bottom-0">
                    <h4 class="fw-bold mb-0" style="color: var(--sm-navy);">Shopping Cart</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead style="background-color: var(--sm-light);">
                                <tr
                                    style="color: var(--sm-navy); font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <th class="px-4 py-3 border-0">Product</th>
                                    <th class="py-3 border-0 text-center">Price</th>
                                    <th class="py-3 border-0 text-center">Quantity</th>
                                    <th class="py-3 border-0 text-center">Total</th>
                                    <th class="px-4 py-3 border-0 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $cartItems = $_SESSION['cart'] ?? [];
                                if (empty($cartItems)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <img src="https://img.icons8.com/dotty/80/null/shopping-cart.png"
                                                class="mb-3 opacity-25">
                                            <p class="text-muted mb-4 fs-5">Your cart is currently empty.</p>
                                            <a href="shop.php"
                                                class="btn rounded-pill px-5 py-3 fw-bold text-white shadow-sm"
                                                style="background-color: var(--sm-red); border: none;">Start Shopping</a>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($cartItems as $id => $item): ?>
                                        <tr class="border-bottom">
                                            <td class="px-4 py-4">
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo $item['image']; ?>" class="rounded-3 me-3"
                                                        style="width: 80px; height: 80px; object-fit: cover; border: 1px solid #eee;">
                                                    <div>
                                                        <h6 class="fw-bold mb-1"><a href="product.php?id=<?php echo $id; ?>"
                                                                class="text-decoration-none"
                                                                style="color: var(--sm-navy);"><?php echo $item['name']; ?></a>
                                                        </h6>
                                                        <small class="text-muted d-block mb-1">In Stock</small>
                                                        <span class="badge bg-light text-success fw-normal">Free Shipping</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center fw-bold" style="color: var(--sm-navy);">
                                                <?php echo number_format($item['price'], 0); ?> Rs</td>
                                            <td class="text-center">
                                                <div class="d-inline-flex align-items-center bg-light rounded-pill p-1">
                                                    <button
                                                        onclick="updateQty(<?php echo $id; ?>, <?php echo $item['quantity'] - 1; ?>)"
                                                        class="btn rounded-circle d-flex align-items-center justify-content-center p-0"
                                                        style="width: 32px; height: 32px; background: #fff; border: 1px solid #ddd; color: var(--sm-navy);"><i
                                                            class="fas fa-minus small"></i></button>
                                                    <span class="mx-3 fw-bold"
                                                        style="width: 20px;"><?php echo $item['quantity']; ?></span>
                                                    <button
                                                        onclick="updateQty(<?php echo $id; ?>, <?php echo $item['quantity'] + 1; ?>)"
                                                        class="btn rounded-circle d-flex align-items-center justify-content-center p-0"
                                                        style="width: 32px; height: 32px; background: #fff; border: 1px solid #ddd; color: var(--sm-navy);"><i
                                                            class="fas fa-plus small"></i></button>
                                                </div>
                                            </td>
                                            <td class="text-center fw-bold" style="color: var(--sm-red);">
                                                <?php echo number_format($item['price'] * $item['quantity'], 0); ?> Rs</td>
                                            <td class="px-4 text-end">
                                                <button onclick="removeItem(<?php echo $id; ?>)"
                                                    class="btn btn-outline-danger btn-sm rounded-circle shadow-none border-0"
                                                    style="width: 36px; height: 36px;">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php if (!empty($cartItems)): ?>
                <div class="d-flex justify-content-between align-items-center px-2">
                    <a href="shop.php" class="text-decoration-none fw-bold" style="color: var(--sm-navy);"><i
                            class="fas fa-arrow-left me-2"></i> Continue Shopping</a>
                    <button onclick="clearCart()" class="btn btn-link text-muted text-decoration-none small"><i
                            class="fas fa-times me-1"></i> Clear Cart</button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4" style="color: var(--sm-navy);">Order Summary</h5>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold" style="color: var(--sm-navy);"><?php echo number_format(getCartTotal(), 0); ?>
                        Rs</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Shipping</span>
                    <span class="text-success fw-bold">Free</span>
                </div>

                <hr class="my-4 opacity-10">

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Promo Code</label>
                    <div class="input-group">
                        <input type="text" id="couponCode" class="form-control border-light shadow-none bg-light"
                            placeholder="SAVE20" style="border-radius: 50px 0 0 50px;">
                        <button onclick="applyCoupon()" class="btn px-4 fw-bold"
                            style="background-color: var(--sm-navy); color: #fff; border-radius: 0 50px 50px 0;">Apply</button>
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <h5 class="fw-bold mb-0">Total</h5>
                    <h5 class="fw-bold mb-0" style="color: var(--sm-red); font-size: 1.5rem;">
                        <?php echo number_format(getCartTotal(), 0); ?> Rs</h5>
                </div>

                <a href="checkout.php"
                    class="btn btn-lg w-100 rounded-pill py-3 fw-bold text-white shadow-sm mb-3 <?php echo empty($cartItems) ? 'disabled' : ''; ?>"
                    style="background-color: var(--sm-red); border: none;">
                    Proceed to Checkout
                </a>

                <div class="text-center mt-4">
                    <div class="d-flex justify-content-center gap-3 align-items-center opacity-50 mb-2">
                        <img src="https://img.icons8.com/color/48/visa.png" height="24">
                        <img src="https://img.icons8.com/color/48/mastercard.png" height="24">
                        <img src="https://img.icons8.com/color/48/paypal.png" height="24">
                    </div>
                    <small class="text-muted">Secure Encrypted Payments</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    async function updateQty(id, qty) {
        if (qty < 1) return removeItem(id);
        const formData = new FormData();
        formData.append('action', 'update');
        formData.append('id', id);
        formData.append('quantity', qty);
        const res = await fetch('<?php echo BASE_URL; ?>api/cart.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) location.reload();
    }

    async function removeItem(id) {
        const formData = new FormData();
        formData.append('action', 'remove');
        formData.append('id', id);
        const res = await fetch('<?php echo BASE_URL; ?>api/cart.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) location.reload();
    }

    async function clearCart() {
        if (!confirm('Are you sure you want to clear your cart?')) return;
        window.location.href = 'cart.php?action=clear';
    }

    async function applyCoupon() {
        const code = document.getElementById('couponCode').value;
        if (!code) return;
        const formData = new FormData();
        formData.append('action', 'apply_coupon');
        formData.append('code', code);
        const res = await fetch('<?php echo BASE_URL; ?>api/cart.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message);
        }
    }
</script>

<?php include '../includes/footer.php'; ?>