<?php
$dsn ="mysql:host=localhost;dbname=databaseplondaction;charset=utf8mb4";
$user ="root";
$password ="";

try{
    $pdo =new PDO($dsn , $user , $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}catch(PDOException $e){
    echo "error" .$e->getMessage();
}




  