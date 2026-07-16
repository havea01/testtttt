<?php
session_start();
include('../db_connect.php'); // adjust path if needed

// Fetch reports and activities
$reports = mysqli_query($conn, "SELECT id, title, due_date, status FROM reports ORDER BY due_date ASC");
$activities = mysqli_query($conn, "SELECT id, activity_type, start_time, end_time FROM activities ORDER BY start_time ASC");
$reports = mysqli_query($conn, "SELECT id, title, due_date, status FROM reports ORDER BY due_date ASC");
if (!$reports) {
    die("Reports query failed: " . mysqli_error($conn));
}

$activities = mysqli_query($conn, "SELECT id, activity_type, start_time, end_time FROM activities ORDER BY start_time ASC");
if (!$activities) {
    die("Activities query failed: " . mysqli_error($conn));
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Calendar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="container mt-4">

    <h3><i class="fa fa-calendar"></i> Calendar</h3>
    <hr>

    <!-- Notifications -->
    <div class="alert alert-info">
        <strong>Notifications:</strong><br>
        <?php while($r = mysqli_fetch_assoc($reports)): ?>
            <p>
                <i class="fa fa-file"></i> Report: <b><?= $r['title'] ?></b> 
                - Due: <?= $r['due_date'] ?> 
                - Status: <?= $r['status'] ?>
            </p>
        <?php endwhile; ?>

        <?php while($a = mysqli_fetch_assoc($activities)): ?>
            <p>
                <i class="fa fa-clock"></i> Activity: <b><?= ucfirst($a['activity_type']) ?></b> 
                - Start: <?= $a['start_time'] ?> 
                - End: <?= $a['end_time'] ?>
            </p>
        <?php endwhile; ?>
    </div>

    <!-- Calendar Placeholder -->
    <div id="calendar" class="border p-3">
        <p>📅 Calendar view will be integrated here (e.g., FullCalendar JS).</p>
    </div>

</body>
</html>
