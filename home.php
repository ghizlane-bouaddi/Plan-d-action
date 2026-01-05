<?php 
require 'database.php';
require 'crud.php';
$users = getSelect($pdo);
?>



<h2>Liste des utilisateurs</h2>
<a href="ajoute.php">Ajouter</a>

<table>
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Action</th>
</tr>

<?php foreach ($users as $u): ?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= $u['name'] ?></td>
    <td><?= $u['email'] ?></td>
    <td>
        <a href="edit.php?id=<?= $u['id'] ?>">Edit</a>
        <a href="delete.php?id=<?= $u['id'] ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>