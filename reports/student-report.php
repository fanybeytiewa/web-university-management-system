<?php
require_once __DIR__ . '/../config.php';
?>

<html>

<head>
    <title>Student Report</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>🎓 Academic Student Report</h2>

<form method="GET">
    <select name="student_id" required>
        <option value="">-- Select Student --</option>

        <?php
        $res = mysqli_query($dbConn, "SELECT student_id, firstName, lastName FROM students");
        while ($s = mysqli_fetch_assoc($res)) {
            echo "<option value='{$s['student_id']}'>
                    {$s['firstName']} {$s['lastName']}
                  </option>";
        }
        ?>
    </select>

    <input type="submit" value="Show">
</form>

<hr>

<?php
if (isset($_GET['student_id'])) {

    $id = (int)$_GET['student_id'];

    // Student info + speciality
    $stmt = mysqli_prepare($dbConn, "
        SELECT students.*, specialities.name AS speciality_name
        FROM students
        JOIN specialities ON students.speciality_id = specialities.id
        WHERE students.student_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);

    echo "<h3>Student Info</h3>";
    echo "Name: {$student['firstName']} {$student['surname']} {$student['lastName']}<br>";
    echo "Faculty No: {$student['facultyNumber']}<br>";
    echo "Speciality: {$student['speciality_name']}<br>";
    echo "Course: {$student['course']}<br>";
    echo "Email: {$student['email']}<br>";

    echo "<hr>";

    // Grades
    $stmt = mysqli_prepare($dbConn, "
        SELECT subjects.name AS subject_name, grades.grade, grades.grade_date
        FROM grades
        JOIN subjects ON grades.subject_id = subjects.subject_id
        WHERE grades.student_id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    echo "<h3>Grades</h3>";

    echo "<table border='1' cellpadding='5'>
    <tr>
        <th>Subject</th>
        <th>Grade</th>
        <th>Date</th>
    </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['subject_name']}</td>
            <td>{$row['grade']}</td>
            <td>{$row['grade_date']}</td>
        </tr>";
    }

    echo "</table>";
}
?>

<br>
<a href="../index1.php">🏠 Home</a>