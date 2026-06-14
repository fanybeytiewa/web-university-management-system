<?php
require_once __DIR__ . '/../config.php';

$message = "";

/* LOAD DATA */
$stmt = mysqli_prepare($dbConn,
    "SELECT * FROM students WHERE student_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $_GET['id']);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

/* UPDATE */
if (isset($_POST['update'])) {

    $stmt = mysqli_prepare($dbConn,
        "UPDATE students SET
        facultyNumber=?,
        firstName=?,
        surname=?,
        lastName=?,
        speciality_id=?,
        course=?,
        email=?,
        address=?
        WHERE student_id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "issssissi",
        $_POST['facultyNumber'],
        $_POST['firstName'],
        $_POST['surname'],
        $_POST['lastName'],
        $_POST['speciality_id'],
        $_POST['course'],
        $_POST['email'],
        $_POST['address'],
        $_GET['id']
    );

    mysqli_stmt_execute($stmt);

    $message = "Updated successfully!";
}
?>

<html>

<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>Edit Student</h2>

<?php if ($message) echo "<p>$message</p>"; ?>

<form method="POST">

    Faculty Number:
    <input name="facultyNumber" value="<?= $student['facultyNumber'] ?>"><br>

    First Name:
    <input name="firstName" value="<?= $student['firstName'] ?>"><br>

    Surname:
    <input name="surname" value="<?= $student['surname'] ?>"><br>

    Last Name:
    <input name="lastName" value="<?= $student['lastName'] ?>"><br>

    Speciality ID:
    <input name="speciality_id" value="<?= $student['speciality_id'] ?>"><br>

    Course:
    <input name="course" value="<?= $student['course'] ?>"><br>

    Email:
    <input name="email" value="<?= $student['email'] ?>"><br>

    Address:
    <input name="address" value="<?= $student['address'] ?>"><br>

    <input type="submit" name="update" value="Update">

</form>

<br>
<br><a href='students-index.php'>🏠 Home</a>