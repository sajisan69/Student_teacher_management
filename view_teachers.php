<?php
require_once 'db_connect.php';

$query = "
    SELECT t.id, t.full_name, t.email, t.phone, t.department, t.subject, t.qualification,
           COUNT(s.id) AS student_count
    FROM teachers t
    LEFT JOIN students s ON s.teacher_id = t.id
    GROUP BY t.id
    ORDER BY t.full_name ASC
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Teachers</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="brand"><a href="index.php" style="color:#fff;">🎓 University Portal</a></div>
    <div class="nav-links">
        <?php if (isset($_SESSION['student_id'])): ?>
            <a href="student_dashboard.php">My Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php elseif (isset($_SESSION['teacher_id'])): ?>
            <a href="teacher_dashboard.php">My Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="index.php">Home</a>
        <?php endif; ?>
    </div>
</div>

<div class="top-banner">
    <h1>👨‍🏫 Teacher Directory</h1>
    <p>Complete list of all teachers and the number of students they mentor.</p>
</div>

<div class="page-wrapper">
<div class="content-area">

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Department</th>
                    <th>Subject</th>
                    <th>Qualification</th>
                    <th># Students</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['department'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['subject'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['qualification'] ?? '-') ?></td>
                            <td><?= $row['student_count'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center;">No teachers found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</div>

</body>
</html>
