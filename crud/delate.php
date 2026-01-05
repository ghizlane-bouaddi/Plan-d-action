<?php

require 'database.php';

function deleteUser($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    return $stmt->execute([$id]);
}