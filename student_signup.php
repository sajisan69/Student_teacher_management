<?php
require_once 'db_connect.php';

$error = '';
$success = '';

// Fetch teachers for the dropdown
$teachers = [];
$teacherResult = mysqli_query($conn, "SELECT id, full_name, department FROM teachers ORDER BY full_name ASC");
if ($teacherResult) {
    while ($row = mysqli_fetch_assoc($teacherResult)) {
        $teachers[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];
    $phone     = trim($_POST['phone']);
    $address   = trim($_POST['address']);
    $dob       = $_POST['dob'];
    $teacher_id = intval($_POST['teacher_id']);

    if ($full_name === '' || $email === '' || $password === '' || $teacher_id <= 0) {
        $error = "Please fill in all required fields and select a teacher.";
    } else {
        // check duplicate email
        $check = mysqli_prepare($conn, "SELECT id FROM students WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "An account with this email already exists.";
        } else {
            // NOTE: password stored as plain text (no hashing), per project setup.
            $stmt = mysqli_prepare($conn,
                "INSERT INTO students (full_name, email, password, phone, address, dob, teacher_id, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
            );
            mysqli_stmt_bind_param($stmt, "ssssssi", $full_name, $email, $password, $phone, $address, $dob, $teacher_id);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Account created successfully! You can now log in.";
            } else {
                $error = "Something went wrong: " . mysqli_error($conn);
            }
        }
        mysqli_stmt_close($check);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Sign Up</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="brand"><a href="index.php" style="color:#fff;">🎓 University Portal</a></div>
    <div class="nav-links">
        <a href="student_login.php">Student Login</a>
        <a href="index.php">Home</a>
    </div>
</div>

<div class="page-wrapper">
<div class="content-area">
    <div class="form-card">
        <h2>Student Sign Up</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="student_signup.php">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone">
            </div>
            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob">
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Assign Teacher</label>
                <select name="teacher_id" required>
                    <option value="">-- Select a Teacher --</option>
                    <?php foreach ($teachers as $t): ?>
                        <option value="<?= $t['id'] ?>">
                            <?= htmlspecialchars($t['full_name']) ?>
                            <?= $t['department'] ? ' (' . htmlspecialchars($t['department']) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="submit-btn">Create Student Account</button>
        </form>

        <div class="alt-link">
            Already have an account? <a href="student_login.php">Login here</a>
        </div>
    </div>
</div>
</div>

</body>
</html>
