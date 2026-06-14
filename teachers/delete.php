<?php
require_once __DIR__ . '/../config.php';

if (isset($_GET['id'])) {

    $stmt = mysqli_prepare($dbConn,
        "DELETE FROM teachers WHERE teacher_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $_GET['id']);

    mysqli_stmt_execute($stmt);

    echo "Teacher deleted successfully.";
}

echo "<br><a href='teach-index.php'>🏠 Home</a>";
?>

<html>

<head>
    <title>Delete Teacher</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

</html>