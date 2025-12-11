
<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        flash("Fill all fields!");
        header("Location: signup.php");
        exit;
    }

    $users = load_json(USERS_FILE);
    foreach ($users as $u) {
        if (isset($u['email']) && strtolower($u['email']) === $email) {
            flash("Email already exists!");
            header("Location: signup.php");
            exit;
        }
    }

    $users[] = [
        'name' => $name,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'createdAt' => date('c')
    ];

    if (save_json(USERS_FILE, $users)) {
        flash("Account created. Please log in.");
        header("Location: login.php");
        exit;
    } else {
        flash("Failed to save user. Check file permissions.");
        header("Location: signup.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign Up</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
    <h1 class="logo">SeatReserve</h1>
</header>
<div class="container">
  <div class="card">
    <?php if ($m = get_flash()): ?><div class="message"><?php echo e($m); ?></div><?php endif; ?>
    <h2>Create Account</h2>
    <form method="post" action="signup.php">
      <input name="name" type="text" placeholder="Full Name" required>
      <input name="email" type="email" placeholder="Email" required>
      <input name="password" type="password" placeholder="Password" required>
      <button type="submit">Sign Up</button>
    </form>
    <a href="index.php"><button class="outline-btn">Back</button></a>
  </div>
</div>
<footer class="bottombar">
    <p>© 2025 SeatReserve • All Rights Reserved</p>
</footer>
</body>
</html>