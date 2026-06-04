<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

$order_id = $_GET['id'] ?? null;
if (!$order_id)
    redirect('shop.php');

$pageTitle = 'Order Success - SaveMart';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center py-5">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm rounded-5 overflow-hidden text-center p-5 position-relative">
                <!-- Decorative element -->
                <div class="position-absolute top-0 start-50 translate-middle-x"
                    style="width: 100%; height: 5px; background: linear-gradient(90deg, var(--sm-red), var(--sm-navy));">
                </div>

                <div class="mb-5 mt-4">
                    <div class="d-inline-flex align-items-center justify-content-center p-4 rounded-circle bg-light shadow-sm"
                        style="width: 100px; height: 100px;">
                        <i class="fas fa-check text-success fa-3x"></i>
                    </div>
                </div>

                <h1 class="fw-bold mb-3" style="color: var(--sm-navy);">Thank You For Your Order!</h1>
                <p class="text-muted lead mb-5">Your order <span class="fw-bold"
                        style="color: var(--sm-red);">#ORD-<?php echo $order_id; ?></span> has been successfully placed
                    and is now being processed.</p>

                <div class="row g-4 text-start mb-5">
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 h-100" style="background-color: var(--sm-light);">
                            <h6 class="fw-bold mb-3" style="color: var(--sm-navy);"><i
                                    class="fas fa-envelope-open-text me-2 text-danger"></i> Confirmation</h6>
                            <p class="small text-muted mb-0">We've sent a detailed confirmation email to your registered
                                address with all the order specifics.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 h-100" style="background-color: var(--sm-light);">
                            <h6 class="fw-bold mb-3" style="color: var(--sm-navy);"><i
                                    class="fas fa-shipping-fast me-2 text-danger"></i> Shipping</h6>
                            <p class="small text-muted mb-0">Our team is preparing your package. You'll receive another
                                update once your items are on the move.</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-md-row gap-3 justify-content-center mt-2">
                    <a href="shop.php"
                        class="btn btn-lg rounded-pill px-5 py-3 fw-bold text-white shadow-sm flex-grow-1"
                        style="background-color: var(--sm-red); border: none;">CONTINUE SHOPPING</a>
                    <a href="orders.php"
                        class="btn btn-lg btn-outline-navy rounded-pill px-5 py-3 fw-bold flex-grow-1 shadow-sm"
                        style="border: 2px solid var(--sm-navy); color: var(--sm-navy);">MY ORDERS</a>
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