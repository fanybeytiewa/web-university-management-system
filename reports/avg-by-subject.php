<?php
require_once __DIR__ . '/../config.php';
?>

<html>

<head>
    <title>Average Grade By Subject</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<h2>📘 Average Grade By Subject</h2>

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

    <input type="submit" value="Show">
</form>

<hr>

<?php
if (isset($_GET['subject_id'])) {

    $stmt = mysqli_prepare($dbConn,
        "SELECT
            subjects.name AS subject_name,
            AVG(grades.grade) AS average_grade
        FROM grades
        JOIN subjects ON grades.subject_id = subjects.subject_id
        WHERE subjects.subject_id = ?
        GROUP BY subjects.subject_id"
    );

    mysqli_stmt_bind_param($stmt, "i", $_GET['subject_id']);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        echo "<h3>Subject: {$row['subject_name']}</h3>";
        echo "<h3>Average Grade: " . round($row['average_grade'], 2) . "</h3>";
    } else {
        echo "No grades found for this subject.";
    }
}
?>

<br>
<a href="../index1.php">🏠 Home</a>