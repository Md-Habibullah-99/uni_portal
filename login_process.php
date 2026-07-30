<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? 'student';

$_SESSION['login_role'] = $role;

if ($email === '' || $password === '') {
    $_SESSION['login_error'] = "Please fill in both email and password.";
    header("Location: login.php");
    exit();
}

$table = $role === 'teacher' ? 'Teachers' : 'Students';

$stmt = $conn->prepare("SELECT * FROM $table WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    // Passwords in this project are stored as plain text (per the seed data).
    if ($password === $row['pass']) {
        session_regenerate_id(true);
        $_SESSION['id']   = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $role;
        unset($_SESSION['login_role']);

        $stmt->close();
        $conn->close();

        header("Location: " . ($role === 'teacher' ? 'teacher_dashboard.php' : 'student_dashboard.php'));
        exit();
    }
}

$stmt->close();
$conn->close();

$_SESSION['login_error'] = "Invalid email or password for the selected role.";
header("Location: login.php");
exit();
?>
