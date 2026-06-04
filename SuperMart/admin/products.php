<?php
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

// Enforce Admin Authentication
if (!isAdmin()) {
    redirect(BASE_URL . 'pages/login.php');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: products.php?msg=Deleted");
        exit();
    } catch (PDOException $e) {
    }
}

$pageTitle = 'Manage Products';
include 'includes/header.php';

// Fetch Products
try {
    $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold">Manage Products</h2>
        <button class="btn btn-danger rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i data-lucide="plus" class="me-2"></i> Add New Product
        </button>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success rounded-pill px-4 small mb-4">
            <?php echo $_GET['msg']; ?> successfully.
        </div>
    <?php endif; ?>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No products found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td><img src="<?php echo $p['image']; ?>" class="rounded" width="45" height="45"
                                        style="object-fit: cover;"></td>
                                <td class="fw-bold"><?php echo $p['name']; ?></td>
                                <td><span
                                        class="badge bg-light text-dark rounded-pill"><?php echo $p['category_name']; ?></span>
                                </td>
                                <td class="text-danger fw-bold"><?php echo number_format($p['price'], 2); ?> Rs</td>
                                <td>
                                    <span
                                        class="badge <?php echo $p['stock'] < 10 ? 'bg-danger' : 'bg-success'; ?> rounded-pill">
                                        <?php echo $p['stock']; ?> in stock
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="edit_product.php?id=<?php echo $p['id']; ?>"
                                        class="btn btn-sm btn-light rounded-circle me-1">
                                        <i data-lucide="edit-3" size="16"></i>
                                    </a>
                                    <a href="products.php?delete=<?php echo $p['id']; ?>"
                                        class="btn btn-sm btn-light rounded-circle text-danger"
                                        onclick="return confirm('Delete this product?')">
                                        <i data-lucide="trash-2" size="16"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Product Modal (Keep Modal logic) -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 p-4">
                <h5 class="fw-bold mb-0">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 pt-0">
                <form action="save_product.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Product Name</label>
                            <input type="text" name="name" class="form-control rounded-pill px-4" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Category</label>
                            <select name="category_id" class="form-select rounded-pill px-4" required>
                                <option value="">Select...</option>
                                <?php
                                $cats_stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
                                while ($cat = $cats_stmt->fetch())
                                    echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Price (Rs)</label>
                            <input type="number" step="0.01" name="price" class="form-control rounded-pill px-4"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Initial Stock</label>
                            <input type="number" name="stock" class="form-control rounded-pill px-4" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Description</label>
                            <textarea name="description" class="form-control rounded-4 px-4 py-3" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Paste Image URL</label>
                            <input type="text" name="image_url" class="form-control rounded-pill px-4"
                                placeholder="https://example.com/image.jpg">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">OR Upload Image</label>
                            <input type="file" name="image_file" class="form-control rounded-pill px-4"
                                accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="button" class="btn btn-light rounded-pill px-4 me-2"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>