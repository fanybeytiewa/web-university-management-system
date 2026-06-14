<html>

<head>
    <title>Add Department</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>


    <h2>Add Department</h2>

    <form method="POST">
        Name:
        <input type="text" name="name" required>

        <input type="submit" name="add" value="Add">
    </form>

    <br>
    <br><a href='dep-index.php'>🏠 Home</a>
</body>

</html>

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config.php';

if (isset($_POST['add'])) {

$stmt = mysqli_prepare($dbConn,
"INSERT INTO departments (name) VALUES (?)"
);

mysqli_stmt_bind_param($stmt, "s", $_POST['name']);
mysqli_stmt_execute($stmt);

echo "Department added!";
}
?>