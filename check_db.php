<?php
require 'includes/config.php';
$stmt = $pdo->query("SELECT id, name, tagline FROM businesses");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
