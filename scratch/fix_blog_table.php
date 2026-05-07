<?php
require_once __DIR__ . '/../includes/config.php';

try {
    $cols = [
        "status ENUM('draft', 'published') DEFAULT 'published' AFTER author_id",
        "published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER status",
        "meta_title VARCHAR(255) DEFAULT NULL AFTER published_at",
        "meta_description TEXT DEFAULT NULL AFTER meta_title",
        "keywords VARCHAR(255) DEFAULT NULL AFTER meta_description"
    ];

    foreach ($cols as $col) {
        try {
            $pdo->exec("ALTER TABLE blog_posts ADD COLUMN $col");
        } catch (PDOException $e) {
            // Ignore if column exists
        }
    }
    echo "Columns added to 'blog_posts' successfully.\n";

    // 2. Ensure existing posts have status 'published'
    $pdo->exec("UPDATE blog_posts SET status = 'published' WHERE status IS NULL");
    echo "Existing posts updated to 'published'.\n";

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
