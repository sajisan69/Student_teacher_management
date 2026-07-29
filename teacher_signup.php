<?php
require_once 'db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name    = trim($_POST['full_name']);
    $email        = trim($_POST['email']);
    $password     = $_POST['password'];
    $phone        = trim($_POST['phone']);
    $department   = trim($_POST['department']);
    $subject      = trim($_POST['subject']);
    $qualification = trim($_POST['qualification']);

    if ($full_name === '' || $email === '' || $password === '') {
        $error = "Please fill in all required fields.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM teachers WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "An account with this email already exists.";
        } else {
            // NOTE: password stored as plain text (no hashing), per project setup.
            $stmt = mysqli_prepare($conn,
                "INSERT INTO teachers (full_name, email, password, phone, department, subject, qualification, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
            );
            mysqli_stmt_bind_param($stmt, "sssssss", $full_name, $email, $password, $phone, $department, $subject, $qualification);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Teacher account created successfully! You can now log in.";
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
<title>Teacher Sign Up</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="brand"><a href="index.php" style="color:#fff;">🎓 University Portal</a></div>
    <div class="nav-links">
        <a href="teacher_login.php">Teacher Login</a>
        <a href="index.php">Home</a>
    </div>
</div>

<div class="page-wrapper">
<div class="content-area">
    <div class="form-card">
        <h2>Teacher Sign Up</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="teacher_signup.php">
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
                <label>Department</label>
                <input type="text" name="department">
            </div>
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject">
            </div>
            <div class="form-group">
                <label>Qualification</label>
                <input type="text" name="qualification">
            </div>
            <button type="submit" class="submit-btn">Create Teacher Account</button>
        </form>

        <div class="alt-link">
            Already have an account? <a href="teacher_login.php">Login here</a>
        </div>
    </div>
</div>
</div>

</body>
</html>
