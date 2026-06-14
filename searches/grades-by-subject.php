<?php
require_once __DIR__ . '/../config.php';
?>

<html>

<head>
    <title>Search Grades By Subject</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>🔎 Search Grades By Subject</h2>

<form method="GET">

    Subject:<br>

    <select name="subject_id" required>

        <option value="">-- Select Subject --</option>

        <?php
        $subjects = mysqli_query($dbConn,
            "SELECT subject_id, name FROM subjects"
        );

        while ($s = mysqli_fetch_assoc($subjects)) {

            echo "<option value='{$s['subject_id']}'>
                    {$s['name']}
                  </option>";
        }
        ?>

    </select>

    <br><br>

    <input type="submit" value="Search">
</form>

<hr>

<?php

if (isset($_GET['subject_id'])) {

    $subject_id = (int)$_GET['subject_id'];

    $stmt = mysqli_prepare($dbConn,
    "SELECT
        students.firstName,
        students.lastName,
        subjects.name AS subject_name,
        grades.grade,
        grades.grade_date
    FROM grades
    JOIN students ON grades.student_id = students.student_id
    JOIN subjects ON grades.subject_id = subjects.subject_id
    WHERE subjects.subject_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $subject_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    echo "<table border='1' cellpadding='5'>";

    echo "
    <tr>
        <th>Student</th>
        <th>Subject</th>
        <th>Grade</th>
        <th>Date</th>
    </tr>";

    while ($row = mysqli_fetch_assoc($result)) {

        echo "
        <tr>
            <td>{$row['firstName']} {$row['lastName']}</td>
            <td>{$row['subject_name']}</td>
            <td>{$row['grade']}</td>
            <td>{$row['grade_date']}</td>
        </tr>";
    }

    echo "</table>";
}
?>

<br>
<a href="../index1.php">🏠 Home</a>