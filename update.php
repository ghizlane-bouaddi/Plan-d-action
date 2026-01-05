<?php
require 'database.php';
require 'crud.php';
$userName = $_POST['name'];
$email =$_POST['email'];
var_dump($_POST);
var_dump($_GET["id"]);

updetUser($pdo, $userName, $email, $_GET['id']);

header("location: home.php");
    