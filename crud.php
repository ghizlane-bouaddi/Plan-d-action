<?php
function createUser($pdo, $name, $email,$password) {    
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    return $stmt->execute([$name, $email,$password]);
}

function getSelect($pdo): array{
    $quire = "SELECT * FROM `users`";
    $stmt = $pdo->prepare($quire);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
     return $result;
}

function updetUser($pdo, $name, $email, $id) { 
    $stmt = $pdo->prepare("UPDATE users SET name = ?,  email = ? WHERE id = ?; ");
    return $stmt->execute([$name,$email, $id]);
}

function deleteUser($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    return $stmt->execute([$id]);
}

function Edit($pdo ,$id){
     $quire = "SELECT * FROM `users` WHERE id=?";
    $stmt = $pdo->prepare($quire);
    $stmt->execute([$id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
     return $result;
}