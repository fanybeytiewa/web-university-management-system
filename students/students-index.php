<?php require_once __DIR__ . '/../config.php'; ?>

<html>

<head>
    <title>Students</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>🧑‍🎓 Students Module</h2>
<br>

<a href="add.php">➕ Add Student</a>
<a href="../index1.php">🏠 Home</a>

<hr>

<?php
$result = mysqli_query($dbConn, "
SELECT students.*, specialities.name AS speciality_name
FROM students
LEFT JOIN specialities ON students.speciality_id = specialities.id
");
?>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Speciality</th>
        <th>Course</th>
        <th>Email</th>
        <th>Address</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['student_id'] ?></td>
        <td><?= $row['firstName'] ?> <?= $row['lastName'] ?></td>
        <td><?= $row['speciality_name'] ?></td>
        <td><?= $row['course'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['address'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['student_id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['student_id'] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>