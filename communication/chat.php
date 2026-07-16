<?php
session_start();
include('../db_connect.php');

$to = $_GET['to']; // police_id of receiver
$from = $_SESSION['police_id'];

// Handle new message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = $conn->real_escape_string($_POST['message']);
    $conn->query("INSERT INTO messages (sender_id, receiver_id, message) 
                  VALUES ('$from', '$to', '$msg')");
}

// Fetch conversation
$sql = "SELECT * FROM messages 
        WHERE (sender_id='$from' AND receiver_id='$to') 
           OR (sender_id='$to' AND receiver_id='$from') 
        ORDER BY timestamp ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Chat</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
</head>
<body>
<div class="container">
  <h3>Chat with Officer <?php echo $to; ?></h3>
  <div style="border:1px solid #ccc; height:300px; overflow-y:scroll; padding:10px;">
    <?php while($row = $result->fetch_assoc()): ?>
      <p><strong><?php echo $row['sender_id']; ?>:</strong> <?php echo $row['message']; ?></p>
    <?php endwhile; ?>
  </div>
  <form method="post">
    <input type="text" name="message" class="form-control" placeholder="Type a message...">
    <button type="submit" class="btn btn-primary" style="margin-top:10px;">Send</button>
  </form>
</div>
</body>
</html>
