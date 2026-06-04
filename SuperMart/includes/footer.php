<footer class="bg-white pt-5 pb-4 mt-5 border-top shadow-sm" style="background-color: #fff !important;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-4">
                    <img src="https://img.icons8.com/color/48/shopping-cart.png" alt="Logo" width="42" class="me-2">
                    <h5 class="fw-bold m-0" style="color: var(--sm-primary); letter-spacing: -0.5px;">
                        SuperMart<span>Online</span></h5>
                </div>
                <p class="text-muted small pr-lg-5">Your trusted partner for high-quality groceries, fresh products, and
                    daily essentials. Experience seamless shopping and lightning-fast delivery.</p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="btn btn-social rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px; background: #F3F4F6;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-social rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px; background: #F3F4F6;"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-social rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px; background: #F3F4F6;"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold mb-4" style="color: var(--sm-navy);">Company</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>index.php"
                            class="text-decoration-none text-muted small hover-primary">Home</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>pages/shop.php"
                            class="text-decoration-none text-muted small hover-primary">Shop</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted small hover-primary">About
                            Us</a>
                    </li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted small hover-primary">Contact</a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold mb-4" style="color: var(--sm-navy);">Support</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>pages/account.php"
                            class="text-decoration-none text-muted small hover-primary">My Account</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>pages/orders.php"
                            class="text-decoration-none text-muted small hover-primary">Orders Tracking</a></li>
                    <li class="mb-2"><a href="<?php echo BASE_URL; ?>pages/wishlist.php"
                            class="text-decoration-none text-muted small hover-primary">Wishlist</a></li>
                    <li class="mb-2"><a href="#" class="text-decoration-none text-muted small hover-primary">Help
                            Center</a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h6 class="fw-bold mb-4" style="color: var(--sm-navy);">Newsletter</h6>
                <p class="text-muted small mb-3">Subscribe to get special offers and once-in-a-lifetime deals.</p>
                <form class="newsletter-form d-flex gap-0 overflow-hidden"
                    style="border-radius: 50px; background: #F3F4F6; padding: 5px;">
                    <input type="email" class="form-control border-0 bg-transparent flex-grow-1 shadow-none"
                        placeholder="Enter email" style="font-size: 14px; padding-left: 20px;">
                    <button class="btn btn-primary rounded-pill px-4">Join</button>
                </form>
            </div>
        </div>
        <hr class="my-4 opacity-5">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-muted small mb-0">&copy; <?php echo date('Y'); ?> SuperMart Online. Designed for peak
                    performance.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <div class="d-flex justify-content-center justify-content-md-end gap-3 align-items-center opacity-75">
                    <img src="https://img.icons8.com/color/48/visa.png" height="24" alt="Visa">
                    <img src="https://img.icons8.com/color/48/mastercard.png" height="24" alt="Mastercard">
                    <img src="https://img.icons8.com/color/48/paypal.png" height="24" alt="Paypal">
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    .hover-primary:hover {
        color: var(--sm-primary) !important;
        transition: 0.3s;
        padding-left: 5px;
    }

    .btn-social {
        color: var(--sm-text);
        transition: all 0.3s ease;
    }

    .btn-social:hover {
        background: var(--sm-primary) !important;
        color: #fff !important;
        transform: translateY(-3px);
    }

    .opacity-5 {
        opacity: 0.05;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>