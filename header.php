<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cricket Team Management</title>
    <link rel="stylesheet" href="Assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1>| Cricket Manager</h1>
            <div class="nav-links">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="players.php">Players</a>
                    <a href="matches.php">Matches</a>
                    <a href="performances.php">Performances</a>
                    <a href="statistics.php">Statistics</a>
                    <a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div class="container">