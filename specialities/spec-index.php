<?php require_once __DIR__ . '/../config.php'; ?>

<html>

<head>
    <title>Specialities</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>📚 Specialities Module</h2>
<br>
<a href="add.php">➕ Add Speciality</a>
<a href="../index1.php">🏠 Home</a>

<hr>

<?php
$result = mysqli_query($dbConn, "SELECT * FROM specialities");
?>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>