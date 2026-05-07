<?php
require_once __DIR__ . '/../includes/config.php';
$pdo->exec("ALTER TABLE businesses ADD COLUMN is_verified TINYINT(1) DEFAULT 0 AFTER is_featured");
echo "Column added successfully!";
?>
