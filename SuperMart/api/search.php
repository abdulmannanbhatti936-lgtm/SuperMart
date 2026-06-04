<?php
include '../config/db.php';
include '../includes/functions.php';

$query = isset($_GET['q']) ? cleanInput($_GET['q']) : '';
$results = [];

if ($query) {
    try {
        $stmt = $pdo->prepare("SELECT id, name, slug, price, image FROM products WHERE name LIKE ? LIMIT 5");
        $stmt->execute(['%' . $query . '%']);
        $results = $stmt->fetchAll();
    } catch (PDOException $e) {
    }
}

header('Content-Type: application/json');
echo json_encode($results);
?>