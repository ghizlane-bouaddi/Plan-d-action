<?php

require 'database.php';
require 'crud.php';

var_dump($_GET);

deleteUser($pdo, $_GET["id"]);

header("location: ./home.php");