<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$studentId = $_SESSION['id'];
$teacherId = !empty($_POST['teacher']) ? (int) $_POST['teacher'] : null;

$stmt = $conn->prepare("UPDATE Students SET tId = ? WHERE id = ?");
$stmt->bind_param("ii", $teacherId, $studentId);

if ($stmt->execute()) {
    $_SESSION['teacher_msg'] = "Teacher updated successfully!";
} else {
    $_SESSION['teacher_msg'] = "Something went wrong. Please try again.";
}

$stmt->close();
$conn->close();

header("Location: student_dashboard.php");
exit();
?>
