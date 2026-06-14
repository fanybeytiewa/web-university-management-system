<?php
require_once __DIR__ . '/../config.php';
?>

<html>

<head>
    <title>Top Students By Subject</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>🏆 Top 3 Students By Subject</h2>

<form method="GET">

    <label>Select Subject:</label><br>

    <select name="subject_id" required>
        <option value="">-- Choose Subject --</option>

        <?php
        $res = mysqli_query($dbConn, "SELECT subject_id, name FROM subjects");

        while ($s = mysqli_fetch_assoc($res)) {
            echo "<option value='{$s['subject_id']}'>{$s['name']}</option>";
        }
        ?>
    </select>

    <br><br>

    <input type="submit" value="Show Top 3">
</form>

<hr>

<?php
if (isset($_GET['subject_id'])) {

    $stmt = mysqli_prepare($dbConn,
        "SELECT
            students.firstName,
            students.lastName,
            specialities.name AS speciality_name,
            AVG(grades.grade) AS avg_grade
        FROM grades
        JOIN students ON grades.student_id = students.student_id
        JOIN specialities ON students.speciality_id = specialities.id
        WHERE grades.subject_id = ?
        GROUP BY students.student_id
        ORDER BY avg_grade DESC
        LIMIT 3"
    );

    mysqli_stmt_bind_param($stmt, "i", $_GET['subject_id']);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    echo "<table border='1' cellpadding='5'>";

    echo "
    <tr>
        <th>Student</th>
        <th>Speciality</th>
        <th>Average Grade</th>
    </tr>";

    while ($row = mysqli_fetch_assoc($result)) {

        echo "
        <tr>
            <td>{$row['firstName']} {$row['lastName']}</td>
            <td>{$row['speciality_name']}</td>
            <td>" . round($row['avg_grade'], 2) . "</td>
        </tr>";
    }

    echo "</table>";
}
?>

<br>
<a href="../index1.php">🏠 Home</a>