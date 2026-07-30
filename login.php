<?php
session_start();

$error = null;
if (isset($_SESSION['login_error'])) {
    $error = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}

$success = null;
if (isset($_SESSION['signup_success'])) {
    $success = $_SESSION['signup_success'];
    unset($_SESSION['signup_success']);
}

$prefill_role = $_SESSION['login_role'] ?? 'student';
unset($_SESSION['login_role']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - University Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="brand">
        <h1>🎓 University Portal</h1>
        <span>Welcome back! Please sign in.</span>
    </div>

    <div class="card">
        <h2>Login</h2>
        <p class="subtitle">Access your student or teacher dashboard.</p>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <div class="role-toggle">
                <input type="radio" name="role" id="role-student" value="student" <?php echo $prefill_role === 'student' ? 'checked' : ''; ?>>
                <label for="role-student">🎓 Student</label>

                <input type="radio" name="role" id="role-teacher" value="teacher" <?php echo $prefill_role === 'teacher' ? 'checked' : ''; ?>>
                <label for="role-teacher">👩‍🏫 Teacher</label>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="email">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
            </div>

            <button type="submit">Log In</button>
        </form>

        <div class="link-row">
            Don't have an account? <a href="signup.php">Register here</a>
        </div>
    </div>

</body>
</html>
