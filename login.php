<?php

require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($student_id) || empty($password)) {
        $error = "Student ID and Password are required.";
    } else {
        try {
            // SELECT query to check if student exists and get stored hashed password
            $stmt = $pdo->prepare("SELECT student_id, name, password FROM students WHERE student_id = ?");
            $stmt->execute([$student_id]);

            if ($stmt->rowCount() === 0) {
                $error = "Student ID not found.";
            } else {
                $student = $stmt->fetch();
                $stored_hash = $student['password'];

                // Use password_verify() to verify password
                if (password_verify($password, $stored_hash)) {
                    // Start PHP session for session-based state management
                    session_start();

                    // Store logged in status
                    $_SESSION['logged_in'] = true;
                    $_SESSION['student_id'] = $student['student_id'];
                    $_SESSION['name'] = $student['name'];

                    // Redirect to dashboard
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error = "Invalid password.";
                }
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
</head>
<body>
    <h1>Student Login</h1>

    <?php if (!empty($error)): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Student ID:</label><br>
        <input type="text" name="student_id" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register here</a></p>
</body>
</html>
