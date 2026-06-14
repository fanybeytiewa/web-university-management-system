<?php
require_once __DIR__ . '/../config.php';
?>
<html>

<head>
    <title>Average Success By Speciality & Course</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<h2>📊 Average Success By Speciality & Course</h2>

<form method="GET">

    <label>Speciality:</label><br>
    <select name="speciality_id" required>
        <option value="">-- Select Speciality --</option>

        <?php
        $res = mysqli_query($dbConn, "SELECT id, name FROM specialities");
        while ($s = mysqli_fetch_assoc($res)) {
            echo "<option value='{$s['id']}'>{$s['name']}</option>";
        }
        ?>
    </select>

    <br><br>

    <label>Course:</label><br>
    <select name="course" required>
        <option value="">-- Select Course --</option>
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
    </select>

    <br><br>

    <input type="submit" value="Show">
</form>

<hr>

<?php
if (isset($_GET['speciality_id'], $_GET['course'])) {

    $stmt = mysqli_prepare($dbConn,
        "SELECT
            students.student_id,
            students.firstName,
            students.lastName,
            students.course,
            specialities.name AS speciality_name,
            AVG(grades.grade) AS average_grade
        FROM students
        JOIN specialities ON students.speciality_id = specialities.id
        JOIN grades ON students.student_id = grades.student_id
        WHERE students.speciality_id = ? AND students.course = ?
        GROUP BY students.student_id
        ORDER BY average_grade DESC"
    );

    mysqli_stmt_bind_param($stmt, "ii", $_GET['speciality_id'], $_GET['course']);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    echo "<table border='1' cellpadding='5'>";

    echo "
    <tr>
        <th>Student</th>
        <th>Speciality</th>
        <th>Course</th>
        <th>Average Grade</th>
    </tr>";

    while ($row = mysqli_fetch_assoc($result)) {

        echo "
        <tr>
            <td>{$row['firstName']} {$row['lastName']}</td>
            <td>{$row['speciality_name']}</td>
            <td>{$row['course']}</td>
            <td>" . round($row['average_grade'], 2) . "</td>
        </tr>";
    }

    echo "</table>";
}
?>

<br>
<a href="../index1.php">🏠 Home</a>