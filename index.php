
<?php
require_once __DIR__  . '/config.php';
$user = current_user();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SeatReserve</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <h1 class="logo">SeatReserve</h1>
</header>
<div class="container">
  <div class="card">
    <?php if ($m = get_flash()): ?><div class="message"><?php echo e($m); ?></div><?php endif; ?>
    <h2>Welcome to SeatReserve</h2>
    <p class="subtitle">Book your restaurant seat easily</p>
    <?php if ($user): ?>
      <p class="subtitle">Logged in as <strong><?php echo e($user['name']); ?></strong></p>
      <a href="reservation.php"><button class="main-btn">Reserve</button></a>
      <a href="history.php"><button class="outline-btn">My Reservations</button></a>
      <form method="post" action="login.php"><input type="hidden" name="action" value="logout"><button type="submit" class="outline-btn">Logout</button></form>
    <?php else: ?>
      <a href="signup.php"><button class="main-btn">Create Account</button></a>
      <a href="login.php"><button class="outline-btn">Login</button></a>
    <?php endif; ?>
  </div>
</div>
<footer class="bottombar">
    <p>© 2025 SeatReserve • All Rights Reserved</p>
</footer>
</body>
</html>