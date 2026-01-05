<?php
require 'database.php';
require 'crud.php';
?>
     <form method="POST" action="./insert.php">
        <div class="section_input">
            <input type="text" name="name" placeholder="user Name" class="border border-white p-2 rounded mb-3" required>
        </div>
        <div class="section_input">
            <input type="email" name="email" placeholder="email" class="border border-white p-2 rounded mb-3"required>
        </div>
         <div class="section_input">
            <input type="password" name="password" placeholder="password"class="border border-white p-2 rounded mb-3"required>
        </div>
        </div>
       <div class="section-button d-flex flex-column">
            <button type="submit"  class="btn btn-primary">ajoute</button>
        </div>
    </form>



