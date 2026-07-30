<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$teacherId = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM Teachers WHERE id = ?");
$stmt->bind_param("i", $teacherId);
$stmt->execute();
$teacher = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stmt = $conn->prepare("SELECT * FROM Students WHERE tId = ? ORDER BY name");
$stmt->bind_param("i", $teacherId);
$stmt->execute();
$students = $stmt->get_result();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <div class="welcome">
            Welcome, <?php echo htmlspecialchars($teacher['name']); ?> 👩‍🏫
            <span>Teacher Dashboard</span>
        </div>
        <a href="logout.php" class="btn btn-danger" style="width:auto; padding:9px 18px;">Logout</a>
    </div>

    <div class="card wide">
        <div class="grid-2">
            <div>
                <div class="section-title">My Information</div>
                <div class="info-box">
                    <dl>
                        <dt>Name</dt>
                        <dd><?php echo htmlspecialchars($teacher['name']); ?></dd>

                        <dt>Email</dt>
                        <dd><?php echo htmlspecialchars($teacher['email']); ?></dd>

                        <dt>Department</dt>
                        <dd><?php echo htmlspecialchars($teacher['dept']); ?></dd>

                        <dt>Designation</dt>
                        <dd><?php echo htmlspecialchars($teacher['designation']); ?></dd>
                    </dl>
                </div>
            </div>

            <div>
                <div class="section-title">My Students (<?php echo $students->num_rows; ?>)</div>
                <?php if ($students->num_rows === 0): ?>
                    <div class="empty-state">No students have selected you as their teacher yet.</div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Dept</th>
                                <th>Semester</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $students->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['dept']); ?></td>
                                    <td><?php echo htmlspecialchars($row['sem']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
