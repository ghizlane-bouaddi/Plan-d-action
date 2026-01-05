<?php

function getSelect(){
    require 'database.php';
    $quire = "SELECT * FROM `users`";
    $stmt = $pdo->prepare($quire);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
     

     // Affichage des résultats
 if(count($result) > 0){
        foreach($result as $user){
            echo $user['id']. " - " .$user['name']. " - " .$user['email']. " - " .$user['password'] ."<br>";
            echo "\n";
        
        }
    } 
    
}