<?php
require_once 'includes/config.php';

try {
    $stmt = $pdo->query("DESCRIBE blog_posts");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Columns in blog_posts table:\n";
    foreach ($columns as $column) {
        echo "- {$column['Field']} ({$column['Type']}) - Null: {$column['Null']} - Default: {$column['Default']}\n";
    }
} catch (PDOException $e) {
    echo "Error describing table: " . $e->getMessage() . "\n";
}

try {
    // Check if the table even exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'blog_posts'");
    if ($stmt->rowCount() == 0) {
        echo "\nTable blog_posts does NOT exist!\n";
    } else {
        echo "\nTable blog_posts exists.\n";
    }
} catch (PDOException $e) {
    echo "Error checking table existence: " . $e->getMessage() . "\n";
}
