<?php
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

// Enforce Admin Authentication
if (!isAdmin()) {
    redirect(BASE_URL . 'pages/login.php');
}

$id = $_GET['id'] ?? null;
if (!$id)
    redirect('products.php');

// Fetch Product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product)
    redirect('products.php');

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = cleanInput($_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $description = cleanInput($_POST['description']);
    $image_url = cleanInput($_POST['image_url']);

    $image_path = $image_url; // Default to existing/new URL

    // Handle File Upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = dirname(__DIR__) . '/uploads/products/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = $_FILES['image_file']['name'];
        $tmp_path = $_FILES['image_file']['tmp_name'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
            $new_name = $slug . '-' . time() . '.' . $ext;
            $dest = $upload_dir . $new_name;
            if (move_uploaded_file($tmp_path, $dest)) {
                $image_path = BASE_URL . 'uploads/products/' . $new_name;
            }
        }
    } elseif (empty($image_url) && !empty($product['image'])) {
        $image_path = $product['image']; // Keep old image if nothing new provided
    }

    try {
        $update = $pdo->prepare("UPDATE products SET name = ?, price = ?, stock = ?, category_id = ?, description = ?, image = ? WHERE id = ?");
        $update->execute([$name, $price, $stock, $category_id, $description, $image_path, $id]);
        header("Location: products.php?msg=Updated");
        exit();
    } catch (PDOException $e) {
        $error = "Update failed: " . $e->getMessage();
    }
}

$pageTitle = 'Edit Product';
include 'includes/header.php';
?>

<div class="main-content">
    <div class="d-flex align-items-center mb-5">
        <a href="products.php" class="btn btn-light rounded-circle me-3"><i data-lucide="arrow-left"></i></a>
        <h2 class="fw-bold mb-0">Edit Product</h2>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger rounded-4 mb-4">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="card p-5">
        <form method="POST" enctype="multipart/form-data">
            <div class="row g-4">
                <div class="col-md-8">
                    <label class="form-label small fw-bold">Product Name</label>
                    <input type="text" name="name" class="form-control rounded-pill px-4"
                        value="<?php echo $product['name']; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Category</label>
                    <select name="category_id" class="form-select rounded-pill px-4" required>
                        <?php
                        $cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
                        foreach ($cats as $cat) {
                            $selected = $cat['id'] == $product['category_id'] ? 'selected' : '';
                            echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Price (Rs)</label>
                    <input type="number" step="0.01" name="price" class="form-control rounded-pill px-4"
                        value="<?php echo $product['price']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Stock Quantity</label>
                    <input type="number" name="stock" class="form-control rounded-pill px-4"
                        value="<?php echo $product['stock']; ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Description</label>
                    <textarea name="description" class="form-control rounded-4 px-4 py-3"
                        rows="4"><?php echo $product['description']; ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Paste New Image URL</label>
                    <input type="text" name="image_url" class="form-control rounded-pill px-4"
                        value="<?php echo $product['image']; ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">OR Upload New Image</label>
                    <input type="file" name="image_file" class="form-control rounded-pill px-4"
                        accept=".jpg,.jpeg,.png,.webp">
                </div>
                <?php if ($product['image']): ?>
                    <div class="col-12">
                        <p class="small text-muted mb-2">Current Image Preview:</p>
                        <img src="<?php echo $product['image']; ?>" class="rounded shadow-sm"
                            style="max-width: 150px; height: auto;">
                    </div>
                <?php endif; ?>
                <div class="col-12 text-end mt-5">
                    <a href="products.php" class="btn btn-light rounded-pill px-4 me-2">Cancel</a>
                    <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold py-2">Update Product</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>