<?php
require_once __DIR__ . '/../config.php';
?>

<html>

<head>
    <title>Diploma Eligible Students</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<h2>🎓 Diploma Eligible Students (AVG > 5.00)</h2>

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

    <input type="submit" value="Show">
</form>

<hr>

<?php
if (isset($_GET['speciality_id'])) {

    $stmt = mysqli_prepare($dbConn,
        "SELECT
            students.firstName,
            students.lastName,
            students.course,
            specialities.name AS speciality_name,
            AVG(grades.grade) AS avg_grade
        FROM students
        JOIN specialities ON students.speciality_id = specialities.id
        JOIN grades ON students.student_id = grades.student_id
        WHERE students.speciality_id = ?
        GROUP BY students.student_id
        HAVING AVG(grades.grade) > 5
        ORDER BY avg_grade DESC"
    );

    mysqli_stmt_bind_param($stmt, "i", $_GET['speciality_id']);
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
            <td>" . round($row['avg_grade'], 2) . "</td>
        </tr>";
    }

    echo "</table>";
}
?>

<br>
<a href="../index1.php">🏠 Home</a>