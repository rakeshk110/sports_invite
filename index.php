<?php
require_once 'config.php';
$res = $mysqli->query("SELECT * FROM events ORDER BY event_date DESC");
$events = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Sports Invitation App</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
  <h1>Sports Invitation App</h1>

  <section>
    <h2>Create Event</h2>
    <form action="create_event.php" method="post">
      <input name="title" placeholder="Event Title" required>
      <input name="sport" placeholder="Sport (e.g., Football)" required>
      <input type="datetime-local" name="event_date" required>
      <input name="venue" placeholder="Venue">
      <input type="number" name="max_players" placeholder="Max Players">
      <textarea name="description" placeholder="Description"></textarea>
      <button type="submit">Create Event</button>
    </form>
  </section>

  <section>
    <h2>Upcoming Events</h2>
    <?php if (!$events): ?>
      <p>No events yet.</p>
    <?php else: ?>
      <ul>
        <?php foreach ($events as $e): ?>
          <li>
            <strong><?=htmlspecialchars($e['title'])?></strong> (<?=htmlspecialchars($e['sport'])?>)  
            - <?=date('d M Y H:i', strtotime($e['event_date']))?> at <?=htmlspecialchars($e['venue'])?>  
            <a href="invite.php?id=<?=$e['id']?>">View Invite</a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
</body>
</html>
