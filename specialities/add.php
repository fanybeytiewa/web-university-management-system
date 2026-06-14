<html>

<head>
    <title>Add Speciality</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>

    <h2>Add Speciality</h2>

    <form method="POST">
        Name: <input name="name">
        <input type="submit" value="Add" name="add">
    </form>
    <br>
    <br><a href='spec-index.php'>🏠 Home</a>
</body>

</html>

<?php
require_once __DIR__ . '/../config.php';

if (isset($_POST['add'])) {

    $stmt = mysqli_prepare($dbConn,
        "INSERT INTO specialities (name) VALUES (?)"
    );

    mysqli_stmt_bind_param($stmt, "s", $_POST['name']);
    mysqli_stmt_execute($stmt);

    echo "Added!";
}
?>