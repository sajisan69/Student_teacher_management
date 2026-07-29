# University Management Portal

A pure HTML/CSS/PHP student-teacher management portal that connects to your
existing `university` MySQL database.

## Setup

1. Copy this folder to your PHP server's web root (e.g. `htdocs/` for XAMPP).
2. Open `db_connect.php` and update `DB_HOST`, `DB_USER`, `DB_PASS` if they
   differ from the defaults (`localhost` / `root` / empty password).
3. Make sure your `university` database has the tables described below.
4. Visit `index.php` in your browser.

## Assumed Table Structure

The app was built against these assumed columns. If your existing
`students` / `teachers` tables use different column names, adjust the
queries in the relevant PHP files to match.

```sql
CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30),
    department VARCHAR(100),
    subject VARCHAR(100),
    qualification VARCHAR(150),
    created_at DATETIME
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30),
    address TEXT,
    dob DATE,
    teacher_id INT,
    created_at DATETIME,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id)
);
```

## Files

| File                     | Purpose                                              |
|---------------------------|-------------------------------------------------------|
| `db_connect.php`          | MySQLi connection + session start                     |
| `style.css`                | Global styling (full-width, colorful, responsive)     |
| `index.php`                | Landing page with Login/Sign Up sections              |
| `student_signup.php`      | Student registration + dynamic teacher dropdown       |
| `teacher_signup.php`      | Teacher registration                                  |
| `student_login.php`       | Student authentication                                |
| `teacher_login.php`       | Teacher authentication                                 |
| `student_dashboard.php`   | Logged-in student's profile + assigned teacher details |
| `teacher_dashboard.php`   | Logged-in teacher's profile + assigned students table  |
| `view_students.php`       | Global directory of all students                       |
| `view_teachers.php`       | Global directory of all teachers                        |
| `logout.php`              | Destroys session for either role                        |

## Security Notes

- **Passwords are stored and checked as plain text** (no `password_hash()` /
  `password_verify()`), matching the imported `university.sql` dataset where
  every account's password column is literally `12345`. This is fine for a
  local demo/school project but is NOT safe for any real deployment — if you
  ever put this online, switch back to hashed passwords.
- All queries use prepared statements (`mysqli_prepare`) to prevent SQL injection.
- Output is escaped with `htmlspecialchars()` to prevent XSS.
