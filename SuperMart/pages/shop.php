<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

// Pagination & Sorting Parameters
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';
$category_filter = isset($_GET['cat']) ? $_GET['cat'] : null;
$search_query = isset($_GET['search']) ? $_GET['search'] : null;

$meta_title = "Shop Our Collection - SaveMart";
$meta_description = "Browse through our wide range of high-quality products. Find the best deals on groceries, fashion, and more.";

// Category logic
$category_data = null;
if ($category_filter && $category_filter !== 'new') {
    $cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ? OR name = ?");
    $cat_stmt->execute([$category_filter, $category_filter]);
    $category_data = $cat_stmt->fetch();
}

$pageTitle = $category_data ? $category_data['name'] : ($search_query ? "Search Results: " . htmlspecialchars($search_query) : 'Shop All');

include '../includes/header.php';

$order_by = "p.id DESC";
if ($sort === 'price_low')
    $order_by = "p.price ASC";
if ($sort === 'price_high')
    $order_by = "p.price DESC";
if ($sort === 'newest')
    $order_by = "p.created_at DESC";

// Build Query
$sql = "SELECT p.*, c.name as category_name, c.slug as category_slug FROM products p JOIN categories c ON p.category_id = c.id";
$count_query = "SELECT COUNT(*) FROM products p JOIN categories c ON p.category_id = c.id";
$where_clauses = [];
$params = [];

if ($category_filter && $category_filter !== 'new') {
    $where_clauses[] = "(c.slug = ? OR c.name = ?)";
    $params[] = $category_filter;
    $params[] = $category_filter;
}

if ($search_query) {
    $where_clauses[] = "p.name LIKE ?";
    $params[] = "%$search_query%";
}

if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
    $count_query .= " WHERE " . implode(" AND ", $where_clauses);
}

$sql .= " ORDER BY $order_by LIMIT $limit OFFSET $offset";

// Fetch total count
$total_stmt = $pdo->prepare($count_query);
$total_stmt->execute($params);
$total_products = $total_stmt->fetchColumn();
$total_pages = ceil($total_products / $limit);

// Fetch products
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
}
?>

<div class="container py-5" style="background-color: var(--sm-bg);">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 d-none d-lg-block">
            <div class="card shadow-sm border-0 mb-4 rounded-4 overflow-hidden">
                <div class="p-3 text-white fw-bold"
                    style="background: linear-gradient(135deg, var(--sm-primary), var(--sm-secondary));">
                    Categories
                </div>
                <div class="list-group list-group-flush sidebar-menu">
                    <a href="shop.php"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 px-4 border-0 <?php echo !$category_filter ? 'active-cat' : ''; ?>">
                        All Products
                        <span
                            class="badge rounded-pill <?php echo !$category_filter ? 'badge-active' : 'badge-inactive'; ?>"><?php echo $total_products; ?></span>
                    </a>
                    <?php
                    $sidebar_cats = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as p_count FROM categories c ORDER BY name ASC")->fetchAll();
                    foreach ($sidebar_cats as $sc): ?>
                        <a href="?cat=<?php echo $sc['slug']; ?>"
                            class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 px-4 border-0 <?php echo $category_filter == $sc['slug'] ? 'active-cat' : ''; ?>">
                            <?php echo $sc['name']; ?>
                            <span
                                class="badge rounded-pill <?php echo $category_filter == $sc['slug'] ? 'badge-active' : 'badge-inactive'; ?>"><?php echo $sc['p_count']; ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <style>
                .active-cat {
                    background-color: #F0FDFA !important;
                    color: var(--sm-primary) !important;
                    font-weight: 600;
                    border-left: 4px solid var(--sm-primary) !important;
                }

                .sidebar-menu .list-group-item {
                    transition: all 0.3s ease;
                    color: var(--sm-text);
                }

                .sidebar-menu .list-group-item:hover:not(.active-cat) {
                    background-color: #F9FAFB;
                    color: var(--sm-primary);
                    padding-left: 30px;
                }

                .badge-active {
                    background-color: var(--sm-primary);
                    color: #fff;
                }

                .badge-inactive {
                    background-color: #F3F4F6;
                    color: var(--sm-text);
                }
            </style>

            <div class="card shadow-sm border-0 mb-4 p-4 rounded-4">
                <h6 class="fw-bold mb-3">Price Filter</h6>
                <input type="range" class="form-range custom-range" min="0" max="10000" id="priceRange">
                <div class="d-flex justify-content-between small text-muted mt-2">
                    <span>0 Rs</span>
                    <span>10,000 Rs</span>
                </div>
                <button class="btn btn-primary w-100 mt-4 py-2">Apply Filter</button>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-5 pb-2 border-bottom">
                <h3 class="fw-bold mb-0" style="color: var(--sm-navy);"><?php echo $pageTitle; ?></h3>
                <div class="d-flex align-items-center gap-3">
                    <span class="small text-muted d-none d-md-block">Sort By:</span>
                    <select class="form-select border-0 shadow-sm rounded-pill px-4"
                        style="width: 180px; font-size: 14px; cursor: pointer;"
                        onchange="location.href='?sort=' + this.value + '<?php echo $category_filter ? '&cat=' . urlencode($category_filter) : ''; ?><?php echo $search_query ? '&search=' . urlencode($search_query) : ''; ?>'">
                        <option value="default" <?php echo $sort === 'default' ? 'selected' : ''; ?>>Newest First</option>
                        <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low-High
                        </option>
                        <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High-Low
                        </option>
                    </select>
                </div>
            </div>

            <div class="row g-4">
                <?php if (empty($products)): ?>
                    <div class="col-12 text-center py-5">
                        <img src="https://img.icons8.com/dotty/80/null/cancel-search.png" class="mb-3 opacity-25">
                        <h4 class="text-muted">No matching products found</h4>
                        <p class="text-muted">Try adjusting your search or filters to find what you're looking for.</p>
                        <a href="shop.php" class="btn btn-navy rounded-pill px-4 mt-3"
                            style="background-color: var(--sm-navy); color: #fff;">Clear All Filters</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card-modern">
                                <div class="position-relative overflow-hidden">
                                    <a href="product.php?slug=<?php echo $p['slug']; ?>">
                                        <img src="<?php echo $p['image']; ?>" class="card-img-top product-img"
                                            alt="<?php echo $p['name']; ?>" style="height: 250px; object-fit: cover;">
                                    </a>
                                    <div class="product-actions">
                                        <button onclick="addToCart(<?php echo $p['id']; ?>)"
                                            class="btn btn-primary rounded-pill w-100 mb-2">
                                            <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                        </button>
                                        <button class="btn btn-light rounded-circle shadow-sm">
                                            <i class="far fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-4 text-center">
                                    <h6 class="fw-bold mb-2">
                                        <a href="product.php?slug=<?php echo $p['slug']; ?>"
                                            class="text-decoration-none text-dark"><?php echo $p['name']; ?></a>
                                    </h6>
                                    <p class="fw-bold fs-5 mb-0" style="color: var(--sm-primary);">
                                        <?php echo number_format($p['price'], 0); ?> Rs
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="col-12 mt-5">
                            <nav>
                                <ul class="pagination justify-content-center gap-2">
                                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                        <a class="page-link rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px; border: none; background: #fff; color: var(--sm-text); box-shadow: 0 2px 5px rgba(0,0,0,0.05);"
                                            href="?page=<?php echo $page - 1; ?>&sort=<?php echo $sort; ?><?php echo $category_filter ? '&cat=' . urlencode($category_filter) : ''; ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                            <a class="page-link rounded-circle d-flex align-items-center justify-content-center <?php echo $page == $i ? 'shadow-sm' : ''; ?>"
                                                style="width: 40px; height: 40px; border: none; <?php echo $page == $i ? 'background: var(--sm-primary); color: #fff;' : 'background: #fff; color: var(--sm-text); box-shadow: 0 2px 5px rgba(0,0,0,0.05);'; ?>"
                                                href="?page=<?php echo $i; ?>&sort=<?php echo $sort; ?><?php echo $category_filter ? '&cat=' . urlencode($category_filter) : ''; ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                        <a class="page-link rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px; border: none; background: #fff; color: var(--sm-text); box-shadow: 0 2px 5px rgba(0,0,0,0.05);"
                                            href="?page=<?php echo $page + 1; ?>&sort=<?php echo $sort; ?><?php echo $category_filter ? '&cat=' . urlencode($category_filter) : ''; ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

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

.custom-range::-webkit-slider-thumb {
background: var(--sm-primary);
}

.custom-range::-moz-range-thumb {
background: var(--sm-primary);
}

.page-link:hover {
background: #F0FDFA !important;
color: var(--sm-primary) !important;
}
</style>

<?php include '../includes/header.php'; ?>