<?php
require_once __DIR__ . '/../config.php';

$id = (int)$_GET['id'];

$stmt = mysqli_prepare($dbConn,
    "SELECT * FROM grades WHERE grade_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = mysqli_prepare($dbConn,
        "UPDATE grades SET student_id=?, subject_id=?, grade=?, grade_date=? WHERE grade_id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "iidsi",
        $_POST['student_id'],
        $_POST['subject_id'],
        $_POST['grade'],
        $_POST['grade_date'],
        $id
    );

    mysqli_stmt_execute($stmt);

    echo "Updated!";
}
?>

<html>

<head>
    <title>Edit Grade</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

</html>

<h2>Edit Grade</h2>

<form method="POST">
    Student ID:<br>
    <input type="number" name="student_id" value="<?= $data['student_id'] ?>"><br><br>

    Subject ID:<br>
    <input type="number" name="subject_id" value="<?= $data['subject_id'] ?>"><br><br>

    Grade:<br>
    <input type="text" name="grade" value="<?= $data['grade'] ?>"><br><br>

    Date:<br>
    <input type="date" name="grade_date" value="<?= $data['grade_date'] ?>"><br><br>

    <input type="submit" value="Save">
</form>

<br>
<a href="grades-index.php">Back</a>