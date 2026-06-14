<?php
require_once __DIR__ . '/../config.php';

$id = (int)$_GET['id'];

$stmt = mysqli_prepare($dbConn, "SELECT name FROM specialities WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];

    $stmt = mysqli_prepare($dbConn,
        "UPDATE specialities SET name = ? WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "si", $name, $id);
    mysqli_stmt_execute($stmt);

    echo "Updated!";
}
?>


<html>

<head>
    <title>Edit Speciality</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>Edit Speciality</h2>

<form method="POST">
    Name:<br>
    <input type="text" name="name" value="<?= $data['name'] ?>" required><br><br>
    <input type="submit" value="Save">
</form>

<br>
<a href="spec-index.php">Back</a>