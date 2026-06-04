<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$pageTitle = 'My Wishlist - SaveMart';
include '../includes/header.php';

// Fetch wishlist items
$stmt = $pdo->prepare("SELECT w.*, p.name, p.price, p.image, p.slug FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$wishlistItems = $stmt->fetchAll();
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
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center">
                        <i class="fas fa-shopping-bag me-3 text-muted"></i> My Orders
                    </a>
                    <a href="wishlist.php"
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center active"
                        style="background-color: #fff1f2; color: var(--sm-red); font-weight: bold;">
                        <i class="fas fa-heart me-3"></i> My Wishlist
                    </a>
                    <a href="../auth/logout.php"
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center text-danger">
                        <i class="fas fa-sign-out-alt me-3"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Wishlist Content -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0" style="color: var(--sm-navy);">
                    <i class="fas fa-heart text-danger me-2"></i> My Wishlist
                </h4>
                <span class="badge rounded-pill px-3 py-2"
                    style="background-color: var(--sm-light); color: var(--sm-navy);"><?php echo count($wishlistItems); ?>
                    Items</span>
            </div>

            <div class="row g-4">
                <?php if (empty($wishlistItems)): ?>
                    <div class="col-12 text-center py-5">
                        <div class="bg-white rounded-4 p-5 shadow-sm border border-dashed">
                            <img src="https://img.icons8.com/dotty/80/null/like.png" class="mb-3 opacity-25">
                            <h5 class="text-muted fw-bold">Your wishlist is empty</h5>
                            <p class="text-muted small px-md-5 mb-4">You haven't added anything to your wishlist yet.
                                Explore our store and find something you love!</p>
                            <a href="shop.php" class="btn rounded-pill px-5 py-3 fw-bold text-white shadow-sm"
                                style="background-color: var(--sm-red); border: none;">Explore Shop</a>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($wishlistItems as $item): ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card-hover">
                                <div class="position-relative">
                                    <a href="product.php?slug=<?php echo $item['slug']; ?>">
                                        <img src="<?php echo $item['image']; ?>" class="card-img-top"
                                            alt="<?php echo $item['name']; ?>" style="height: 220px; object-fit: cover;">
                                    </a>
                                    <a href="wishlist_action.php?action=remove&id=<?php echo $item['id']; ?>"
                                        class="btn btn-white btn-sm position-absolute top-0 end-0 m-3 rounded-circle shadow-sm text-danger d-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px; background: rgba(255,255,255,0.9);">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </div>
                                <div class="card-body p-4 text-center">
                                    <h6 class="fw-bold mb-2"><a href="product.php?slug=<?php echo $item['slug']; ?>"
                                            class="text-decoration-none"
                                            style="color: var(--sm-navy);"><?php echo $item['name']; ?></a></h6>
                                    <p class="fw-bold fs-5 mb-4" style="color: var(--sm-red);">
                                        <?php echo number_format($item['price'], 0); ?> Rs</p>
                                    <button onclick="addToCart(<?php echo $item['product_id']; ?>)"
                                        class="btn w-100 rounded-pill py-2 fw-bold text-white shadow-sm"
                                        style="background-color: var(--sm-navy); border: none;">
                                        <i class="fas fa-cart-plus me-2"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .product-card-hover {
        transition: 0.3s;
    }

    .product-card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .border-dashed {
        border: 2px dashed #eee !important;
    }
</style>

<?php include '../includes/footer.php'; ?>