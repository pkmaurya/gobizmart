<?php
ob_start();
/**
 * Configuration File
 * Database connection and global constants
 */

// Database Configuration
define('DB_HOST', 'localhost'); // Usually 'localhost' or MilesWeb provided host
define('DB_USER', 'root');      // Enter your production DB username
define('DB_PASS', '1qaz@WSX');  // Enter your production DB password
define('DB_NAME', 'global_directory'); // Enter your production DB name

// App Configuration
define('APP_ENV', 'production'); // Change to 'development' for local debugging
define('APP_NAME', 'Global Business Directory');

// Automatic APP_URL detection
if (defined('STDIN')) {
    define('APP_URL', 'http://localhost:8080'); // CLI fallback
} else {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $domainName = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
    define('APP_URL', $protocol . $domainName);
}

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('ADMIN_EMAIL', 'admin@globalbiz.com');

// Error Reporting
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Database Connection (PDO)
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}
catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Session Management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevent Browser Caching for Dynamic Pages
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
