<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!isset($_POST['csrf_token']) || !csrf_validate($_POST['csrf_token'])) {
        $message = "Invalid request";
    } elseif (empty($username) || empty($password)) {
        $message = "Some fields are empty";
    } elseif (user_create($username, $password)) { // user_create() uses password_hash()
        header("Location: login.php");
        exit();
    } else {
        $message = "Username already taken";
    }
}

$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h1>Register</h1>
  <form method="post" action="register.php">
    <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>
  <?php if (isset($message)) echo $message; ?>
</body></html>
