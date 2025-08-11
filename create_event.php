<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$title = $_POST['title'] ?? '';
$sport = $_POST['sport'] ?? '';
$event_date = $_POST['event_date'] ?? '';
$venue = $_POST['venue'] ?? '';
$max_players = intval($_POST['max_players'] ?? 0);
$description = $_POST['description'] ?? '';

if (!$title || !$sport || !$event_date) {
    header('Location: index.php?error=missing');
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO events (title,sport,description,venue,event_date,max_players) VALUES (?,?,?,?,?,?)");
$stmt->bind_param('sssssi', $title, $sport, $description, $venue, $event_date, $max_players);
$stmt->execute();

header('Location: invite.php?id=' . $stmt->insert_id);
exit;
