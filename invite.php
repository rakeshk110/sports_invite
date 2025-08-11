<?php
require_once 'config.php';
$id = intval($_GET['id'] ?? 0);
$event = $mysqli->query("SELECT * FROM events WHERE id=$id")->fetch_assoc();
if (!$event) { echo "Event not found."; exit; }

$rsvps = $mysqli->query("SELECT * FROM rsvps WHERE event_id=$id ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$inviteLink = "http://localhost/sports_invite/invite.php?id=" . $id;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><?=htmlspecialchars($event['title'])?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
  <h1><?=htmlspecialchars($event['title'])?></h1>
  <p><strong>Sport:</strong> <?=htmlspecialchars($event['sport'])?></p>
  <p><strong>Date:</strong> <?=date('d M Y H:i', strtotime($event['event_date']))?></p>
  <p><strong>Venue:</strong> <?=htmlspecialchars($event['venue'])?></p>
  <p><?=nl2br(htmlspecialchars($event['description']))?></p>

  <div>
    <label>Invite Link:</label>
    <input id="inviteLink" value="<?=$inviteLink?>" readonly>
    <button onclick="copyLink()">Copy</button>
  </div>

  <h2>RSVP</h2>
  <form action="rsvp.php" method="post">
    <input type="hidden" name="event_id" value="<?=$id?>">
    <input name="name" placeholder="Your Name" required>
    <input name="contact" placeholder="Contact (Email/Phone)">
    <select name="status">
      <option value="Yes">Yes</option>
      <option value="No">No</option>
      <option value="Maybe">Maybe</option>
    </select>
    <textarea name="note" placeholder="Note"></textarea>
    <button type="submit">Submit</button>
  </form>

  <h2>Responses</h2>
  <?php if (!$rsvps): ?>
    <p>No responses yet.</p>
  <?php else: ?>
    <ul>
      <?php foreach ($rsvps as $r): ?>
        <li><?=htmlspecialchars($r['name'])?> — <?=htmlspecialchars($r['status'])?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>
