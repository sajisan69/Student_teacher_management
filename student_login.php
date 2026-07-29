<?php
require_once 'db_connect.php';

// Already logged in? redirect
if (isset($_SESSION['student_id'])) {
    header("Location: student_dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, full_name, password FROM students WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        // NOTE: plain-text password comparison (no hashing), per project setup.
        if ($password === $row['password']) {
            $_SESSION['student_id']   = $row['id'];
            $_SESSION['student_name'] = $row['full_name'];
            header("Location: student_dashboard.php");
            exit;
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No student account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="brand"><a href="index.php" style="color:#fff;">🎓 University Portal</a></div>
    <div class="nav-links">
        <a href="student_signup.php">Student Sign Up</a>
        <a href="index.php">Home</a>
    </div>
</div>

<div class="page-wrapper">
<div class="content-area">
    <div class="form-card">
        <h2>Student Login</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="student_login.php">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="submit-btn">Login</button>
        </form>

        <div class="alt-link">
            Don't have an account? <a href="student_signup.php">Sign up here</a>
        </div>
    </div>
</div>
</div>

</body>
</html>
