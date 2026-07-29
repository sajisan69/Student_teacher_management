<?php
require_once 'db_connect.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

// Fetch student details
$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$student = mysqli_stmt_get_result($stmt)->fetch_assoc();

if (!$student) {
    header("Location: student_login.php");
    exit;
}

// Fetch assigned teacher details
$teacher = null;
if (!empty($student['teacher_id'])) {
    $tstmt = mysqli_prepare($conn, "SELECT * FROM teachers WHERE id = ?");
    mysqli_stmt_bind_param($tstmt, "i", $student['teacher_id']);
    mysqli_stmt_execute($tstmt);
    $teacher = mysqli_stmt_get_result($tstmt)->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="brand"><a href="index.php" style="color:#fff;">🎓 University Portal</a></div>
    <div class="nav-links">
        <a href="view_students.php">All Students</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="top-banner">
    <h1>Welcome, <?= htmlspecialchars($student['full_name']) ?> 👋</h1>
    <p>Here's an overview of your student profile and assigned teacher.</p>
</div>

<div class="page-wrapper">
<div class="content-area">

    <div class="dashboard-grid">

        <!-- Student Info -->
        <div class="info-card">
            <h3>🧑‍🎓 My Details</h3>
            <div class="info-row"><span>Full Name</span><span><?= htmlspecialchars($student['full_name']) ?></span></div>
            <div class="info-row"><span>Email</span><span><?= htmlspecialchars($student['email']) ?></span></div>
            <div class="info-row"><span>Phone</span><span><?= htmlspecialchars($student['phone'] ?? '-') ?></span></div>
            <div class="info-row"><span>Date of Birth</span><span><?= htmlspecialchars($student['dob'] ?? '-') ?></span></div>
            <div class="info-row"><span>Address</span><span><?= htmlspecialchars($student['address'] ?? '-') ?></span></div>
            <div class="info-row"><span>Joined</span><span><?= htmlspecialchars($student['created_at'] ?? '-') ?></span></div>
        </div>

        <!-- Assigned Teacher Info -->
        <div class="info-card">
            <h3>👨‍🏫 My Assigned Teacher</h3>
            <?php if ($teacher): ?>
                <div class="info-row"><span>Full Name</span><span><?= htmlspecialchars($teacher['full_name']) ?></span></div>
                <div class="info-row"><span>Email</span><span><?= htmlspecialchars($teacher['email']) ?></span></div>
                <div class="info-row"><span>Phone</span><span><?= htmlspecialchars($teacher['phone'] ?? '-') ?></span></div>
                <div class="info-row"><span>Department</span><span><?= htmlspecialchars($teacher['department'] ?? '-') ?></span></div>
                <div class="info-row"><span>Subject</span><span><?= htmlspecialchars($teacher['subject'] ?? '-') ?></span></div>
                <div class="info-row"><span>Qualification</span><span><?= htmlspecialchars($teacher['qualification'] ?? '-') ?></span></div>
            <?php else: ?>
                <p>No teacher currently assigned.</p>
            <?php endif; ?>
        </div>

    </div>

    <div style="margin-top:30px;">
        <a href="view_students.php" class="btn btn-student">View All Students →</a>
    </div>

</div>
</div>

</body>
</html>
