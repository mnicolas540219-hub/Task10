<?php
require 'config.php';

$stmt = $pdo->query("SELECT users.user_id, users.name, users.email, orders.product, orders.amount 
                     FROM users 
                     LEFT JOIN orders ON users.user_id = orders.user_id");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
