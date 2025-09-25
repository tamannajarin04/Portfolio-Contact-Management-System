<?php
// edit_message.php — simple GET(load)/POST(update)
include "db.php";
function h($v){ return htmlspecialchars($v ?? "", ENT_QUOTES, "UTF-8"); }

$id = $name = $email = $phone = $subject = $message = "";

// GET → fetch row
if ($_SERVER["REQUEST_METHOD"] === "GET") {
  if (!isset($_GET["id"])) { header("Location: view_messages.php"); exit; }
  $id = intval($_GET["id"]);
  $res = $conn->query("SELECT * FROM contact_messages WHERE id=$id");
  if (!$res || $res->num_rows === 0) { header("Location: view_messages.php"); exit; }
  $row = $res->fetch_assoc();
  $name    = $row["name"];
  $email   = $row["email"];
  $phone   = $row["phone"];
  $subject = $row["subject"];
  $message = $row["message"];
}
// POST → update row
else {
  $id      = intval($_POST["id"]);
  $name    = $conn->real_escape_string($_POST["name"]);
  $email   = $conn->real_escape_string($_POST["email"]);
  $phone   = $conn->real_escape_string($_POST["phone"]);
  $subject = $conn->real_escape_string($_POST["subject"]);
  $message = $conn->real_escape_string($_POST["message"]);

  $conn->query("UPDATE contact_messages
                SET name='$name', email='$email', phone='$phone', subject='$subject', message='$message'
                WHERE id=$id");
  header("Location: view_messages.php?updated=1");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Message</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Edit Message</h2>
    <a href="view_messages.php" class="btn btn-secondary">Back</a>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="post">
        <input type="hidden" name="id" value="<?= h($id) ?>">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Name</label>
            <input class="form-control" name="name" value="<?= h($name) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="<?= h($email) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input class="form-control" name="phone" value="<?= h($phone) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Subject</label>
            <input class="form-control" name="subject" value="<?= h($subject) ?>" required>
          </div>
          <div class="col-12">
            <label class="form-label">Message</label>
            <textarea class="form-control" name="message" rows="4" required><?= h($message) ?></textarea>
          </div>
        </div>

        <div class="mt-4 d-flex gap-2">
          <button class="btn btn-primary" type="submit">Save Changes</button>
          <a href="view_messages.php" class="btn btn-outline-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
