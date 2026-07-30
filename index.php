<?php
session_start();

// If already logged in, go straight to the right dashboard
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'student') {
        header("Location: student_dashboard.php");
        exit();
    } elseif ($_SESSION['role'] === 'teacher') {
        header("Location: teacher_dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="brand">
        <h1>🎓 University Portal</h1>
        <span>Student &amp; Teacher account center</span>
    </div>

    <div class="card" style="text-align:center;">
        <h2>Welcome</h2>
        <p class="subtitle">Log in to your account or create a new one to get started.</p>

        <a href="login.php" class="btn" style="margin-bottom:12px;">Login</a>
        <a href="signup.php" class="btn btn-outline">Sign Up</a>
    </div>

</body>
</html>
