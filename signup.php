<?php
session_start();
require_once 'db.php';

$error = null;
if (isset($_SESSION['signup_error'])) {
    $error = $_SESSION['signup_error'];
    unset($_SESSION['signup_error']);
}

// Fetch teacher list so a student can pick their teacher while signing up
$teachers = [];
$result = $conn->query("SELECT id, name, dept, designation FROM Teachers ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $teachers[] = $row;
    }
}
$conn->close();

$prefill_role = $_SESSION['signup_role'] ?? 'student';
unset($_SESSION['signup_role']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - University Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="brand">
        <h1>🎓 University Portal</h1>
        <span>Create your account</span>
    </div>

    <div class="card">
        <h2>Sign Up</h2>
        <p class="subtitle">Register as a student or teacher.</p>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="signup_process.php" method="POST">
            <div class="role-toggle">
                <input type="radio" name="role" id="role-student" value="student"
                    <?php echo $prefill_role === 'student' ? 'checked' : ''; ?> onchange="toggleFields()">
                <label for="role-student">🎓 Student</label>

                <input type="radio" name="role" id="role-teacher" value="teacher"
                    <?php echo $prefill_role === 'teacher' ? 'checked' : ''; ?> onchange="toggleFields()">
                <label for="role-teacher">👩‍🏫 Teacher</label>
            </div>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Your name" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Choose a password" required>
                </div>
            </div>

            <div class="form-group">
                <label for="dept">Department</label>
                <select id="dept" name="dept" required>
                    <option value="dept_1">Department 1</option>
                    <option value="dept_2">Department 2</option>
                    <option value="dept_3">Department 3</option>
                </select>
            </div>

            <!-- Student-only fields -->
            <div id="student-fields">
                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX">
                    </div>
                    <div class="form-group">
                        <label for="sem">Semester</label>
                        <input type="number" id="sem" name="sem" min="1" max="12" value="1">
                    </div>
                </div>

                <div class="form-group">
                    <label for="tId">Select Your Teacher</label>
                    <select id="tId" name="tId">
                        <option value="">-- Choose a teacher (optional) --</option>
                        <?php foreach ($teachers as $t): ?>
                            <option value="<?php echo (int) $t['id']; ?>">
                                <?php echo htmlspecialchars($t['name'] . ' — ' . $t['dept'] . ' (' . $t['designation'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Teacher-only fields -->
            <div id="teacher-fields" class="hidden">
                <div class="form-group">
                    <label for="designation">Designation</label>
                    <select id="designation" name="designation">
                        <option value="Full time">Full time</option>
                        <option value="Part time">Part time</option>
                    </select>
                </div>
            </div>

            <button type="submit">Create Account</button>
        </form>

        <div class="link-row">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>

    <script>
        function toggleFields() {
            const role = document.querySelector('input[name="role"]:checked').value;
            const studentFields = document.getElementById('student-fields');
            const teacherFields = document.getElementById('teacher-fields');

            if (role === 'student') {
                studentFields.classList.remove('hidden');
                teacherFields.classList.add('hidden');
            } else {
                studentFields.classList.add('hidden');
                teacherFields.classList.remove('hidden');
            }
        }
        toggleFields();
    </script>
</body>
</html>
