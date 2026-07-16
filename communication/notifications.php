<?php
session_start();
include __DIR__ . '/../db_connect.php'; // adjust path if needed

// Fetch notifications from DB
$sql = "SELECT id, incharge_id, message, is_read, created_at 
        FROM notifications 
        ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Notifications</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h3 class="mb-4"><i class="fa fa-bell"></i> Notifications</h3>
  <div class="card shadow-sm">
    <div class="card-body">
      <?php if ($result->num_rows > 0): ?>
        <ul class="list-group list-group-flush">
          <?php while($row = $result->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <strong>Officer ID: <?php echo htmlspecialchars($row['incharge_id']); ?></strong><br>
                <small><?php echo htmlspecialchars($row['message']); ?></small>
              </div>
              <span class="badge badge-<?php echo $row['is_read'] ? 'secondary' : 'danger'; ?>">
                <?php echo $row['is_read'] ? 'Read' : 'Unread'; ?>
              </span>
              <small class="text-muted"><?php echo date("M d, Y H:i", strtotime($row['created_at'])); ?></small>
            </li>
          <?php endwhile; ?>
        </ul>
      <?php else: ?>
        <p class="text-muted">No notifications available.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
