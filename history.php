<?php
require_once __DIR__ . '/config.php';
$user = current_user();
if (!$user) {
    flash("Please login first.");
    header("Location: login.php");
    exit;
}

$reservations = load_json(RES_FILE);

$items = array_values(array_filter($reservations, function($r) use ($user) {
    return isset($r['user']) && $r['user'] === $user['email'];
}));

usort($items, function($a,$b){
    return strtotime($a['date'].' '.$a['time']) <=> strtotime($b['date'].' '.$b['time']);
});
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>History</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="card">

    <?php if ($m = get_flash()): ?><div class="message"><?php echo e($m); ?></div><?php endif; ?>

    <h2>My Reservations</h2>

    <div id="historyList" class="list-box">

      <?php if (count($items) === 0): ?>
        <p>No reservations yet.</p>

      <?php else: foreach ($items as $r): ?>
        <div class="list-item" style="
            background: rgba(245, 220, 180, 0.12);
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 12px;
            border: 1px solid rgba(245,220,180,0.15);
            backdrop-filter: blur(6px);
            display: flex;
            justify-content: space-between;
            gap: 10px;
        ">

          <div style="text-align:left;">
            <b><?php echo e($r['date']); ?></b> at <b><?php echo e($r['time']); ?></b>
            <div>People: <?php echo e($r['people']); ?></div>
            <div>Resort: <b><?php echo e($r['location']); ?></b></div>
            <div>Activity: <b><?php echo e($r['purpose']); ?></b></div>
            <div style="font-size:12px;color:#e0cfa0;">Created: <?php echo e($r['createdAt']); ?></div>
          </div>

          <div style="display:flex; flex-direction:column; gap:6px;">
            <form method="get" action="edit.php" style="margin:0;">
              <input type="hidden" name="id" value="<?php echo e($r['id']); ?>">
              <button type="submit" class="secondary">Edit</button>
            </form>

            <form method="post" action="delete.php" style="margin:0;">
              <input type="hidden" name="id" value="<?php echo e($r['id']); ?>">
              <button type="submit" class="outline-btn">Delete</button>
            </form>
          </div>

        </div>
      <?php endforeach; endif; ?>

    </div>

    <a href="reservation.php"><button class="outline-btn">Back</button></a>

  </div>
</div>

</body>
</html>
