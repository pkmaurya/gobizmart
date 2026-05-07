<?php
require_once __DIR__ . '/includes/config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
header("Content-Type: application/xml; charset=utf-8");

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

try {
    // 1. Static Pages
    $static_pages = ['index.php', 'search.php', 'categories.php', 'blog.php', 'events.php', 'features.php'];
    foreach ($static_pages as $page) {
        $url = APP_URL . '/' . str_replace('.php', '', $page);
        echo '  <url>' . PHP_EOL;
        echo '    <loc>' . htmlspecialchars($url) . '</loc>' . PHP_EOL;
        echo '    <changefreq>daily</changefreq>' . PHP_EOL;
        echo '    <priority>1.0</priority>' . PHP_EOL;
        echo '  </url>' . PHP_EOL;
    }

    // 2. Business Listings
    $stmt = $pdo->query("SELECT b.slug, c.slug as cat_slug, b.created_at FROM businesses b JOIN categories c ON b.category_id = c.id WHERE b.status = 'approved'");
    while ($row = $stmt->fetch()) {
        $url = APP_URL . '/' . $row['cat_slug'] . '/' . $row['slug'];
        echo '  <url>' . PHP_EOL;
        echo '    <loc>' . htmlspecialchars($url) . '</loc>' . PHP_EOL;
        echo '    <lastmod>' . date('c', strtotime($row['created_at'] ?: 'now')) . '</lastmod>' . PHP_EOL;
        echo '    <changefreq>weekly</changefreq>' . PHP_EOL;
        echo '    <priority>0.8</priority>' . PHP_EOL;
        echo '  </url>' . PHP_EOL;
    }

    // 3. Categories
    $stmt = $pdo->query("SELECT slug FROM categories");
    while ($row = $stmt->fetch()) {
        $url = APP_URL . '/category/' . $row['slug'];
        echo '  <url>' . PHP_EOL;
        echo '    <loc>' . htmlspecialchars($url) . '</loc>' . PHP_EOL;
        echo '    <changefreq>weekly</changefreq>' . PHP_EOL;
        echo '    <priority>0.7</priority>' . PHP_EOL;
        echo '  </url>' . PHP_EOL;
    }

    // 4. Blog Posts
    $stmt = $pdo->query("SELECT slug, created_at FROM blog_posts WHERE status = 'published'");
    while ($row = $stmt->fetch()) {
        $url = APP_URL . '/blog/' . $row['slug'];
        echo '  <url>' . PHP_EOL;
        echo '    <loc>' . htmlspecialchars($url) . '</loc>' . PHP_EOL;
        echo '    <lastmod>' . date('c', strtotime($row['created_at'] ?: 'now')) . '</lastmod>' . PHP_EOL;
        echo '    <changefreq>monthly</changefreq>' . PHP_EOL;
        echo '    <priority>0.6</priority>' . PHP_EOL;
        echo '  </url>' . PHP_EOL;
    }

} catch (Exception $e) {
    echo '<!-- Error: ' . htmlspecialchars($e->getMessage()) . ' -->';
}

echo '</urlset>';
?>
