<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?php echo $theme === 'dark' ? '#000' : '#fff'; ?>;
            color: <?php echo $theme === 'dark' ? '#fff' : '#000'; ?>;
            font-family: Arial;
        }
        a { margin-right: 10px; }
    </style>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['student_name']; ?> 🎓</h2>

<nav>
    <a href="dashboard.php">Dashboard</a>
    <a href="preference.php">Theme Preference</a>
    <a href="logout.php">Logout</a>
</nav>

<p>This is your student dashboard.</p>

</body>
</html>
