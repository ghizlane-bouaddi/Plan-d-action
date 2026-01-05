<?php
require 'database.php';
require 'crud.php';

var_dump($_POST);

    $userName = $_POST['name'];
    $email =$_POST['email'];
    $password =$_POST['password'];

createUser($pdo, $userName, $email,$password);

header("location: home.php");
    
    // if($_SERVER['REQUEST_METHOD']=='POST'){
    //     if(!empty($name) || !empty($email) || !empty($password)){
    //         createUser($pdo, $userName, $email,$password);
    //     }
    // }
    