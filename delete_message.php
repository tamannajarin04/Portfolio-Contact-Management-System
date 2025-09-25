<?php
// delete_message.php — simple delete
include __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: view_messages.php');
  exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id > 0) {
  $conn->query("DELETE FROM contact_messages WHERE id=$id");
}
header('Location: view_messages.php');
exit;
