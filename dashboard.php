<?php
session_name('LAB9EXP1');
session_start();
$user_firstName = $_SESSION['user_firstName'];
$user_email = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="dashboard-box">
        <h2>👋 Welcome, <?php echo $user_firstName; ?>!</h2>
        <p>This is your simple page after successful login.</p>
        <hr>
        <div class="info-item">
            <strong>Email:</strong>
            <span><?php echo $user_email; ?></span>
        </div>
        <div class="info-item">
            <strong>Account Status:</strong>
            <span>✔️ Active</span>
        </div>
        <a href="logout.php" id="logout-link">Logout</a>
    </div>
</body>
</html>
