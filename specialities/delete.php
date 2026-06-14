<?php
require_once __DIR__ . '/../config.php';

$id = $_GET['id'];

$stmt = mysqli_prepare($dbConn,
    "DELETE FROM specialities WHERE id=?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

echo "Deleted!";
echo "<br><a href='spec-index.php'>🏠 Home</a>";
?>

<html>

<head>
    <title>Delete Speciality</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>