
<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'login') {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        if ($email === '' || $password === '') {
            flash("Enter email and password!");
            header("Location: login.php");
            exit;
        }
        $users = load_json(USERS_FILE);
        $found = null;
        foreach ($users as $u) {
            if (isset($u['email']) && strtolower($u['email']) === $email) {
                $found = $u; break;
            }
        }
        if (!$found || !isset($found['password_hash']) || !password_verify($password, $found['password_hash'])) {
            flash("Invalid credentials!");
            header("Location: login.php");
            exit;
        }
        $_SESSION['user'] = ['name' => $found['name'], 'email' => $found['email']];
        flash("Logged in as " . $found['name']);
        header("Location: reservation.php");
        exit;
    } elseif ($action === 'logout') {
        unset($_SESSION['user']);
        flash("Logged out.");
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
    <h1 class="logo">SeatReserve</h1>
</header>
<div class="container">
  <div class="card">
    <?php if ($m = get_flash()): ?><div class="message"><?php echo e($m); ?></div><?php endif; ?>
    <h2>Login</h2>
    <form method="post" action="login.php">
      <input type="hidden" name="action" value="login">
      <input name="email" type="email" placeholder="Email" required>
      <input name="password" type="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <a href="index.php"><button class="outline-btn">Back</button></a>
  </div>
</div>
<footer class="bottombar">
    <p>© 2025 SeatReserve • All Rights Reserved</p>
    </footer>
</body>
</html>