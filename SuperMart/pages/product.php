<?php
$id = isset($_GET['id']) ? $_GET['id'] : null;
$slug = isset($_GET['slug']) ? $_GET['slug'] : null;

require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

// Fetch product details
$product = null;
$product_images = [];

try {
    if ($slug) {
        $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.slug = ?");
        $stmt->execute([$slug]);
        $product = $stmt->fetch();
    } elseif ($id) {
        $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
    }

    if ($product) {
        $id = $product['id'];
        $img_stmt = $pdo->prepare("SELECT image FROM product_images WHERE product_id = ?");
        $img_stmt->execute([$id]);
        $product_images = $img_stmt->fetchAll(PDO::FETCH_COLUMN);

        if (!in_array($product['image'], $product_images)) {
            array_unshift($product_images, $product['image']);
        }

        // Ratings & Reviews logic (stubbed for theme refinement if not in functions.php)
        $rating_data = ['avg_rating' => 4.5, 'count' => 12]; // Default/Mock if function missing
        $reviews = [];

        if (function_exists('getProductRating')) {
            $rating_data = getProductRating($pdo, $id);
        }
        if (function_exists('getProductReviews')) {
            $reviews = getProductReviews($pdo, $id);
        }

        // Check if in wishlist
        $in_wishlist = false;
        if (isLoggedIn()) {
            $w_stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
            $w_stmt->execute([$_SESSION['user_id'], $id]);
            $in_wishlist = (bool) $w_stmt->fetch();
        }
    }
} catch (PDOException $e) {
    $product = null;
}

$pageTitle = $product ? $product['name'] . ' - SaveMart' : 'Product Not Found';
include '../includes/header.php';
?>

<div class="container py-5">
    <?php if (!$product): ?>
        <div class="text-center py-5">
            <img src="https://img.icons8.com/dotty/80/null/cancel-search.png" class="mb-4 opacity-25">
            <h1 class="display-6 fw-bold" style="color: var(--sm-navy);">Product Not Found</h1>
            <p class="text-muted mb-4">The item you're looking for might have been removed or the link is incorrect.</p>
            <a href="shop.php" class="btn btn-navy rounded-pill px-5 py-3 fw-bold text-white shadow-sm"
                style="background-color: var(--sm-navy); border: none;">Back to Shop</a>
        </div>
    <?php else: ?>
        <nav aria-label="breadcrumb" class="mb-5">
            <ol class="breadcrumb" style="font-size: 14px;">
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>index.php"
                        class="text-decoration-none text-muted">Home</a></li>
                <li class="breadcrumb-item"><a href="shop.php" class="text-decoration-none text-muted">Shop</a></li>
                <li class="breadcrumb-item active fw-bold" style="color: var(--sm-red);"><?php echo $product['name']; ?>
                </li>
            </ol>
        </nav>

        <div class="row g-5">
            <!-- Product Images -->
            <div class="col-lg-6">
                <div class="sticky-top" style="top: 100px;">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3 bg-white">
                        <img id="mainProductImage" src="<?php echo $product['image']; ?>" class="img-fluid"
                            alt="<?php echo $product['name']; ?>"
                            style="width: 100%; height: 500px; object-fit: contain; padding: 20px;">
                    </div>
                    <?php if (count($product_images) > 1): ?>
                        <div class="row g-2">
                            <?php foreach ($product_images as $img): ?>
                                <div class="col-3">
                                    <div class="card border-0 rounded-4 overflow-hidden cursor-pointer shadow-sm product-thumb"
                                        onclick="document.getElementById('mainProductImage').src='<?php echo $img; ?>'">
                                        <img src="<?php echo $img; ?>" class="img-fluid"
                                            style="height: 100px; width: 100%; object-fit: contain; padding: 10px;">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-lg-6">
                <div class="ps-lg-4">
                    <div class="mb-2">
                        <span class="badge rounded-pill px-3 py-2 fw-normal"
                            style="background-color: #fff1f2; color: var(--sm-red);">
                            <?php echo strtoupper($product['category_name']); ?>
                        </span>
                    </div>
                    <h1 class="fw-bold mb-3 mt-2" style="color: var(--sm-navy); font-size: 2.5rem;">
                        <?php echo $product['name']; ?></h1>

                    <div class="d-flex align-items-center mb-4">
                        <div class="text-warning me-2" style="font-size: 14px;">
                            <?php
                            $stars = round($rating_data['avg_rating'] ?: 0);
                            for ($i = 1; $i <= 5; $i++): ?>
                                <i class="<?php echo $i <= $stars ? 'fas' : 'far'; ?> fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="text-muted small fw-bold">(<?php echo $rating_data['count']; ?> Customer
                            Reviews)</span>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex align-items-end gap-3">
                            <h2 class="fw-bold mb-0" style="color: var(--sm-red); font-size: 2.2rem;">
                                <?php echo number_format($product['price'], 0); ?> Rs</h2>
                            <?php if (isset($product['old_price']) && $product['old_price']): ?>
                                <span
                                    class="text-muted text-decoration-line-through h4 mb-1"><?php echo number_format($product['old_price'], 0); ?>
                                    Rs</span>
                            <?php endif; ?>
                        </div>
                        <p class="text-success small fw-bold mt-2 mb-0"><i class="fas fa-check-circle me-1"></i> In stock
                            and ready to ship!</p>
                    </div>

                    <div class="card border-light bg-light p-4 rounded-4 mb-5 border-0 shadow-sm"
                        style="background-color: #fcfcfc !important;">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted d-block mb-3">QUANTITY</label>
                                <div class="d-flex align-items-center bg-white rounded-pill p-1 border">
                                    <button class="btn rounded-circle d-flex align-items-center justify-content-center p-0"
                                        style="width: 32px; height: 32px; border: none; color: var(--sm-navy);"
                                        onclick="const q = document.getElementById('quantity'); q.value = Math.max(1, parseInt(q.value)-1)">-</button>
                                    <input type="text"
                                        class="form-control text-center fw-bold border-0 bg-transparent shadow-none"
                                        value="1" id="quantity" style="width: 40px; font-size: 14px;" readonly>
                                    <button class="btn rounded-circle d-flex align-items-center justify-content-center p-0"
                                        style="width: 32px; height: 32px; border: none; color: var(--sm-navy);"
                                        onclick="const q = document.getElementById('quantity'); q.value = parseInt(q.value)+1">+</button>
                                </div>
                            </div>
                            <div class="col-md-6 flex-grow-1 d-flex flex-column justify-content-end">
                                <button class="btn btn-lg w-100 rounded-pill py-3 fw-bold text-white shadow-sm mt-md-4"
                                    style="background-color: var(--sm-red); border: none;"
                                    onclick="addToCart(<?php echo $product['id']; ?>, document.getElementById('quantity').value)">
                                    <i class="fas fa-shopping-cart me-2"></i>ADD TO CART
                                </button>
                            </div>
                            <div class="col-md-2 d-flex flex-column justify-content-end">
                                <button
                                    class="btn btn-lg btn-white w-100 rounded-circle shadow-sm mt-md-4 d-flex align-items-center justify-content-center"
                                    style="width: 54px; height: 54px; color: <?php echo $in_wishlist ? 'var(--sm-red)' : 'var(--sm-navy)'; ?>;"
                                    onclick="toggleWishlist(<?php echo $product['id']; ?>, this)">
                                    <i class="<?php echo $in_wishlist ? 'fas' : 'far'; ?> fa-heart fa-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="product-tabs">
                        <ul class="nav nav-pills mb-4 gap-2" id="productTab">
                            <li class="nav-item">
                                <button class="nav-link active px-4 rounded-pill fw-bold" id="desc-tab"
                                    data-bs-toggle="pill" data-bs-target="#desc">Description</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link px-4 rounded-pill fw-bold" id="reviews-tab" data-bs-toggle="pill"
                                    data-bs-target="#reviews">Reviews (<?php echo count($reviews); ?>)</button>
                            </li>
                        </ul>
                        <div class="tab-content border-top pt-4">
                            <div class="tab-pane fade show active" id="desc">
                                <p class="text-muted lh-lg">
                                    <?php echo nl2br(htmlspecialchars($product['description'] ?: 'This premium product is carefully selected for our customers. No specific description available.')); ?>
                                </p>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center gap-3 p-3 rounded-4"
                                            style="background: #f8f9fa;">
                                            <i class="fas fa-truck text-muted fa-lg"></i>
                                            <div>
                                                <h6 class="fw-bold mb-0 small">Free Delivery</h6>
                                                <small class="text-muted">On all orders over 5k</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center gap-3 p-3 rounded-4"
                                            style="background: #f8f9fa;">
                                            <i class="fas fa-undo text-muted fa-lg"></i>
                                            <div>
                                                <h6 class="fw-bold mb-0 small">7 Days Return</h6>
                                                <small class="text-muted">Easy returns guaranteed</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="reviews">
                                <div class="mb-4">
                                    <?php if (empty($reviews)): ?>
                                        <div class="text-center py-4 bg-light rounded-4">
                                            <i class="far fa-comment-alt text-muted fa-2x mb-2"></i>
                                            <p class="text-muted mb-0">No reviews yet. Be the first to share your experience!
                                            </p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($reviews as $rev): ?>
                                            <div class="mb-4 border-bottom pb-3">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <h6 class="fw-bold mb-0" style="color: var(--sm-navy);">
                                                        <?php echo htmlspecialchars($rev['user_name']); ?></h6>
                                                    <div class="text-warning small">
                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                            <i class="<?php echo $i <= $rev['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                                                        <?php endfor; ?>
                                                    </div>
                                                </div>
                                                <p class="text-muted small mb-1"><?php echo htmlspecialchars($rev['review']); ?></p>
                                                <small
                                                    class="text-muted opacity-75"><?php echo date('M d, Y', strtotime($rev['created_at'])); ?></small>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <?php if (isLoggedIn()): ?>
                                    <div class="card border-0 shadow-sm rounded-4 p-4 mt-5 bg-light">
                                        <h6 class="fw-bold mb-3" style="color: var(--sm-navy);">Write a Review</h6>
                                        <form method="POST">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-muted">Your Rating</label>
                                                <select name="rating" class="form-select rounded-pill border-0 shadow-none px-4"
                                                    required>
                                                    <option value="5">Excellent</option>
                                                    <option value="4">Good</option>
                                                    <option value="3">Average</option>
                                                    <option value="2">Poor</option>
                                                    <option value="1">Very Poor</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold text-muted">Your Message</label>
                                                <textarea name="review"
                                                    class="form-control rounded-4 border-0 shadow-none px-4 py-3" rows="4"
                                                    placeholder="Tell others about this product..." required></textarea>
                                            </div>
                                            <button type="submit" name="submit_review"
                                                class="btn rounded-pill px-5 py-2 fw-bold text-white"
                                                style="background-color: var(--sm-navy); border: none;">SUBMIT REVIEW</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <p class="text-muted small">Please <a href="<?php echo BASE_URL; ?>pages/login.php"
                                                class="text-danger fw-bold">Login</a> to leave a review.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .cursor-pointer {
        cursor: pointer;
    }

    .product-thumb:hover {
        border: 2px solid var(--sm-red);
    }

    .product-thumb {
        transition: 0.2s;
        background: #fff;
        padding: 5px;
    }

    .nav-pills .nav-link {
        color: var(--sm-navy);
        background: #f8f9fa;
        border: none;
    }

    .nav-pills .nav-link.active {
        background-color: var(--sm-red) !important;
        color: #fff !important;
    }

    .btn-white:hover {
        transform: scale(1.1);
        transition: 0.2s;
    }
</style>

<?php include '../includes/footer.php'; ?>