<?php
$host = 'localhost';
$db = 'super_store';
$user = 'root';
$pass = 'Manan.01';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
     PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
     PDO::ATTR_EMULATE_PREPARES => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // If database doesn't exist, we might want to handle it or just let it fail
     // For now, we'll just throw the error
     throw new \PDOException($e->getMessage(), (int) $e->getCode());
}
?>