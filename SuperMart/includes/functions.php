<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Sync Session Cart with Database for logged in users
 */
function syncCart($pdo)
{
    if (!isLoggedIn())
        return;

    $user_id = $_SESSION['user_id'];

    // 1. Get DB items
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $db_items = $stmt->fetchAll();

    // 2. Merge into Session (DB takes precedence or combine)
    foreach ($db_items as $item) {
        if (!isset($_SESSION['cart'][$item['product_id']])) {
            // Fetch product info if needed or just id
            $_SESSION['cart'][$item['product_id']] = [
                'name' => 'Syncing...', // Placeholder or fetch
                'price' => 0,
                'image' => '',
                'quantity' => $item['quantity']
            ];
        }
    }
}

// Authentication helpers
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * CSRF Protection
 */
function generateCSRFToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token)
{
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

/**
 * User Registration
 */
function registerUser($pdo, $name, $email, $phone, $password)
{
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, 'customer')");
        $result = $stmt->execute([$name, $email, $phone, $hashed_password]);
        if (!$result) {
            error_log("PDO Execute Failed: " . implode(" ", $stmt->errorInfo()));
        }
        return $result;
    } catch (PDOException $e) {
        error_log("PDO Exception: " . $e->getMessage());
        return false;
    }
}

/**
 * User Login
 */
function loginUser($pdo, $email, $password)
{
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session ID to prevent fixation
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_phone'] = $user['phone'];
            $_SESSION['user_address'] = $user['address'];
            $_SESSION['user_role'] = $user['role'];
            return $user;
        }
    } catch (PDOException $e) {
        return false;
    }
    return false;
}

// Cart helpers
function initCart()
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

function getCartCount()
{
    initCart();
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function getCartTotal()
{
    initCart();
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function addToCart($pdo, $product_id, $name, $price, $image, $quantity = 1)
{
    initCart();
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = [
            'name' => $name,
            'price' => $price,
            'image' => $image,
            'quantity' => $quantity
        ];
    }

    // Persistent Storage if logged in
    if (isLoggedIn()) {
        $user_id = $_SESSION['user_id'];
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE
quantity = quantity + ?");
        $stmt->execute([$user_id, $product_id, $quantity, $quantity]);
    }
}

function updateCartQuantity($pdo, $product_id, $quantity)
{
    initCart();
    if (isset($_SESSION['cart'][$product_id])) {
        if ($quantity <= 0) {
            removeFromCart($pdo, $product_id);
        } else {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            if (isLoggedIn()) {
                $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
                $stmt->execute([$quantity, $_SESSION['user_id'], $product_id]);
            }
        }
        return true;
    }
    return false;
}

function removeFromCart($pdo, $product_id)
{
    initCart();
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        if (isLoggedIn()) {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$_SESSION['user_id'], $product_id]);
        }
        return true;
    }
    return false;
}

function applyCoupon($pdo, $code)
{
    try {
        $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND expiry_date >= CURDATE()");
        $stmt->execute([$code]);
        $coupon = $stmt->fetch();
        if ($coupon) {
            $_SESSION['applied_coupon'] = $coupon;
            return $coupon;
        }
    } catch (PDOException $e) {
    }
    return false;
}

function reduceStock($pdo, $product_id, $quantity)
{
    try {
        $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        return $stmt->execute([$quantity, $product_id, $quantity]);
    } catch (PDOException $e) {
        return false;
    }
}

// Redirect helpers
function redirect($url)
{
    header("Location: $url");
    exit();
}

/**
 * Ratings & Reviews
 */
function getProductRating($pdo, $product_id)
{
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM product_reviews WHERE product_id = ?");
    $stmt->execute([$product_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getProductReviews($pdo, $product_id)
{
    $stmt = $pdo->prepare("SELECT r.*, u.full_name as user_name FROM product_reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function addReview($pdo, $product_id, $user_id, $rating, $review)
{
    $stmt = $pdo->prepare("INSERT INTO product_reviews (product_id, user_id, rating, review) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$product_id, $user_id, $rating, cleanInput($review)]);
}

/**
 * Performance: Basic Caching
 */
function getCachedData($key, $callback, $expiry = 3600)
{
    if (isset($_SESSION['cache'][$key]) && $_SESSION['cache'][$key]['expires'] > time()) {
        return $_SESSION['cache'][$key]['data'];
    }
    $data = $callback();
    $_SESSION['cache'][$key] = [
        'data' => $data,
        'expires' => time() + $expiry
    ];
    return $data;
}

/**
 * Image Optimization Helper (Guidance)
 */
function compressImage($source, $destination, $quality = 60)
{
    $info = getimagesize($source);
    if ($info['mime'] == 'image/jpeg')
        $image = imagecreatefromjpeg($source);
    elseif ($info['mime'] == 'image/gif')
        $image = imagecreatefromgif($source);
    elseif ($info['mime'] == 'image/png')
        $image = imagecreatefrompng($source);

    if (isset($image)) {
        imagejpeg($image, $destination, $quality);
        return $destination;
    }
    return false;
}

// Form validation helpers
function cleanInput($data)
{
    return htmlspecialchars(stripslashes(trim($data)));
}
?>