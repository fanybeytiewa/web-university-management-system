<?php
require_once __DIR__ . '/../config.php';

if (isset($_GET['id'])) {

    $stmt = mysqli_prepare($dbConn,
        "DELETE FROM subjects WHERE subject_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $_GET['id']);

    mysqli_stmt_execute($stmt);

    echo "Subject deleted successfully.";
}

echo "<br><a href='subjects-index.php'>🏠 Home</a>";
?>

<html>

<head>
    <title>Delete Subject</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>