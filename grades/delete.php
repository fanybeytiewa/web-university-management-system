<?php
require_once __DIR__ . '/../config.php';

if (isset($_GET['id'])) {

    $stmt = mysqli_prepare($dbConn,
        "DELETE FROM grades WHERE grade_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $_GET['id']);

    mysqli_stmt_execute($stmt);

    echo "Grade deleted successfully.";
}

echo "<br><a href='grades-index.php'>🏠 Home</a>";
?>

<html>

<head>
    <title>Delete Grade</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>