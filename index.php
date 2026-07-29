<?php require_once 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>University Management Portal</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="brand">🎓 University Portal</div>
    <div class="nav-links">
        <a href="view_students.php">Students Directory</a>
        <a href="view_teachers.php">Teachers Directory</a>
    </div>
</div>

<div class="hero">
    <h1>Student &amp; Teacher Management Portal</h1>
    <p>One place to manage enrollment, assignments, and academic records.</p>
</div>

<div class="portal-grid">

    <!-- LOGIN SECTION -->
    <div class="portal-card">
        <h2>🔐 Login</h2>
        <div class="btn-group">
            <a href="student_login.php" class="btn btn-student">Login as Student</a>
            <a href="teacher_login.php" class="btn btn-teacher">Login as Teacher</a>
        </div>
    </div>

    <!-- SIGN UP SECTION -->
    <div class="portal-card">
        <h2>📝 Sign Up</h2>
        <div class="btn-group">
            <a href="student_signup.php" class="btn btn-outline-student">Sign Up as Student</a>
            <a href="teacher_signup.php" class="btn btn-outline-teacher">Sign Up as Teacher</a>
        </div>
    </div>

</div>

</body>
</html>
