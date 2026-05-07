<?php
require_once __DIR__ . '/../includes/config.php';
$stmt = $pdo->query("SHOW TABLES LIKE 'contact_messages'");
var_dump($stmt->fetch());
