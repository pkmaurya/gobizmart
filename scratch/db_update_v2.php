<?php
require_once __DIR__ . '/../includes/header.php'; // Already has $pdo and $config

try {
    // Check if 'reply' column exists in 'reviews'
    $stmt = $pdo->query("SHOW COLUMNS FROM reviews LIKE 'reply'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE reviews ADD COLUMN reply TEXT DEFAULT NULL AFTER comment");
        $pdo->exec("ALTER TABLE reviews ADD COLUMN replied_at TIMESTAMP NULL DEFAULT NULL AFTER reply");
    }

    // Create business_views table
    $pdo->exec("CREATE TABLE IF NOT EXISTS business_views (
        id INT AUTO_INCREMENT PRIMARY KEY,
        business_id INT NOT NULL,
        view_date DATE NOT NULL,
        view_count INT DEFAULT 1,
        UNIQUE KEY business_date (business_id, view_date)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    echo "<div class='container mt-5 alert alert-success'>Database updated successfully!</div>";
} catch (PDOException $e) {
    echo "<div class='container mt-5 alert alert-danger'>Error: " . $e->getMessage() . "</div>";
}
?>
