<?php
require_once __DIR__ . '/../config.php';
?>

<html>

<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>Add Student</h2>

<form method="POST">

    Faculty Number:<br>
    <input type="number" name="facultyNumber" required><br><br>

    First Name:<br>
    <input type="text" name="firstName" required><br><br>

    Surname:<br>
    <input type="text" name="surname"><br><br>

    Last Name:<br>
    <input type="text" name="lastName" required><br><br>

    Speciality:<br>
    <select name="speciality_id" required>
        <option value="">-- Select Speciality --</option>

        <?php
        $res = mysqli_query($dbConn, "SELECT id, name FROM specialities");

        while ($row = mysqli_fetch_assoc($res)) {
            echo "<option value='{$row['id']}'>{$row['name']}</option>";
        }
        ?>
    </select>

    <br><br>

    Course:<br>
    <select name="course" required>
        <option value="">-- Select Course --</option>
        <option value="1">1st year</option>
        <option value="2">2nd year</option>
        <option value="3">3rd year</option>
        <option value="4">4th year</option>
    </select>
    <br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    Address:<br>
    <input type="text" name="address"><br><br>

    <input type="submit" value="Add" name="add">
</form>

<br>
<a href="students-index.php">Back</a>

</html>

<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $facultyNumber = $_POST['facultyNumber'];
    $firstName = $_POST['firstName'];
    $surname = $_POST['surname'];
    $lastName = $_POST['lastName'];
    $speciality_id = (int)$_POST['speciality_id'];
    $course = (int)$_POST['course'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $stmt = mysqli_prepare($dbConn,
        "INSERT INTO students
        (facultyNumber, firstName, surname, lastName, speciality_id, course, email, address)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "isssiiss",
        $facultyNumber,
        $firstName,
        $surname,
        $lastName,
        $speciality_id,
        $course,
        $email,
        $address
    );

    mysqli_stmt_execute($stmt);

    echo "Student added!";
}
?>