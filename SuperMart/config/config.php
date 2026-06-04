<?php
/**
 * Global Configuration
 */

// Define Base URL
define('BASE_URL', 'http://localhost/SuperMart/');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'super_store');
define('DB_USER', 'root');
define('DB_PASS', 'Manan.01'); // Replace with your MySQL password
define('DB_CHARSET', 'utf8mb4');

// Project Paths
define('UPLOAD_PATH', dirname(__DIR__) . '/uploads/');
define('ASSET_PATH', BASE_URL . 'assets/');

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1); // Set to 0 in production

// Session Timeout (Optional)
// ini_set('session.gc_maxlifetime', 3600);
?>