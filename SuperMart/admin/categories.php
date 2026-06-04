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
        $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
        header("Location: categories.php?msg=Deleted");
        exit();
    } catch (PDOException $e) {
    }
}

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = cleanInput($_POST['name']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    try {
        $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)")->execute([$name, $slug]);
        header("Location: categories.php?msg=Added");
        exit();
    } catch (PDOException $e) {
    }
}

$pageTitle = 'Manage Categories';
include 'includes/header.php';

// Fetch Categories
try {
    $categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}
?>

<div class="main-content">
    <div class="row g-4">
        <div class="col-md-8">
            <h2 class="fw-bold mb-5">Manage Categories</h2>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success rounded-pill px-4 small mb-4">
                    Category <?php echo $_GET['msg']; ?> successfully.
                </div>
            <?php endif; ?>

            <div class="card p-4">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>Name</th>
                                <th>Slug</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $c): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo $c['name']; ?></td>
                                    <td class="text-muted small"><?php echo $c['slug']; ?></td>
                                    <td class="text-end">
                                        <a href="categories.php?delete=<?php echo $c['id']; ?>"
                                            class="btn btn-sm btn-light rounded-circle text-danger"
                                            onclick="return confirm('Delete category?')">
                                            <i data-lucide="trash-2" size="16"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <h4 class="fw-bold mb-4">Add New Category</h4>
            <div class="card p-4">
                <form action="categories.php" method="POST">
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Category Name</label>
                        <input type="text" name="name" class="form-control rounded-pill px-4"
                            placeholder="Electronics..." required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 rounded-pill fw-bold py-2">Create
                        Category</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>