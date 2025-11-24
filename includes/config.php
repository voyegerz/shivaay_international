<?php
session_start();

// Get the base directory path
$base_dir = __DIR__ . '/../';
$web_root = $_SERVER['DOCUMENT_ROOT'] . '/shivaay-international';

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'shivaay_international');

// Website configuration
define('SITE_URL', 'http://localhost/shivaay-international');
define('SITE_NAME', 'Shivaay International');

// Directory paths
define('BASE_DIR', $base_dir);
define('WEB_ROOT', $web_root);

// File upload configuration
define('UPLOAD_PATH', $web_root . '/assets/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/uploads/');

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Include functions
require_once __DIR__ . '/functions.php';
?>