<?php require_once __DIR__ . '/../config.php'; ?>

<html>

<head>
    <title>Teachers</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>👨‍🏫 Teachers Module</h2>
<br>
<a href="add.php">➕ Add Teacher</a>
<a href="../index1.php">🏠 Home</a>

<hr>

<?php
$result = mysqli_query($dbConn, "
SELECT teachers.*, departments.name AS department_name
FROM teachers
LEFT JOIN departments ON teachers.department_id = departments.id
");
?>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Degree</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Department</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['teacher_id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['degree'] ?></td>
        <td><?= $row['phoneNumber'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['department_name'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['teacher_id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['teacher_id'] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>