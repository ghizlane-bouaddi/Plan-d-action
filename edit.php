<?php

require 'database.php';
require 'crud.php';
$stm = Edit($pdo ,$_GET["id"]);

?>

<form method="POST" action="./update.php?id=<?= $_GET['id'] ?>">
        <div class="section_input">
            <input type="text" name="name" placeholder="user Name" value="<?= $stm['name']?>" required>
        </div>
        <div class="section_input">
            <input type="email" name="email" placeholder="email" value="<?= $stm['email']?>" class="border border-white p-2 rounded mb-3"required>
        </div>
        
        </div>
       <div class="section-button d-flex flex-column">
            <button type="submit"  class="btn btn-primary">Edit</button>
        </div>
    </form>