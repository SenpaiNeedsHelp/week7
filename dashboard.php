<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'] ?? 'Unknown';
$name = $_SESSION['name'] ?? 'User';

// Theme handling (per user cookie)
$themeCookieKey = 'theme_' . $student_id;
$theme = 'light';
if (isset($_COOKIE[$themeCookieKey]) && in_array($_COOKIE[$themeCookieKey], ['light', 'dark'], true)) {
    $theme = $_COOKIE[$themeCookieKey];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = $_POST['theme'] ?? 'light';
    if (!in_array($selected, ['light', 'dark'], true)) {
        $selected = 'light';
    }
    setcookie($themeCookieKey, $selected, time() + 86400 * 30, '/');
    $theme = $selected;
}

$bgColor = $theme === 'dark' ? '#000' : '#fff';
$textColor = $theme === 'dark' ? '#fff' : '#000';

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body style="background: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>; font-family: Arial, sans-serif;">
    <h1>Welcome to Dashboard!</h1>
    <p>You have successfully logged in.</p>

    <h2>Navigation</h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="preference.php">Preferences</a></li>
        <li><a href="?logout=true">Logout</a></li>
    </ul>

    <h2>Theme</h2>
    <p>Current theme: <?php echo htmlspecialchars($theme); ?></p>
    <form method="POST" action="">
        <label>
            <input type="radio" name="theme" value="light" <?php echo $theme === 'light' ? 'checked' : ''; ?>> Light mode
        </label><br>
        <label>
            <input type="radio" name="theme" value="dark" <?php echo $theme === 'dark' ? 'checked' : ''; ?>> Dark mode
        </label><br><br>
        <button type="submit">Save Theme</button>
    </form>

    <h2>Student Information</h2>
    <p>Name: <?php echo htmlspecialchars($name); ?></p>
    <p>Student ID: <?php echo htmlspecialchars($student_id); ?></p>
    <p>Status: Logged In</p>
</body>
</html>
