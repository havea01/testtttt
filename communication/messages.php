<?php
session_start();
include __DIR__ . '/../db_connect.php'; // adjust path if needed

// Fetch messages from DB
$sql = "SELECT id, sender_id, receiver_id, content, is_read, sent_at 
        FROM messages 
        ORDER BY sent_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Messages</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h3 class="mb-4"><i class="fa fa-envelope"></i> Messages</h3>
  <div class="card shadow-sm">
    <div class="card-body">
      <?php if ($result->num_rows > 0): ?>
        <table class="table table-hover">
          <thead class="thead-dark">
            <tr>
              <th>Sender</th>
              <th>Receiver</th>
              <th>Message</th>
              <th>Status</th>
              <th>Sent At</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['sender_id']); ?></td>
                <td><?php echo htmlspecialchars($row['receiver_id']); ?></td>
                <td><?php echo htmlspecialchars(substr($row['content'], 0, 50)); ?>...</td>
                <td>
                  <?php echo $row['is_read'] ? '<span class="badge badge-success">Read</span>' 
                                             : '<span class="badge badge-danger">Unread</span>'; ?>
                </td>
                <td><?php echo date("M d, Y H:i", strtotime($row['sent_at'])); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p class="text-muted">No messages found.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
