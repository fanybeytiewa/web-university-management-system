<?php
require_once __DIR__ . '/../config.php';
?>

<html>

<head>
    <title>Add Grade</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<h2>Add Grade</h2>

<form method="POST">

    Student:<br>
    <select name="student_id" required>
        <option value="">-- Select Student --</option>
        <?php
        $students = mysqli_query($dbConn,
            "SELECT student_id, firstName, lastName FROM students"
        );

        while ($s = mysqli_fetch_assoc($students)) {
            echo "<option value='{$s['student_id']}'>
                    {$s['firstName']} {$s['lastName']}
                  </option>";
        }
        ?>
    </select>

    <br><br>

    Subject:<br>
    <select name="subject_id" required>
        <option value="">-- Select Subject --</option>
        <?php
        $subjects = mysqli_query($dbConn,
            "SELECT subject_id, name FROM subjects"
        );

        while ($sub = mysqli_fetch_assoc($subjects)) {
            echo "<option value='{$sub['subject_id']}'>{$sub['name']}</option>";
        }
        ?>
    </select>

    <br><br>

    Grade:<br>
    <select name="grade" required>
        <option value="">-- Select Grade --</option>
        <option value="2.00">2 (Fail)</option>
        <option value="3.00">3 (Average)</option>
        <option value="4.00">4 (Good)</option>
        <option value="5.00">5 (Very Good)</option>
        <option value="6.00">6 (Excellent)</option>
    </select>
    <br><br>

    Date:<br>
    <input type="date" name="grade_date" required><br><br>

    <input type="submit" value="Add">
</form>

<br>
<a href="grades-index.php">Back</a>

</html>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = (int)$_POST['student_id'];
    $subject_id = (int)$_POST['subject_id'];
    $grade = (float)$_POST['grade'];
    $grade_date = $_POST['grade_date'];

    $stmt = mysqli_prepare($dbConn,
        "INSERT INTO grades (student_id, subject_id, grade, grade_date)
         VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "iids",
        $student_id,
        $subject_id,
        $grade,
        $grade_date
    );

    mysqli_stmt_execute($stmt);

    echo "Grade added!";
}
?>