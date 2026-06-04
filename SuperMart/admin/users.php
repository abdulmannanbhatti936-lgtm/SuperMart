<?php
$pageTitle = 'Manage Customers';
include 'includes/header.php';

// Fetch Users
try {
    $users = $pdo->query("SELECT * FROM users WHERE role = 'customer' ORDER BY id DESC")->fetchAll();
} catch (PDOException $e) {
    $users = [];
}
?>

<div class="main-content">
    <h2 class="fw-bold mb-5">Manage Customers</h2>
    <div class="card p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joined Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td class="text-muted small">#USR-<?php echo $u['id']; ?></td>
                            <td class="fw-bold"><?php echo $u['full_name']; ?></td>
                            <td class="small"><?php echo $u['email']; ?></td>
                            <td class="small"><?php echo $u['phone']; ?></td>
                            <td class="text-muted small"><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No customers found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>