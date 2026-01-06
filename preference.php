<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}

// Use a per-user cookie key so each user keeps their own theme choice
$student_id = $_SESSION['student_id'] ?? 'guest';
$themeCookieKey = 'theme_' . $student_id;

// Determine current theme
$theme = 'light';
if (isset($_COOKIE[$themeCookieKey]) && in_array($_COOKIE[$themeCookieKey], ['light', 'dark'], true)) {
    $theme = $_COOKIE[$themeCookieKey];
}

// Handle preference submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = $_POST['theme'] ?? 'light';
    if (!in_array($selected, ['light', 'dark'], true)) {
        $selected = 'light';
    }
    // Persist theme for 30 days for this specific user
    setcookie($themeCookieKey, $selected, time() + 86400 * 30, '/');
    $theme = $selected; // apply immediately
}

// Simple theme styles
$bgColor = $theme === 'dark' ? '#000' : '#fff';
$textColor = $theme === 'dark' ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Preference</title>
</head>
<body style="background: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>; font-family: Arial, sans-serif;">
    <h1>User Preference</h1>
    <p>Current theme: <?php echo htmlspecialchars($theme); ?></p>

    <form method="POST" action="">
        <label>
            <input type="radio" name="theme" value="light" <?php echo $theme === 'light' ? 'checked' : ''; ?>> Light mode
        </label><br>
        <label>
            <input type="radio" name="theme" value="dark" <?php echo $theme === 'dark' ? 'checked' : ''; ?>> Dark mode
        </label><br><br>
        <button type="submit">Save Preference</button>
    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
    <form method="GET" action="" style="margin-top: 10px;">
        <button type="submit" name="logout" value="1">Logout</button>
    </form>
</body>
</html>
