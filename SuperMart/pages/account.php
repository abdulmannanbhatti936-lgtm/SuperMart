<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $full_name = cleanInput($_POST['full_name']);
        $phone = cleanInput($_POST['phone']);
        $address = cleanInput($_POST['address']);

        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?");
            if ($stmt->execute([$full_name, $phone, $address, $_SESSION['user_id']])) {
                $_SESSION['user_name'] = $full_name;
                $message = "Profile updated successfully!";
            }
        } catch (PDOException $e) {
            $error = "Update failed: " . $e->getMessage();
        }
    }

    if (isset($_POST['update_password'])) {
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];

        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (password_verify($current, $user['password'])) {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed, $_SESSION['user_id']]);
            $message = "Password updated successfully!";
        } else {
            $error = "Incorrect current password.";
        }
    }
}

// Fetch fresh user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_data = $stmt->fetch();

$pageTitle = 'My Profile - SaveMart';
include '../includes/header.php';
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
                    <h5 class="fw-bold mb-1" style="color: var(--sm-navy);">
                        <?php echo htmlspecialchars($user_data['full_name']); ?></h5>
                    <p class="text-muted small mb-0">Premium Member</p>
                </div>
                <div class="list-group list-group-flush border-top">
                    <a href="account.php"
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center active"
                        style="background-color: #fff1f2; color: var(--sm-red); font-weight: bold;">
                        <i class="fas fa-user-edit me-3"></i> My Profile
                    </a>
                    <a href="orders.php"
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center">
                        <i class="fas fa-shopping-bag me-3 text-muted"></i> My Orders
                    </a>
                    <a href="wishlist.php"
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center">
                        <i class="fas fa-heart me-3 text-muted"></i> My Wishlist
                    </a>
                    <a href="../auth/logout.php"
                        class="list-group-item list-group-item-action py-3 px-4 border-0 d-flex align-items-center text-danger">
                        <i class="fas fa-sign-out-alt me-3"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4">
                <div class="d-flex align-items-center mb-4 pb-2 border-bottom">
                    <h4 class="fw-bold mb-0" style="color: var(--sm-navy);">
                        <i class="fas fa-id-card text-danger me-2"></i> Profile Settings
                    </h4>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success border-0 rounded-4 px-4 py-3 mb-4 shadow-sm"
                        style="background-color: #ecfdf5; color: #065f46;">
                        <i class="fas fa-check-circle me-2"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger border-0 rounded-4 px-4 py-3 mb-4 shadow-sm"
                        style="background-color: #fef2f2; color: #991b1b;">
                        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <input type="hidden" name="update_profile" value="1">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Full Name</label>
                            <input type="text" name="full_name"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                value="<?php echo htmlspecialchars($user_data['full_name']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Email Address</label>
                            <input type="email"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 opacity-75"
                                value="<?php echo $user_data['email']; ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Phone Number</label>
                            <input type="tel" name="phone"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                value="<?php echo htmlspecialchars($user_data['phone']); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">Shipping Address</label>
                            <textarea name="address"
                                class="form-control rounded-4 border-light bg-light px-4 py-3 shadow-none" rows="4"
                                placeholder="Your delivery address..."><?php echo htmlspecialchars($user_data['address']); ?></textarea>
                        </div>
                    </div>
                    <button class="btn btn-lg rounded-pill px-5 py-3 mt-5 fw-bold text-white shadow-sm"
                        style="background-color: var(--sm-red); border: none;">SAVE CHANGES</button>
                </form>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                <div class="d-flex align-items-center mb-4 pb-2 border-bottom">
                    <h4 class="fw-bold mb-0" style="color: var(--sm-navy);">
                        <i class="fas fa-shield-alt text-danger me-2"></i> Password Security
                    </h4>
                </div>

                <form action="" method="POST">
                    <input type="hidden" name="update_password" value="1">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Current Password</label>
                            <input type="password" name="current_password"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                placeholder="••••••••" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">New Password</label>
                            <input type="password" name="new_password"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                placeholder="••••••••" required>
                        </div>
                    </div>
                    <button class="btn btn-lg btn-outline-danger rounded-pill px-5 py-3 mt-5 fw-bold shadow-sm"
                        style="border-width: 2px;">UPDATE PASSWORD</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus {
        background-color: #fff !important;
        border-color: var(--sm-red) !important;
    }
</style>

<?php include '../includes/footer.php'; ?>