<?php
// router.php for php -S localhost:8000
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// If the file exists, serve it as is
if (file_exists(__DIR__ . $uri) && !is_dir(__DIR__ . $uri)) {
    return false;
}

// Route to blog-post.php
if (preg_match('/^\/blog\/([^\/]+)$/', $uri, $matches)) {
    $_GET['slug'] = $matches[1];
    require 'blog-post.php';
    exit;
}

// Route to listing.php
if (preg_match('/^\/listing\/([^\/]+)$/', $uri, $matches)) {
    $_GET['slug'] = $matches[1];
    require 'listing.php';
    exit;
}

// Route to categories.php
if (preg_match('/^\/category\/([^\/]+)$/', $uri, $matches)) {
    $_GET['slug'] = $matches[1];
    require 'categories.php';
    exit;
}

// Handle other clean URLs if needed (e.g. login, dashboard)
$clean_urls = [
    '/search' => 'search.php',
    '/dashboard' => 'user/dashboard.php',
    '/login' => 'login.php',
    '/register' => 'register.php',
    '/logout' => 'logout.php',
    '/blog' => 'blog.php'
];

if (isset($clean_urls[$uri])) {
    require $clean_urls[$uri];
    exit;
}

// Fallback to index.php
require 'index.php';
