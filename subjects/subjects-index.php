<?php require_once __DIR__ . '/../config.php'; ?>

<html>

<head>
    <title>Subjects</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>📘 Subjects Module</h2>
<br>
<a href="add.php">➕ Add Subject</a>
<a href="../index1.php">🏠 Home</a>

<hr>

<?php
$result = mysqli_query($dbConn, "
SELECT
    subjects.subject_id,
    subjects.name,
    subjects.semester,
    subjects.credits,
    GROUP_CONCAT(teachers.name SEPARATOR ', ') AS teachers_list
FROM subjects
LEFT JOIN teacher_subjects
    ON subjects.subject_id = teacher_subjects.subject_id
LEFT JOIN teachers
    ON teacher_subjects.teacher_id = teachers.teacher_id
GROUP BY subjects.subject_id
");
?>

<table border="1" cellpadding="6">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Semester</th>
        <th>Credits</th>
        <th>Teachers</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>
        <td><?= $row['subject_id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['semester'] ?></td>
        <td><?= $row['credits'] ?></td>
        <td>
            <?= $row['teachers_list'] ? $row['teachers_list'] : "No teachers assigned" ?>
        </td>
        <td>
            <a href="edit.php?id=<?= $row['subject_id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['subject_id'] ?>">Delete</a>
        </td>
    </tr>

    <?php 
    } 
    ?>

</table>