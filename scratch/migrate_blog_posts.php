<?php
require_once 'includes/config.php';

try {
    $sql = "ALTER TABLE blog_posts 
            ADD COLUMN published_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            ADD COLUMN status ENUM('published', 'draft') DEFAULT 'published'";
    
    $pdo->exec($sql);
    echo "Table blog_posts updated successfully.\n";
} catch (PDOException $e) {
    echo "Error updating table: " . $e->getMessage() . "\n";
}
