<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

try {
    $title = "Test Blog Post " . time();
    $slug = slugify($title);
    $content = "This is a test content.";
    $author_id = 1; // Assuming admin ID 1 exists
    $published_at = date('Y-m-d H:i:s');
    $status = 'published';

    $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, content, published_at, author_id, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $slug, $content, $published_at, $author_id, $status]);
    
    echo "Test post inserted successfully. ID: " . $pdo->lastInsertId() . "\n";
    
    // Clean up
    $pdo->exec("DELETE FROM blog_posts WHERE slug = '$slug'");
    echo "Test post cleaned up.\n";
} catch (PDOException $e) {
    echo "Error inserting test post: " . $e->getMessage() . "\n";
}
