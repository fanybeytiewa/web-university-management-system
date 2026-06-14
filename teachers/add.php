<?php
require_once __DIR__ . '/../config.php';
?>

<html>

<head>
    <title>Add Teacher</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>Add Teacher</h2>

<form method="POST">

    Name:<br>
    <input type="text" name="name" required><br><br>

    Degree:<br>
    <input type="text" name="degree"><br><br>

    Phone:<br>
    <input type="text" name="phoneNumber" required><br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    Department:<br>
    <select name="department_id" required>
        <option value="">-- Select Department --</option>

        <?php
        $res = mysqli_query($dbConn, "SELECT id, name FROM departments");

        while ($row = mysqli_fetch_assoc($res)) {
            echo "<option value='{$row['id']}'>{$row['name']}</option>";
        }
        ?>

    </select>

    <br><br>

    <input type="submit" value="Add">
</form>

</html>

<br>
<a href="teach-index.php">Back</a>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $degree = $_POST['degree'];
    $phone = $_POST['phoneNumber'];
    $email = $_POST['email'];
    $department_id = (int)$_POST['department_id'];

    $stmt = mysqli_prepare($dbConn,
        "INSERT INTO teachers (name, degree, phoneNumber, email, department_id)
         VALUES (?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssi",
        $name, $degree, $phone, $email, $department_id
    );

    mysqli_stmt_execute($stmt);

    echo "Teacher added!";
}
?>