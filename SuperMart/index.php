<?php
include 'includes/header.php';
?>
<main>
    <div class="container py-4">
        <div class="row g-4">
            <!-- Left Sidebar: All Categories -->
            <div class="col-lg-3 d-none d-lg-block">
                <div class="bg-white border rounded-4 overflow-hidden shadow-sm h-100">
                    <div class="text-white p-3 fw-bold" style="background-color: var(--sm-red);">
                        <i class="fas fa-bars me-2"></i> All Categories
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="pages/shop.php?cat=new"
                            class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-bolt me-3" style="width: 20px; color: var(--sm-accent);"></i> New Arrivals</span>
                        </a>
                        <a href="pages/shop.php?cat=accessories"
                            class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-plug text-muted me-3" style="width: 20px;"></i> Accessories</span>
                            <i class="fas fa-chevron-right small text-muted"></i>
                        </a>
                        <a href="pages/shop.php?cat=fashion"
                            class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-tshirt text-muted me-3" style="width: 20px;"></i> Fashion &
                                Beauty</span>
                            <i class="fas fa-chevron-right small text-muted"></i>
                        </a>
                        <a href="pages/shop.php?cat=home"
                            class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-home text-muted me-3" style="width: 20px;"></i> Home &
                                Lifestyle</span>
                            <i class="fas fa-chevron-right small text-muted"></i>
                        </a>
                        <a href="pages/shop.php?cat=baby"
                            class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-baby text-muted me-3" style="width: 20px;"></i> Babys and Toys</span>
                            <i class="fas fa-chevron-right small text-muted"></i>
                        </a>
                        <a href="pages/shop.php?cat=men"
                            class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-male text-muted me-3" style="width: 20px;"></i> Men's Fashion</span>
                        </a>
                        <a href="pages/shop.php?cat=women"
                            class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-female text-muted me-3" style="width: 20px;"></i> Women's
                                Fashion</span>
                        </a>
                        <a href="pages/shop.php?cat=grocery"
                            class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-apple-alt text-muted me-3" style="width: 20px;"></i> Grocery</span>
                            <i class="fas fa-chevron-right small text-muted"></i>
                        </a>
                        <a href="pages/shop.php?cat=food"
                            class="list-group-item list-group-item-action py-3 border-0 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-utensils text-muted me-3" style="width: 20px;"></i> Hygienic
                                Food</span>
                        </a>
                    </div>
                </div>
            </div>

            <style>
                .list-group-item:hover {
                    background-color: #F0FDFA !important;
                    color: var(--sm-primary) !important;
                    padding-left: 1.5rem !important;
                    transition: all 0.3s ease;
                }
            </style>

            <!-- Right: Hero Slider -->
            <div class="col-lg-9">
                <div id="heroCarousel" class="carousel slide rounded-4 overflow-hidden shadow-sm h-100"
                    data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0"
                            class="active rounded-pill" style="width: 30px; height: 5px;"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" class="rounded-pill"
                            style="width: 15px; height: 5px;"></button>
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" class="rounded-pill"
                            style="width: 15px; height: 5px;"></button>
                    </div>
                    <div class="carousel-inner h-100">
                        <div class="carousel-item active h-100" style="min-height: 480px; background: linear-gradient(135deg, #F0FDFA 0%, #CCFBF1 100%);">
                            <div class="row h-100 align-items-center px-5">
                                <div class="col-md-7 text-center text-md-start">
                                    <h6 class="fw-bold mb-3 ls-wide" style="color: var(--sm-primary);">PREMIUM SELECTIONS</h6>
                                    <h1 class="display-4 fw-bold mb-4" style="line-height: 1.1; color: var(--sm-navy);">
                                        MODERN FASHION <br>UP TO <span style="color: var(--sm-accent);">30% OFF</span></h1>
                                    <a href="pages/shop.php?cat=fashion"
                                        class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow-lg">Explore Collection</a>
                                </div>
                                <div class="col-md-5 d-none d-md-block text-center">
                                    <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&q=80&w=800"
                                        class="img-fluid floating-img" alt="Fashion Item"
                                        style="max-height: 400px; filter: drop-shadow(0 20px 50px rgba(0,0,0,0.15));">
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item h-100" style="min-height: 480px; background: linear-gradient(135deg, #FFF7ED 0%, #FFEDD5 100%);">
                            <div class="row h-100 align-items-center px-5">
                                <div class="col-md-7 text-center text-md-start">
                                    <h6 class="fw-bold mb-3 ls-wide" style="color: var(--sm-accent);">FRESH & ORGANIC</h6>
                                    <h1 class="display-4 fw-bold mb-4" style="line-height: 1.1; color: var(--sm-navy);">
                                        GROCERY DEALS <br><span style="color: var(--sm-primary);">HEALTHY LIVING</span></h1>
                                    <a href="pages/shop.php?cat=grocery"
                                        class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow-lg">Shop Groceries</a>
                                </div>
                                <div class="col-md-5 d-none d-md-block text-center">
                                    <img src="https://images.unsplash.com/photo-1542831371-29b0f74f9713?auto=format&fit=crop&q=80&w=800"
                                        class="img-fluid floating-img" alt="Grocery"
                                        style="max-height: 400px; filter: drop-shadow(0 20px 50px rgba(0,0,0,0.15));">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Row -->
    <div class="container py-5">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="bg-white p-4 rounded-4 shadow-sm h-100 border-bottom border-4 border-primary-modern">
                    <i class="fas fa-truck fa-3x mb-3 text-primary-modern"></i>
                    <h6 class="fw-bold">Fast Delivery</h6>
                    <p class="text-muted small mb-0">Standard delivery in 3 days.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-white p-4 rounded-4 shadow-sm h-100 border-bottom border-4 border-primary-modern">
                    <i class="fas fa-shield-alt fa-3x mb-3 text-primary-modern"></i>
                    <h6 class="fw-bold">Secure Payment</h6>
                    <p class="text-muted small mb-0">100% secure payment gateway.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-white p-4 rounded-4 shadow-sm h-100 border-bottom border-4 border-primary-modern">
                    <i class="fas fa-headset fa-3x mb-3 text-primary-modern"></i>
                    <h6 class="fw-bold">24/7 Support</h6>
                    <p class="text-muted small mb-0">Dedicated support team.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-white p-4 rounded-4 shadow-sm h-100 border-bottom border-4 border-primary-modern">
                    <i class="fas fa-undo fa-3x mb-3 text-primary-modern"></i>
                    <h6 class="fw-bold">Easy Returns</h6>
                    <p class="text-muted small mb-0">7 days return policy.</p>
                </div>
            </div>
        </div>
    </div>

    <style>
        .border-primary-modern { border-color: var(--sm-primary) !important; }
        .text-primary-modern { color: var(--sm-primary) !important; }
    </style>

    <!-- Category Banners -->
    <div class="container py-2">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="position-relative rounded-4 overflow-hidden border shadow-sm category-banner"
                    style="height: 200px; background: #fff;">
                    <div class="p-4">
                        <h6 class="text-uppercase text-muted small fw-bold">Catch Big</h6>
                        <h4 class="fw-bold" style="color: var(--sm-navy);">Fresh Fruits</h4>
                        <a href="pages/shop.php?cat=grocery" class="btn btn-sm rounded-pill px-3 mt-2 text-white"
                            style="background-color: var(--sm-red);">Shop Now</a>
                    </div>
                    <img src="https://images.unsplash.com/photo-1610832958506-aa56368176cf?auto=format&fit=crop&q=80&w=400"
                        class="position-absolute bottom-0 end-0 m-3" style="height: 120px; object-fit: contain;"
                        alt="Fruits">
                </div>
            </div>
            <div class="col-md-4">
                <div class="position-relative rounded-4 overflow-hidden border shadow-sm category-banner"
                    style="height: 200px; background: #fff;">
                    <div class="p-4">
                        <h6 class="text-uppercase text-muted small fw-bold">Essential</h6>
                        <h4 class="fw-bold" style="color: var(--sm-navy);">Kitchen Care</h4>
                        <a href="pages/shop.php?cat=home" class="btn btn-sm rounded-pill px-3 mt-2 text-white"
                            style="background-color: var(--sm-red);">Shop Now</a>
                    </div>
                    <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?auto=format&fit=crop&q=80&w=400"
                        class="position-absolute bottom-0 end-0 m-3" style="height: 120px; object-fit: contain;"
                        alt="Kitchen">
                </div>
            </div>
            <div class="col-md-4">
                <div class="position-relative rounded-4 overflow-hidden border shadow-sm category-banner"
                    style="height: 200px; background: #fff;">
                    <div class="p-4">
                        <h6 class="text-uppercase text-muted small fw-bold">Premium</h6>
                        <h4 class="fw-bold" style="color: var(--sm-navy);">Hygienic Food</h4>
                        <a href="pages/shop.php?cat=food" class="btn btn-sm rounded-pill px-3 mt-2 text-white"
                            style="background-color: var(--sm-red);">Shop Now</a>
                    </div>
                    <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&q=80&w=400"
                        class="position-absolute bottom-0 end-0 m-3" style="height: 120px; object-fit: contain;"
                        alt="Food">
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><span class="border-start border-4 ps-3"
                    style="border-color: var(--sm-primary) !important;">Latest Arrivals</span></h4>
            <a href="pages/shop.php" class="btn btn-sm btn-outline-primary rounded-pill px-4">See All</a>
        </div>
        <div class="row g-4">
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 8");
                $products = $stmt->fetchAll();
                foreach ($products as $p): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card-modern">
                            <div class="position-relative overflow-hidden">
                                <a href="pages/product.php?slug=<?php echo $p['slug']; ?>">
                                    <img src="<?php echo $p['image']; ?>" class="card-img-top product-img" alt="<?php echo $p['name']; ?>"
                                        style="height: 250px; object-fit: cover;">
                                </a>
                                <div class="product-badge">New</div>
                                <div class="product-actions">
                                    <button onclick="addToCart(<?php echo $p['id']; ?>)" class="btn btn-primary rounded-pill w-100 mb-2">
                                        <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                    </button>
                                    <button class="btn btn-light rounded-circle shadow-sm">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-4 text-center">
                                <h6 class="fw-bold mb-2">
                                    <a href="pages/product.php?slug=<?php echo $p['slug']; ?>" class="text-decoration-none text-dark"><?php echo $p['name']; ?></a>
                                </h6>
                                <p class="fw-bold fs-5 mb-0" style="color: var(--sm-primary);">
                                    <?php echo number_format($p['price'], 0); ?> Rs
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach;
            } catch (PDOException $e) { } ?>
        </div>
    </div>

    <style>
        .product-card-modern {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: #fff;
        }
        .product-card-modern:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
        }
        .product-img {
            transition: transform 0.6s ease;
        }
        .product-card-modern:hover .product-img {
            transform: scale(1.1);
        }
        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--sm-accent);
            color: #fff;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .product-actions {
            position: absolute;
            bottom: -60px;
            left: 0;
            width: 100%;
            padding: 20px;
            background: rgba(255,255,255,0.9);
            transition: bottom 0.3s ease;
            backdrop-filter: blur(5px);
        }
        .product-card-modern:hover .product-actions {
            bottom: 0;
        }
    </style>
</main>

<style>
    .ls-wide {
        letter-spacing: 2px;
    }

    .text-navy {
        color: var(--sm-navy) !important;
    }

    .floating-img {
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0% {
            transform: translatey(0px);
        }

        50% {
            transform: translatey(-20px);
        }

        100% {
            transform: translatey(0px);
        }
    }

    .product-card-hover:hover .product-overlay {
        transform: translateY(0);
    }

    .product-card-hover {
        transition: 0.3s;
    }

    .product-card-hover:hover {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12) !important;
        transform: translateY(-5px);
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .translate-y-100 {
        transform: translateY(100%);
    }

    .category-banner {
        transition: var(--sm-transition);
    }

    .category-banner:hover {
        transform: scale(1.02);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }
</style>

<?php include 'includes/footer.php'; ?>