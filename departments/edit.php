<?php

require_once __DIR__ . '/../config.php';

$id = $_GET['id'];

$stmt = mysqli_prepare($dbConn,
    "SELECT * FROM departments WHERE id=?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $stmt = mysqli_prepare($dbConn,
        "UPDATE departments SET name=? WHERE id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $_POST['name'],
        $id
    );

    mysqli_stmt_execute($stmt);

    echo "Updated!";
}
?>

<html>

<head>
    <title>Edit Department</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>Edit Department</h2>

<form method="POST">
    Name:
    <input type="text" name="name" value="<?= $row['name'] ?>">

    <input type="submit" name="update" value="Update">
</form>

<br>
<br><a href='dep-index.php'>🏠 Home</a>