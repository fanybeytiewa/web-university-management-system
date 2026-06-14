<?php
require_once __DIR__ . '/../config.php';
?>

<html>

<head>
    <title>Teachers By Subject</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

</html>

<h2>👨‍🏫 Teachers By Subject</h2>

<form method="GET">

    <label>Select Subject:</label><br>

    <select name="subject_id" required>
        <option value="">-- Choose Subject --</option>

        <?php
        $subjects = mysqli_query($dbConn, "SELECT subject_id, name FROM subjects");

        while ($s = mysqli_fetch_assoc($subjects)) {
            echo "<option value='{$s['subject_id']}'>{$s['name']}</option>";
        }
        ?>

    </select>

    <br><br>

    <input type="submit" value="Search">
</form>

<hr>

<?php
if (isset($_GET['subject_id'])) {

    $subject_id = (int)$_GET['subject_id'];

    $stmt = mysqli_prepare($dbConn,
        "SELECT
            teachers.name AS teacher_name,
            teachers.degree,
            teachers.email,
            departments.name AS department_name,
            subjects.name AS subject_name
        FROM teacher_subjects
        JOIN teachers ON teacher_subjects.teacher_id = teachers.teacher_id
        JOIN subjects ON teacher_subjects.subject_id = subjects.subject_id
        JOIN departments ON teachers.department_id = departments.id
        WHERE subjects.subject_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $subject_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    echo "<table border='1' cellpadding='5'>";

    echo "
    <tr>
        <th>Teacher</th>
        <th>Degree</th>
        <th>Email</th>
        <th>Department</th>
        <th>Subject</th>
    </tr>";

    while ($row = mysqli_fetch_assoc($result)) {

        echo "
        <tr>
            <td>{$row['teacher_name']}</td>
            <td>{$row['degree']}</td>
            <td>{$row['email']}</td>
            <td>{$row['department_name']}</td>
            <td>{$row['subject_name']}</td>
        </tr>";
    }

    echo "</table>";
}
?>

<br>
<a href="../index1.php">🏠 Home</a>