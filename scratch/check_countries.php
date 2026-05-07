<?php
require_once __DIR__ . '/../includes/config.php';
$stmt = $pdo->query("SELECT country FROM businesses LIMIT 10");
$countries = $stmt->fetchAll(PDO::FETCH_COLUMN);
print_r($countries);
