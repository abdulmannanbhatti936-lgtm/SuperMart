<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

if (isLoggedIn()) {
    redirect(BASE_URL . 'index.php');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = cleanInput($_POST['email']);
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verifyCSRFToken($csrf_token)) {
        $error = "Security token mismatch.";
    } else {
        // Find user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            // In a real app, send an email here.
            $message = "A password reset link has been sent to your email address.";
        } else {
            $error = "Email address not found.";
        }
    }
}

$pageTitle = 'Reset Password - SaveMart';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center py-5">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <div class="d-inline-flex align-items-center justify-content-center p-4 rounded-circle mb-3 shadow-sm"
                            style="background-color: var(--sm-light); width: 80px; height: 80px;">
                            <i class="fas fa-key text-danger fa-2x"></i>
                        </div>
                        <h3 class="fw-bold mb-2" style="color: var(--sm-navy);">Reset Password</h3>
                        <p class="text-muted small">Enter your email to receive recovery instructions</p>
                    </div>

                    <?php if ($message): ?>
                        <div class="text-center py-4 bg-light rounded-4 px-4 shadow-sm">
                            <i class="fas fa-check-circle text-success fa-3x mb-4"></i>
                            <h5 class="fw-bold mb-3" style="color: var(--sm-navy);">Link Sent!</h5>
                            <p class="text-muted small mb-4"><?php echo $message; ?></p>
                            <a href="login.php" class="btn btn-navy rounded-pill px-5 py-2 fw-bold text-white shadow-sm"
                                style="background-color: var(--sm-navy); border: none;">RETURN TO LOGIN</a>
                        </div>
                    <?php else: ?>
                        <?php if ($error): ?>
                            <div class="alert alert-danger border-0 rounded-4 px-4 py-3 mb-4 shadow-sm"
                                style="background-color: #fef2f2; color: #991b1b;">
                                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                            <div class="mb-5">
                                <label class="form-label small fw-bold text-muted">Registered Email</label>
                                <input type="email" name="email"
                                    class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                    placeholder="name@example.com" required>
                            </div>

                            <button type="submit" class="btn btn-lg w-100 rounded-pill py-3 fw-bold text-white shadow-sm"
                                style="background-color: var(--sm-red); border: none;">SEND RESET LINK</button>
                        </form>

                        <div class="text-center mt-5 pt-4 border-top">
                            <a href="login.php"
                                class="fw-bold text-decoration-none small d-flex align-items-center justify-content-center"
                                style="color: var(--sm-navy);">
                                <i class="fas fa-arrow-left me-2"></i> Back to Login
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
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