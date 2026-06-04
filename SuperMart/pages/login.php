<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

if (isLoggedIn()) {
    redirect(BASE_URL . 'index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];
    $csrf_token = $_POST['csrf_token'] ?? '';

    // Verify CSRF
    if (!verifyCSRFToken($csrf_token)) {
        $error = "Security token mismatch.";
    } else {
        // Attempt Login
        $user = loginUser($pdo, $email, $password);
        if ($user) {
            if ($user['role'] === 'admin') {
                redirect(BASE_URL . 'admin/index.php');
            } else {
                $redirect = $_SESSION['redirect_after_login'] ?? BASE_URL . 'index.php';
                unset($_SESSION['redirect_after_login']);
                redirect($redirect);
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}

$pageTitle = 'Login - SaveMart';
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
                            <i class="fas fa-user-lock text-danger fa-2x"></i>
                        </div>
                        <h3 class="fw-bold mb-2" style="color: var(--sm-navy);">Welcome Back</h3>
                        <p class="text-muted small">Access your SaveMart account</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger border-0 rounded-4 px-4 py-3 mb-4 shadow-sm"
                            style="background-color: #fef2f2; color: #991b1b;">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Email Address</label>
                            <input type="email" name="email"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                placeholder="name@example.com" required>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label small fw-bold text-muted mb-0">Password</label>
                                <a href="forgot_password.php"
                                    class="text-danger small fw-bold text-decoration-none">Forgot?</a>
                            </div>
                            <input type="password" name="password"
                                class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                placeholder="Your Password" required>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember">
                                <label class="form-check-label small text-muted" for="remember">Keep me logged
                                    in</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-lg w-100 rounded-pill py-3 fw-bold text-white shadow-sm"
                            style="background-color: var(--sm-red); border: none;">SIGN IN</button>
                    </form>

                    <div class="text-center mt-5 pt-4 border-top">
                        <p class="text-muted small mb-0">Don't have an account? <a href="register.php"
                                class="fw-bold text-decoration-none ms-1" style="color: var(--sm-navy);">Join SaveMart
                                Today</a></p>
                    </div>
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