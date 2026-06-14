<?php
require_once __DIR__ . '/../config.php';

$id = (int)$_GET['id'];

$stmt = mysqli_prepare($dbConn,
    "SELECT name, degree, phoneNumber, email, department_id
     FROM teachers WHERE teacher_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $degree = $_POST['degree'];
    $phone = $_POST['phoneNumber'];
    $email = $_POST['email'];
    $department_id = (int)$_POST['department_id'];

    $stmt = mysqli_prepare($dbConn,
        "UPDATE teachers
         SET name=?, degree=?, phoneNumber=?, email=?, department_id=?
         WHERE teacher_id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssii",
        $name, $degree, $phone, $email, $department_id, $id
    );

    mysqli_stmt_execute($stmt);

    echo "Updated!";
}
?>

<html>

<head>
    <title>Edit Teacher</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>Edit Teacher</h2>

<form method="POST">
    Name:<br>
    <input type="text" name="name" value="<?= $data['name'] ?>"><br><br>

    Degree:<br>
    <input type="text" name="degree" value="<?= $data['degree'] ?>"><br><br>

    Phone:<br>
    <input type="text" name="phoneNumber" value="<?= $data['phoneNumber'] ?>"><br><br>

    Email:<br>
    <input type="email" name="email" value="<?= $data['email'] ?>"><br><br>

    Department ID:<br>
    <input type="number" name="department_id" value="<?= $data['department_id'] ?>"><br><br>

    <input type="submit" value="Save">
</form>

<br>
<a href="teach-index.php">Back</a>