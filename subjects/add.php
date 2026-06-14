<?php
require_once __DIR__ . '/../config.php';

?>

<html>

<head>
    <title>Add Subject</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
    .teacher-row {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        margin-bottom: 12px;
        background: none !important;
        /* Премахва фонове, ако има такива */
        width: 100%;
    }

    .teacher-row input[type="checkbox"] {
        width: auto !important;
        /* Спира евентуално разпъване */
        margin: 0 !important;
        cursor: pointer;
    }

    .teacher-row span {
        display: inline-block !important;
    }
    </style>
</head>

<body>

    <h2>➕ Add Subject</h2>

    <form method="POST">

        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Semester:</label><br>
        <input type="number" name="semester" required><br><br>

        <label>Credits:</label><br>
        <input type="number" name="credits" required><br><br>

        <h3>👨‍🏫 Assign Teachers</h3>

        <?php
    $teachers = mysqli_query($dbConn, "SELECT teacher_id, name FROM teachers");

while ($t = mysqli_fetch_assoc($teachers)) {
   echo "<div class='teacher-row'>
    <label>
        <input type='checkbox' name='teachers[]' value='{$t['teacher_id']}'>
        <span>{$t['name']}</span>
    </label>
  </div>";
}
    ?>

        <br>

        <input type="submit" value="Add Subject">
    </form>

    <br>
    <a href="subjects-index.php">🏠 Back</a>

</body>

</html>

<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $semester = (int)$_POST['semester'];
    $credits = (int)$_POST['credits'];

    $stmt = mysqli_prepare($dbConn,
        "INSERT INTO subjects (name, semester, credits) VALUES (?, ?, ?)"
    );

    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($dbConn));
    }

    mysqli_stmt_bind_param($stmt, "sii", $name, $semester, $credits);
    mysqli_stmt_execute($stmt);

    $subject_id = mysqli_insert_id($dbConn);

    if (!empty($_POST['teachers'])) {

        foreach ($_POST['teachers'] as $teacher_id) {

            $stmt2 = mysqli_prepare($dbConn,
                "INSERT INTO teacher_subjects (teacher_id, subject_id)
                 VALUES (?, ?)"
            );

            mysqli_stmt_bind_param($stmt2, "ii", $teacher_id, $subject_id);
            mysqli_stmt_execute($stmt2);
        }
    }

    echo "Subject added successfully!";
}
?>