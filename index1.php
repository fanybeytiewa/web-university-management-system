<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>University System</title>
    <style>
    .container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .section {
        padding: 20px;
        background: white;
        border-radius: 14px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
    }

    a {
        display: block;
        margin: 6px 0;
    }

    .section a {
        display: flex;
        align-items: center;
        gap: 8px;

        padding: 12px 14px;
        margin: 8px 0;

        background: linear-gradient(135deg, #ffe6f0, #fff0f6);
        border: 1px solid #ffd1e1;

        border-radius: 10px;

        color: #ff3370;
        font-weight: 600;

        text-decoration: none;

        transition: all 0.25s ease;

        box-shadow: 0 2px 6px rgba(255, 77, 136, 0.05);
    }

    .section a:hover {
        background: linear-gradient(135deg, #ff4d88, #ff3370);
        color: white;

        transform: translateX(6px);

        box-shadow: 0 6px 14px rgba(255, 51, 112, 0.2);
    }

    h1 {
        /* "Snell Roundhand"*/
        font-family: "Palatino", serif;

        font-size: 3.1rem;
        font-weight: 500;
        text-align: center;
        color: #d46a8d;
        margin-top: 0px;
        margin-bottom: 25px;
        letter-spacing: 4px;
    }
    </style>
</head>

<body>

    <h1>University System 🎓</h1>

    <div class="container">

        <!-- CRUD -->
        <div class="section">
            <h2>🛠 Data Operations</h2>

            <a href="students/students-index.php">Students</a>
            <a href="teachers/teach-index.php">Teachers</a>
            <a href="subjects/subjects-index.php">Subjects</a>
            <a href="grades/grades-index.php">Grades</a>
            <a href="specialities/spec-index.php">Specialities</a>
            <a href="departments/dep-index.php">Departments</a>
        </div>

        <!-- SEARCH -->
        <div class="section">
            <h2>🔎 Searches</h2>

            <a href="searches/grades-by-student.php">Grades by Student</a>
            <a href="searches/grades-by-subject.php">Grades by Subject</a>
        </div>

        <!-- REPORTS -->
        <div class="section">
            <h2>📋 Reports</h2>

            <a href="reports/student-report.php">Academic Student Report</a>
            <a href="reports/teachers-by-subject.php">Teachers by Subject</a>
            <a href="reports/avg-by-spec-course.php">Average grade by Speciality & Course</a>
            <a href="reports/avg-by-subject.php">Average grade by Subject</a>
            <a href="reports/top-by-subject.php">TOP 3 Students by Subject</a>
            <a href="reports/diplomna-by-spec.php">Diplomna Eligible Students</a>
        </div>

    </div>

</body>

</html>