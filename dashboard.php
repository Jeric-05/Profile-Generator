<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$user = htmlspecialchars($_SESSION['user']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Welcome, <?= $user ?>!</h2>
        <p>You are successfully logged in to your portal.</p>
        <hr>
        <div class="links">
            <a href="profile.php">View Profile</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <footer>
        <p>Student Profile Generator</p>
    </footer>
</body>
</html>