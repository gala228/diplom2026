<?php
require_once 'config/database.php';
$stmt = $pdo->query("SELECT COUNT(*) FROM стажеры");
echo "OK, стажеров: " . $stmt->fetchColumn();
?>