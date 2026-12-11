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
    } else {
        $user = user_find($username);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true); // new session id after login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Invalid username or password!";
        }
    }
}

$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h1>Login</h1>
  <form method="post" action="login.php">
    <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
  </form>
  <?php if (isset($message)) echo $message; ?>
</body></html>
