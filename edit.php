<?php
// edit.php
require_once __DIR__ . '/config.php';
$user = current_user();
if (!$user) {
    flash("Please login first.");
    header("Location: login.php");
    exit;
}

$id = $_REQUEST['id'] ?? null;
if (!$id) {
    flash("Invalid reservation id.");
    header("Location: history.php");
    exit;
}

$reservations = load_json(RES_FILE);
$foundKey = null;

foreach ($reservations as $k => $r) {
    if (isset($r['id'], $r['user']) && $r['id'] === $id && $r['user'] === $user['email']) {
        $foundKey = $k;
        break;
    }
}

if ($foundKey === null) {
    flash("Reservation not found.");
    header("Location: history.php");
    exit;
}

$record = $reservations[$foundKey];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $people = trim($_POST['people'] ?? '');
    $date   = trim($_POST['date'] ?? '');
    $time   = trim($_POST['time'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $purpose  = trim($_POST['purpose'] ?? '');

    if ($people === '' || $date === '' || $time === '' || $location === '' || $purpose === '') {
        flash("Fill all fields!");
        header("Location: edit.php?id=" . urlencode($id));
        exit;
    }

    if (!ctype_digit($people) || (int)$people < 1 || (int)$people > 20) {
        flash("People must be 1–20.");
        header("Location: edit.php?id=" . urlencode($id));
        exit;
    }

    if (@strtotime($date . ' ' . $time) === false) {
        flash("Invalid date/time.");
        header("Location: edit.php?id=" . urlencode($id));
        exit;
    }

    // Prevent duplicate reservation time
    foreach ($reservations as $k => $r) {
        if ($k === $foundKey) continue;
        if (
            isset($r['user'], $r['date'], $r['time']) &&
            $r['user'] === $user['email'] &&
            $r['date'] === $date &&
            $r['time'] === $time
        ) {
            flash("You already have a reservation at that time.");
            header("Location: edit.php?id=" . urlencode($id));
            exit;
        }
    }

    // Update
    $reservations[$foundKey]['people'] = (int)$people;
    $reservations[$foundKey]['date'] = $date;
    $reservations[$foundKey]['time'] = $time;
    $reservations[$foundKey]['location'] = $location;
    $reservations[$foundKey]['purpose'] = $purpose;
    $reservations[$foundKey]['updatedAt'] = date('c');

    if (save_json(RES_FILE, $reservations)) {
        flash("Reservation updated.");
    } else {
        flash("Failed to update reservation.");
    }

    header("Location: history.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Reservation</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="card">

<?php if ($m = get_flash()): ?>
  <div class="message"><?php echo e($m); ?></div>
<?php endif; ?>

<h2>Edit Reservation</h2>

<form method="post" action="edit.php?id=<?php echo urlencode($id); ?>">

  <input name="people" type="number" min="1" max="20"
         value="<?php echo e($record['people']); ?>" required>

  <input name="date" type="date"
         value="<?php echo e($record['date']); ?>" required>

  <input name="time" type="time"
         value="<?php echo e($record['time']); ?>" required>

  <div class="dropdown">
      <div class="dropdown-selected" onclick="toggleDropdown('editResortDropdown')">
          <span id="selectedResort"><?php echo e($record['location']); ?></span>
      </div>

      <div class="dropdown-options" id="editResortDropdown">
          <div class="dropdown-item" onclick="selectResort('Sunset Coast Resort')">
              <img src="images/resort1.jpg">
              <div><strong>Sunset Coast Resort</strong><p>Beachfront tropical resort.</p></div>
          </div>

          <div class="dropdown-item" onclick="selectResort('Harborlight Diner')">
              <img src="images/resort2.jpg">
              <div><strong> Harborlight Diner</strong><p>A friendly and lively place known for generous servings and weekend-special dishes.</p></div>
          </div>
      </div>
  </div>

  <input type="hidden" name="location" id="locationField"
         value="<?php echo e($record['location']); ?>">

  <div class="dropdown">
      <div class="dropdown-selected" onclick="toggleDropdown('editActivityDropdown')">
          <span id="selectedActivity"><?php echo e($record['purpose']); ?></span>
      </div>

      <div class="dropdown-options" id="editActivityDropdown">

          <div class="dropdown-item" onclick="selectActivity('KTV')">
              <img src="images/ktv.jpg">
              <div><strong>KTV</strong><p>Karaoke fun.</p></div>
          </div>

          <div class="dropdown-item" onclick="selectActivity('Swimming')">
              <img src="images/swimming.jpg">
              <div><strong>Swimming</strong><p>Pools and water slides.</p></div>
          </div>

          <div class="dropdown-item" onclick="selectActivity('Eat-All-You-Can')">
              <img src="images/eat.jpg">
              <div><strong>Eat-All-You-Can</strong><p>Unlimited buffet.</p></div>
          </div>

          <div class="dropdown-item" onclick="selectActivity('Restaurant Reservation')">
              <img src="images/restaurant.jpg">
              <div><strong>Restaurant</strong><p>Dining reservation.</p></div>
          </div>

      </div>
  </div>

  <input type="hidden" name="purpose" id="purposeField"
         value="<?php echo e($record['purpose']); ?>">

  <button type="submit">Save Changes</button>
</form>

<a href="history.php"><button class="outline-btn">Back</button></a>

</div>
</div>

<script>
function toggleDropdown(id) {
    document.getElementById(id).classList.toggle("show");
}

function selectResort(name) {
    document.getElementById("selectedResort").innerText = name;
    document.getElementById("locationField").value = name;
    document.getElementById("editResortDropdown").classList.remove("show");
}

function selectActivity(name) {
    document.getElementById("selectedActivity").innerText = name;
    document.getElementById("purposeField").value = name;
    document.getElementById("editActivityDropdown").classList.remove("show");
}
</script>

</body>
</html>
