<?php
require_once __DIR__ . '/../config.php';

if (isset($_GET['id'])) {

    $stmt = mysqli_prepare($dbConn,
        "DELETE FROM departments WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $_GET['id']);

    mysqli_stmt_execute($stmt);

    echo "Department deleted successfully.";
}
echo "<br><a href='dep-index.php'>🏠 Home</a>";
?>

<html>

<head>
    <title>Delete Department</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

</body>

</html>