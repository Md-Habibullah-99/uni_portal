<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$studentId = $_SESSION['id'];

$stmt = $conn->prepare(
    "SELECT s.*, t.name AS teacher_name, t.dept AS teacher_dept, t.designation AS teacher_designation
     FROM Students s
     LEFT JOIN Teachers t ON s.tId = t.id
     WHERE s.id = ?"
);
$stmt->bind_param("i", $studentId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

$teachers = [];
$result = $conn->query("SELECT id, name, dept, designation FROM Teachers ORDER BY name");
while ($row = $result->fetch_assoc()) {
    $teachers[] = $row;
}

$message = null;
if (isset($_SESSION['teacher_msg'])) {
    $message = $_SESSION['teacher_msg'];
    unset($_SESSION['teacher_msg']);
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <div class="welcome">
            Welcome, <?php echo htmlspecialchars($student['name']); ?> 🎓
            <span>Student Dashboard</span>
        </div>
        <a href="logout.php" class="btn btn-danger" style="width:auto; padding:9px 18px;">Logout</a>
    </div>

    <div class="card wide">

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="grid-2">
            <div>
                <div class="section-title">My Information</div>
                <div class="info-box">
                    <dl>
                        <dt>Name</dt>
                        <dd><?php echo htmlspecialchars($student['name']); ?></dd>

                        <dt>Email</dt>
                        <dd><?php echo htmlspecialchars($student['email']); ?></dd>

                        <dt>Department</dt>
                        <dd><?php echo htmlspecialchars($student['dept']); ?></dd>

                        <dt>Phone</dt>
                        <dd><?php echo htmlspecialchars($student['phone'] ?: '—'); ?></dd>

                        <dt>Semester</dt>
                        <dd><?php echo htmlspecialchars($student['sem'] ?: '—'); ?></dd>

                        <dt>Current Teacher</dt>
                        <dd>
                            <?php if ($student['teacher_name']): ?>
                                <?php echo htmlspecialchars($student['teacher_name']); ?>
                                <span class="badge"><?php echo htmlspecialchars($student['teacher_designation']); ?></span>
                            <?php else: ?>
                                Not selected yet
                            <?php endif; ?>
                        </dd>
                    </dl>
                </div>
            </div>

            <div>
                <div class="section-title">Change / Select Teacher</div>
                <form action="select_teacher.php" method="POST">
                    <div class="form-group">
                        <label for="teacher">Choose a teacher</label>
                        <select id="teacher" name="teacher" required>
                            <option value="">-- Select a teacher --</option>
                            <?php foreach ($teachers as $t): ?>
                                <option value="<?php echo (int) $t['id']; ?>"
                                    <?php echo ($student['tId'] == $t['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($t['name'] . ' — ' . $t['dept'] . ' (' . $t['designation'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit">Save Teacher</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
