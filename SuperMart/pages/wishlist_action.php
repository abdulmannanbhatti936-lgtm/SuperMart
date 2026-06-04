<?php
include '../config/config.php';
include '../config/db.php';
include '../includes/functions.php';

if (!isLoggedIn()) {
    redirect(BASE_URL . 'pages/login.php');
}

$action = $_GET['action'] ?? '';
$product_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if ($product_id) {
    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $product_id]);
    } elseif ($action === 'remove') {
        // If it's a wishlist ID from the wishlist page
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE id = ? AND user_id = ?");
        $stmt->execute([$product_id, $user_id]);
    }
}

$redirect = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . 'pages/wishlist.php');
header("Location: $redirect");
exit();
?>