<?php require_once __DIR__ . '/../config.php'; ?>

<html>

<head>
    <title>Grades</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

</html>

<h2>📊 Grades Module</h2>
<br>
<a href="add.php">➕ Add Grade</a>
<a href="../index1.php">🏠 Home</a>

<hr>

<?php
$result = mysqli_query($dbConn, "
    SELECT grades.*, students.firstName, students.lastName, subjects.name AS subject_name
    FROM grades
    JOIN students ON grades.student_id = students.student_id
    JOIN subjects ON grades.subject_id = subjects.subject_id
    ");
?>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Subject</th>
        <th>Grade</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?= $row['grade_id'] ?></td>
        <td><?= $row['firstName'] ?> <?= $row['lastName'] ?></td>
        <td><?= $row['subject_name'] ?></td>
        <td><?= $row['grade'] ?></td>
        <td><?= $row['grade_date'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['grade_id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['grade_id'] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>