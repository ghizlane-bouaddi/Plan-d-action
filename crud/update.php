<?php
require 'database.php';
function createUser($pdo, $name, $email) {
    
    $stmt = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
    return $stmt->execute([$name, $email]);
}