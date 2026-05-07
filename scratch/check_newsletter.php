<?php
require 'includes/config.php';
$stmt = $pdo->query('DESCRIBE newsletter');
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
