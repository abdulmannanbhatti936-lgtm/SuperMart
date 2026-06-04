<?php
header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$response = ['success' => false, 'message' => 'Invalid action'];

switch ($action) {
    case 'add':
        $id = $_POST['id'] ?? null;
        $qty = $_POST['quantity'] ?? 1;
        if ($id) {
            $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();
            if ($product) {
                addToCart($pdo, $product['id'], $product['name'], $product['price'], $product['image'], $qty);
                $response = [
                    'success' => true,
                    'message' => 'Product added to cart',
                    'count' => getCartCount(),
                    'total' => number_format(getCartTotal(), 2) . ' Rs'
                ];
            }
        }
        break;

    case 'update':
        $id = $_POST['id'] ?? null;
        $qty = $_POST['quantity'] ?? 1;
        if ($id && updateCartQuantity($pdo, $id, $qty)) {
            $response = [
                'success' => true,
                'count' => getCartCount(),
                'total' => number_format(getCartTotal(), 2) . ' Rs'
            ];
        }
        break;

    case 'remove':
        $id = $_POST['id'] ?? null;
        if ($id && removeFromCart($pdo, $id)) {
            $response = [
                'success' => true,
                'count' => getCartCount(),
                'total' => number_format(getCartTotal(), 2) . ' Rs'
            ];
        }
        break;

    case 'apply_coupon':
        $code = $_POST['code'] ?? '';
        $coupon = applyCoupon($pdo, $code);
        if ($coupon) {
            $response = [
                'success' => true,
                'discount' => $coupon['discount'],
                'message' => 'Coupon applied!'
            ];
        } else {
            $response = ['success' => false, 'message' => 'Invalid or expired coupon'];
        }
        break;

    case 'get':
        $response = [
            'success' => true,
            'count' => getCartCount(),
            'total' => number_format(getCartTotal(), 2) . ' Rs',
            'items' => $_SESSION['cart'] ?? []
        ];
        break;
}

echo json_encode($response);
exit();
