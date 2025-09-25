<?php
// contact.php — simple create
include __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php');
  exit;
}

// Collect + basic sanitize
$name    = $conn->real_escape_string(trim($_POST['name'] ?? ''));
$email   = $conn->real_escape_string(trim($_POST['email'] ?? ''));
$phone   = $conn->real_escape_string(trim($_POST['phone'] ?? ''));
$subject = $conn->real_escape_string(trim($_POST['subject'] ?? ''));
$message = $conn->real_escape_string(trim($_POST['message'] ?? ''));

// Minimal checks (optional)
if ($name === '' || $email === '' || $phone === '' || $subject === '' || $message === '') {
  header('Location: index.php?status=error&msg=Please+fill+all+fields');
  exit;
}

$conn->query("INSERT INTO contact_messages (name, email, phone, subject, message)
              VALUES ('$name', '$email', '$phone', '$subject', '$message')");

header('Location: index.php?status=success');
exit;
