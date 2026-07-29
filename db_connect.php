<?php
/**
 * db_connect.php
 * Establishes a MySQLi connection to the existing "university" database.
 * Assumes the following tables already exist:
 *
 *   teachers (id, full_name, email, password, phone, department, subject, qualification, created_at)
 *   students (id, full_name, email, password, phone, address, dob, teacher_id, created_at)
 *
 * Adjust the column names below (in the other PHP files) if your actual
 * schema differs slightly.
 */

// ---- Connection settings ----
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'university');

// Start session on every page that includes this file (auth pages need it)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
