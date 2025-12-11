
<?php
// delete.php
require_once __DIR__  . '/config.php';
$user = current_user();
if (!$user) {
    flash("Please login first.");
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    if (!$id) {
        flash("Invalid request.");
        header("Location: history.php");
        exit;
    }

    $reservations = load_json(RES_FILE);
    $found = false;
    foreach ($reservations as $k => $r) {
        if (isset($r['id']) && $r['id'] === $id && isset($r['user']) && $r['user'] === $user['email']) {
            array_splice($reservations, $k, 1);
            $found = true;
            break;
        }
    }

    if (!$found) {
        flash("Reservation not found or not yours.");
        header("Location: history.php");
        exit;
    }

    if (save_json(RES_FILE, $reservations)) {
        flash("Reservation deleted.");
    } else {
        flash("Failed to delete reservation.");
    }
    header("Location: history.php");
    exit;
}
$id = $_GET['id'] ?? null;
if (!$id) {
    flash("Invalid request.");
    header("Location: history.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Confirm Delete</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
    <h1 class="logo">SeatReserve</h1>
</header>
<div class="container">
  <div class="card">
    <h2>Confirm Delete</h2>
    <p>Are you sure you want to delete this reservation?</p>
    <form method="post" action="delete.php">
      <input type="hidden" name="id" value="<?php echo e($id); ?>">
      <button type="submit" class="secondary">Yes, delete</button>
    </form>
    <a href="history.php"><button class="outline-btn">Cancel</button></a>
  </div>
</div>
<footer class="bottombar">
    <p>© 2025 SeatReserve • All Rights Reserved</p>
</footer>
</body>
</html>