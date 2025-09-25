<?php
include __DIR__ . '/db.php';

$result = $conn->query("SELECT id, name, email, phone, subject, message, created_at
                        FROM contact_messages
                        ORDER BY created_at DESC");
function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Messages</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body{ background:#f8fafc; color:#1f2937; font-family:"Segoe UI", Roboto, Arial, sans-serif; }
    
    /* Header with light blue gradient */
    .page-header{
      background:linear-gradient(90deg,#2563eb,#3b82f6);
      color:#fff;
      border-radius:10px;
      padding:14px 18px;
      display:flex;align-items:center;justify-content:space-between;
      box-shadow:0 6px 16px rgba(37,99,235,.25);
    }
    .page-header h2{ margin:0; font-weight:700; letter-spacing:.3px; }
    .btn-back{ background:#fff; color:#2563eb; border:none; font-weight:500; }
    .btn-back:hover{ background:#e0e7ff; color:#1e3a8a; }

    /* Card wrapper */
    .card-wrap{
      background:#fff;
      border:1px solid #e5e7eb;
      border-radius:12px;
      box-shadow:0 6px 16px rgba(0,0,0,.05);
      padding:1rem;
    }

    /* Table */
    .table{ border-radius:10px; overflow:hidden; }
    .table thead th{
      background:#2563eb; color:#fff; border-color:transparent;
      text-align:center; font-weight:600;
    }
    .table tbody tr:hover{ background:#f1f5f9; transition:background .2s; }
    .table td{ vertical-align:middle; }
    .truncate{ max-width:300px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }

    /* Alert */
    .alert-success{
      border-radius:8px; background:#d1fae5; color:#065f46; border:1px solid #bbf7d0;
    }

    /* Unique action buttons */
    .btn-icon{
      width:34px; height:34px;
      display:inline-flex;align-items:center;justify-content:center;
      border-radius:8px;padding:0;line-height:1;
      box-shadow:0 3px 6px rgba(0,0,0,.08);
      transition:all .15s ease;
    }
    .btn-icon:hover{ transform:translateY(-1px); box-shadow:0 6px 12px rgba(0,0,0,.12); }
    .btn-edit{ background:#10b981; color:#fff; border:none; }   /* teal green */
    .btn-edit:hover{ background:#059669; }
    .btn-del{ background:#ef4444; color:#fff; border:none; }   /* red */
    .btn-del:hover{ background:#b91c1c; }
  </style>
</head>
<body>
<div class="container my-5">

  <!-- Page Header -->
  <div class="page-header mb-3">
    <h2>📬 Contact Messages</h2>
    <a href="index.php" class="btn btn-back">
      <i class="bi bi-arrow-left-circle me-1"></i> Back to CV
    </a>
  </div>

  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success mb-3">✅ Updated successfully.</div>
  <?php endif; ?>

  <?php if ($result && $result->num_rows > 0): ?>
    <div class="card-wrap">
      <div class="table-responsive">
        <table class="table table-hover bg-white">
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Subject</th>
              <th>Message</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= h($row['name']) ?></td>
                <td><?= h($row['email']) ?></td>
                <td><?= h($row['phone']) ?></td>
                <td><?= h($row['subject']) ?></td>
                <td><div class="truncate" title="<?= h($row['message']) ?>"><?= nl2br(h($row['message'])) ?></div></td>
                <td><span class="text-muted small"><?= h($row['created_at']) ?></span></td>
                <td class="text-nowrap">
                  <!-- Square icon-only buttons -->
                  <a href="edit_message.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-icon btn-edit me-1" title="Edit">
                    <i class="bi bi-pencil-fill"></i>
                  </a>
                  <form action="delete_message.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this message?');">
                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                    <button class="btn btn-sm btn-icon btn-del" title="Delete">
                      <i class="bi bi-trash-fill"></i>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php else: ?>
    <p class="text-center text-muted">No messages found!</p>
  <?php endif; ?>
</div>
</body>
</html>



