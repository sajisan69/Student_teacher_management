<?php
require_once 'db_connect.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit;
}

$teacher_id = $_SESSION['teacher_id'];

// Fetch teacher details
$stmt = mysqli_prepare($conn, "SELECT * FROM teachers WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $teacher_id);
mysqli_stmt_execute($stmt);
$teacher = mysqli_stmt_get_result($stmt)->fetch_assoc();

if (!$teacher) {
    header("Location: teacher_login.php");
    exit;
}

// Fetch assigned students
$sstmt = mysqli_prepare($conn, "SELECT * FROM students WHERE teacher_id = ? ORDER BY full_name ASC");
mysqli_stmt_bind_param($sstmt, "i", $teacher_id);
mysqli_stmt_execute($sstmt);
$studentsResult = mysqli_stmt_get_result($sstmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="brand"><a href="index.php" style="color:#fff;">🎓 University Portal</a></div>
    <div class="nav-links">
        <a href="view_teachers.php">All Teachers</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="top-banner">
    <h1>Welcome, <?= htmlspecialchars($teacher['full_name']) ?> 👋</h1>
    <p>Here's your profile and the students currently assigned to you.</p>
</div>

<div class="page-wrapper">
<div class="content-area">

    <div class="dashboard-grid">
        <div class="info-card">
            <h3>👨‍🏫 My Details</h3>
            <div class="info-row"><span>Full Name</span><span><?= htmlspecialchars($teacher['full_name']) ?></span></div>
            <div class="info-row"><span>Email</span><span><?= htmlspecialchars($teacher['email']) ?></span></div>
            <div class="info-row"><span>Phone</span><span><?= htmlspecialchars($teacher['phone'] ?? '-') ?></span></div>
            <div class="info-row"><span>Department</span><span><?= htmlspecialchars($teacher['department'] ?? '-') ?></span></div>
            <div class="info-row"><span>Subject</span><span><?= htmlspecialchars($teacher['subject'] ?? '-') ?></span></div>
            <div class="info-row"><span>Qualification</span><span><?= htmlspecialchars($teacher['qualification'] ?? '-') ?></span></div>
            <div class="info-row"><span>Joined</span><span><?= htmlspecialchars($teacher['created_at'] ?? '-') ?></span></div>
        </div>

        <div class="info-card">
            <h3>📊 Quick Stats</h3>
            <div class="info-row"><span>Total Assigned Students</span><span><?= mysqli_num_rows($studentsResult) ?></span></div>
        </div>
    </div>

    <h3 class="page-title-dark" style="margin-top:35px;">🧑‍🎓 My Assigned Students</h3>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Date of Birth</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($studentsResult) > 0): ?>
                    <?php while ($s = mysqli_fetch_assoc($studentsResult)): ?>
                        <tr>
                            <td><?= $s['id'] ?></td>
                            <td><?= htmlspecialchars($s['full_name']) ?></td>
                            <td><?= htmlspecialchars($s['email']) ?></td>
                            <td><?= htmlspecialchars($s['phone'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($s['address'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($s['dob'] ?? '-') ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center;">No students assigned yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top:30px;">
        <a href="view_teachers.php" class="btn btn-teacher">View All Teachers →</a>
    </div>

</div>
</div>

</body>
</html>
