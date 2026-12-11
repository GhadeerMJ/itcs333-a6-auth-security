<?php
declare(strict_types=1);
session_start();

// if the user is not logged in, send him to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
  <h1>Dashboard</h1>
  <p>Welcome, <?php echo $_SESSION['username']; ?>.</p>
  <p><a href="logout.php">Logout</a></p>
</body></html>
