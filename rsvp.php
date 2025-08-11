<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$event_id = intval($_POST['event_id'] ?? 0);
$name = $_POST['name'] ?? '';
$contact = $_POST['contact'] ?? '';
$status = $_POST['status'] ?? 'Maybe';
$note = $_POST['note'] ?? '';

if (!$event_id || !$name) { header('Location: invite.php?id='.$event_id); exit; }

$stmt = $mysqli->prepare("INSERT INTO rsvps (event_id,name,contact,status,note) VALUES (?,?,?,?,?)");
$stmt->bind_param('issss', $event_id, $name, $contact, $status, $note);
$stmt->execute();

header('Location: invite.php?id=' . $event_id);
exit;
