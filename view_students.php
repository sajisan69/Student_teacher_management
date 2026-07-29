<?php
require_once 'db_connect.php';

// Accessible by both logged-in students and teachers (or publicly, per requirements)
$query = "
    SELECT s.id, s.full_name, s.email, s.phone, s.address, s.dob, t.full_name AS teacher_name
    FROM students s
    LEFT JOIN teachers t ON s.teacher_id = t.id
    ORDER BY s.full_name ASC
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Students</title>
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
    <h1>🧑‍🎓 Student Directory</h1>
    <p>Complete list of all enrolled students and their assigned teachers.</p>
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
                    <th>Address</th>
                    <th>Date of Birth</th>
                    <th>Assigned Teacher</th>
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
                            <td><?= htmlspecialchars($row['address'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['dob'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['teacher_name'] ?? 'Unassigned') ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;">No students found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</div>

</body>
</html>
