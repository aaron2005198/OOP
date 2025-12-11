<?php
// reservation.php
require_once __DIR__ . '/config.php';
$user = current_user();
if (!$user) {
    flash("Please login first.");
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $people = trim($_POST['people'] ?? '');
    $date   = trim($_POST['date'] ?? '');
    $time   = trim($_POST['time'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $purpose  = trim($_POST['purpose'] ?? '');

    if ($people === '' || $date === '' || $time === '' || $location === '' || $purpose === '') {
        flash("Fill all fields!");
        header("Location: reservation.php");
        exit;
    }

    if (!ctype_digit($people) || (int)$people < 1 || (int)$people > 20) {
        flash("People must be 1–20.");
        header("Location: reservation.php");
        exit;
    }

    if (@strtotime($date . ' ' . $time) === false) {
        flash("Invalid date/time.");
        header("Location: reservation.php");
        exit;
    }

    $reservations = load_json(RES_FILE);

    foreach ($reservations as $r) {
        if (
            isset($r['user'], $r['date'], $r['time']) &&
            $r['user'] === $user['email'] &&
            $r['date'] === $date &&
            $r['time'] === $time
        ) {
            flash("Duplicate reservation at this date & time.");
            header("Location: reservation.php");
            exit;
        }
    }

    $reservations[] = [
        'id' => uniqid('r_', true),
        'user' => $user['email'],
        'people' => (int)$people,
        'date' => $date,
        'time' => $time,
        'location' => $location,
        'purpose' => $purpose,
        'createdAt' => date('c')
    ];

    if (save_json(RES_FILE, $reservations)) {
        flash("Reservation successful!");
    } else {
        flash("Failed to save reservation.");
    }
    header("Location: reservation.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reserve</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <?php if ($m = get_flash()): ?>
      <div class="message"><?php echo e($m); ?></div>
    <?php endif; ?>

    <h2>Reserve a Seat</h2>
    <p class="subtitle">Logged in as <strong><?php echo e($user['name']); ?></strong></p>

    <form method="post" action="reservation.php">

      <input name="people" type="number" min="1" max="20" placeholder="People (1–20)" required>
      <input name="date" type="date" required>
      <input name="time" type="time" required>

      <!-- Resort Dropdown -->
      <div class="dropdown">
        <div class="dropdown-selected" onclick="toggleDropdown('resortDropdown')">
          <span id="selectedResort">Select a Resort</span>
        </div>

        <div class="dropdown-options" id="resortDropdown">
          <div class="dropdown-item" onclick="selectResort('Sunset Coast Resort')">
            <img src="images/resort1.jpg">
            <div>
              <strong>Sunset Coast Resort</strong>
              <p>Beachfront tropical resort with cabanas.</p>
            </div>
          </div>

          <div class="dropdown-item" onclick="selectResort('Harborlight Diner')">
            <img src="images/resort2.jpg">
            <div>
              <strong> Harborlight Diner</strong>
              <p>Mountain hot spring resort with cabins.</p>
            </div>
          </div>
        </div>
      </div>

      <input type="hidden" name="location" id="locationField">


      <!-- Activity Dropdown -->
      <div class="dropdown">
        <div class="dropdown-selected" onclick="toggleDropdown('activityDropdown')">
          <span id="selectedActivity">Select an Activity</span>
        </div>

        <div class="dropdown-options" id="activityDropdown">

          <div class="dropdown-item" onclick="selectActivity('KTV')">
            <img src="images/ktv.jpg">
            <div><strong>KTV</strong><p>Private room karaoke fun.</p></div>
          </div>

          <div class="dropdown-item" onclick="selectActivity('Swimming')">
            <img src="images/swimming.jpg">
            <div><strong>Swimming</strong><p>Access to all pools & slides.</p></div>
          </div>

          <div class="dropdown-item" onclick="selectActivity('Eat-All-You-Can')">
            <img src="images/eat.jpg">
            <div><strong>Eat-All-You-Can</strong><p>Unlimited buffet.</p></div>
          </div>

          <div class="dropdown-item" onclick="selectActivity('Restaurant Reservation')">
            <img src="images/restaurant.jpg">
            <div><strong>Restaurant</strong><p>Standard dining reservation.</p></div>
          </div>

        </div>
      </div>

      <input type="hidden" name="purpose" id="purposeField">

      <button type="submit">Reserve</button>
    </form>

    <a href="history.php"><button class="outline-btn">My Reservations</button></a>
    <form method="post" action="login.php" style="margin-top:8px;">
      <input type="hidden" name="action" value="logout">
      <button type="submit" class="outline-btn">Logout</button>
    </form>

  </div>
</div>

<script>
function toggleDropdown(id) {
  document.getElementById(id).classList.toggle("show");
}

function selectResort(name) {
  document.getElementById("selectedResort").innerText = name;
  document.getElementById("locationField").value = name;
  document.getElementById("resortDropdown").classList.remove("show");
}

function selectActivity(name) {
  document.getElementById("selectedActivity").innerText = name;
  document.getElementById("purposeField").value = name;
  document.getElementById("activityDropdown").classList.remove("show");
}
</script>

</body>
</html>
