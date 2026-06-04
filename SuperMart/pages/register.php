<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

if (isLoggedIn()) {
    redirect(BASE_URL . 'index.php');
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = cleanInput($_POST['name']);
    $email = cleanInput($_POST['email']);
    $phone = cleanInput($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $csrf_token = $_POST['csrf_token'] ?? '';

    // Verify CSRF
    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = "Security token mismatch. Please try again.";
    }

    // Validation
    if (empty($name))
        $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = "Invalid email format.";
    if (strlen($password) < 6)
        $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm_password)
        $errors[] = "Passwords do not match.";

    // Check if email exists
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Email already registered.";
        }
    }

    // Register
    if (empty($errors)) {
        if (registerUser($pdo, $name, $email, $phone, $password)) {
            $success = true;
        } else {
            $errors[] = "Registration failed. Please try again later.";
        }
    }
}

$pageTitle = 'Join SaveMart';
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center py-5">
        <div class="col-md-7 col-lg-6 col-xl-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <div class="d-inline-flex align-items-center justify-content-center p-4 rounded-circle mb-3 shadow-sm"
                            style="background-color: var(--sm-light); width: 80px; height: 80px;">
                            <i class="fas fa-user-plus text-danger fa-2x"></i>
                        </div>
                        <h3 class="fw-bold mb-2" style="color: var(--sm-navy);">Create Account</h3>
                        <p class="text-muted small">Join SaveMart for a premium shopping experience</p>
                    </div>

                    <?php if ($success): ?>
                        <div class="text-center py-4">
                            <div class="bg-light d-inline-block p-4 rounded-circle mb-4">
                                <i class="fas fa-check text-success fa-3x"></i>
                            </div>
                            <h4 class="fw-bold mb-3" style="color: var(--sm-navy);">Registration Successful!</h4>
                            <p class="text-muted mb-4 px-4">Your account has been created. You can now login to start
                                shopping.</p>
                            <a href="login.php" class="btn btn-lg rounded-pill px-5 py-3 fw-bold text-white shadow-sm"
                                style="background-color: var(--sm-red); border: none;">SIGN IN NOW</a>
                        </div>
                    <?php else: ?>
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger border-0 rounded-4 px-4 py-3 mb-4 shadow-sm"
                                style="background-color: #fef2f2; color: #991b1b;">
                                <ul class="mb-0 small">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted">Full Name</label>
                                    <input type="text" name="name"
                                        class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                        placeholder="Enter your full name"
                                        value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted">Email Address</label>
                                    <input type="email" name="email"
                                        class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                        placeholder="name@example.com"
                                        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted">Phone Number</label>
                                    <input type="tel" name="phone"
                                        class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                        placeholder="03xx-xxxxxxx"
                                        value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Password</label>
                                    <input type="password" name="password"
                                        class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                        placeholder="••••••••" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">Confirm</label>
                                    <input type="password" name="confirm_password"
                                        class="form-control rounded-pill border-light bg-light px-4 py-3 shadow-none"
                                        placeholder="••••••••" required>
                                </div>
                            </div>

                            <button type="submit"
                                class="btn btn-lg w-100 rounded-pill py-3 fw-bold text-white shadow-sm mt-5"
                                style="background-color: var(--sm-red); border: none;">CREATE ACCOUNT</button>
                        </form>

                        <div class="text-center mt-5 pt-4 border-top">
                            <p class="text-muted small mb-0">Already have an account? <a href="login.php"
                                    class="fw-bold text-decoration-none ms-1" style="color: var(--sm-navy);">Sign In
                                    Here</a></p>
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