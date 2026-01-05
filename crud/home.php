<?php
// echo "<pre>";
// var_dump($_POST);
// echo "<pre>";


// Connexion à la base de données (à adapter)
$host = 'localhost';
$db   = 'nom_base';
$user = 'root';
$pass = 'motdepasse';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
      $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Préparation et exécution de la requête
$stmt = $pdo->prepare("SELECT * FROM utilisateurs");
$stmt->execute();

// Récupération des résultats
$utilisateurs = $stmt->fetchAll(); // Récupère toutes les lignes

// Affichage des résultats
echo "<pre>";
print_r($utilisateurs);
echo "</pre>";
?>


```