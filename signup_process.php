<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: signup.php");
    exit();
}

$role     = $_POST['role'] ?? '';
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? ''; // stored as plain text to match the seed data format
$dept     = trim($_POST['dept'] ?? '');

if ($name === '' || $email === '' || $password === '' || $dept === '') {
    $_SESSION['signup_error'] = "Please fill in all required fields.";
    $_SESSION['signup_role']  = $role;
    header("Location: signup.php");
    exit();
}

try {
    if ($role === 'student') {
        $phone = trim($_POST['phone'] ?? '');
        $sem   = !empty($_POST['sem']) ? (int) $_POST['sem'] : 1;
        $tId   = !empty($_POST['tId']) ? (int) $_POST['tId'] : null;

        $stmt = $conn->prepare(
            "INSERT INTO Students (name, dept, email, phone, pass, sem, tId) VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssssii", $name, $dept, $email, $phone, $password, $sem, $tId);

    } elseif ($role === 'teacher') {
        $designation = trim($_POST['designation'] ?? 'Full time');

        $stmt = $conn->prepare(
            "INSERT INTO Teachers (name, dept, email, pass, designation) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $name, $dept, $email, $password, $designation);

    } else {
        $_SESSION['signup_error'] = "Please choose whether you are a student or a teacher.";
        header("Location: signup.php");
        exit();
    }

    $stmt->execute();
    $stmt->close();
    $conn->close();

    $_SESSION['signup_success'] = "Registration successful! Please log in.";
    $_SESSION['login_role'] = $role;
    header("Location: login.php");
    exit();

} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        $_SESSION['signup_error'] = "This email is already registered. Please log in instead.";
    } else {
        $_SESSION['signup_error'] = "Something went wrong while creating your account. Please try again.";
    }
    $_SESSION['signup_role'] = $role;
    header("Location: signup.php");
    exit();
}
?>
