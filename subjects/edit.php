<?php
require_once __DIR__ . '/../config.php';

$id = (int)$_GET['id'];

$stmt = mysqli_prepare($dbConn,
    "SELECT * FROM subjects WHERE subject_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = mysqli_prepare($dbConn,
        "UPDATE subjects SET name=?, semester=?, credits=? WHERE subject_id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "siii",
        $_POST['name'],
        $_POST['semester'],
        $_POST['credits'],
        $id
    );

    mysqli_stmt_execute($stmt);

    echo "Updated!";
}
?>

<html>

<head>
    <title>Edit Subject</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

</html>

<h2>Edit Subject</h2>

<form method="POST">
    Name:<br>
    <input type="text" name="name" value="<?= $data['name'] ?>"><br><br>

    Semester:<br>
    <input type="number" name="semester" value="<?= $data['semester'] ?>"><br><br>

    Credits:<br>
    <input type="number" name="credits" value="<?= $data['credits'] ?>"><br><br>

    <input type="submit" value="Save">
</form>

<br>
<a href="subjects-index.php">Back</a>