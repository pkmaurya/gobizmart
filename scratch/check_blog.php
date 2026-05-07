<?php
require_once __DIR__ . '/../includes/config.php';

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM blog_posts");
    $result = $stmt->fetch();
    echo "Total blog posts: " . $result['count'] . "\n";
    
    if ($result['count'] > 0) {
        $stmt = $pdo->query("SELECT id, title, slug FROM blog_posts LIMIT 5");
        while ($row = $stmt->fetch()) {
            echo "ID: " . $row['id'] . " | Title: " . $row['title'] . " | Slug: " . $row['slug'] . "\n";
        }
    } else {
        echo "No blog posts found. Inserting dummy post...\n";
        // Check if a user exists
        $user = $pdo->query("SELECT id FROM users LIMIT 1")->fetch();
        if ($user) {
            $author_id = $user['id'];
            $pdo->prepare("INSERT INTO blog_posts (title, slug, content, author_id) VALUES (?, ?, ?, ?)")
                ->execute(['Welcome to Global Business', 'welcome-to-global-business', '<p>This is our first blog post.</p>', $author_id]);
            echo "Dummy post created.\n";
        } else {
            echo "No users found. Cannot create dummy post.\n";
        }
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
