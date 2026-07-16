<?php
session_start();
include __DIR__ . '/../db_connect.php';

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ["admin", "police"])) {
    header("Location: view_reports.php");
    exit();
}

$report_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM case_reports WHERE report_id=?");
$stmt->bind_param("i", $report_id);
$stmt->execute();
$result = $stmt->get_result();
$report = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $case_title = $_POST['case_title'];
    $incident_date = $_POST['incident_date'];
    $station = $_POST['station'];
    $details = $_POST['details'];
    $action_taken = $_POST['action_taken'];
    $officer_name = $_POST['officer_name'];

    $update = $conn->prepare("UPDATE case_reports SET case_title=?, incident_date=?, station=?, details=?, action_taken=?, officer_name=? WHERE report_id=?");
    $update->bind_param("ssssssi", $case_title, $incident_date, $station, $details, $action_taken, $officer_name, $report_id);
    $update->execute();

    header("Location: view_reports.php?id=$report_id");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Report</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
</head>
<body style="background:#08305a; color:#fff;">
<div class="container" style="background:#fff; color:#000; padding:20px; border-radius:8px;">
    <h3>Edit Report (OB: <?php echo htmlspecialchars($report['ob_no']); ?>)</h3>
    <form method="POST">
        <div class="form-group">
            <label>Case Title</label>
            <input type="text" name="case_title" class="form-control" value="<?php echo htmlspecialchars($report['case_title']); ?>" required>
        </div>
        <div class="form-group">
            <label>Incident Date</label>
            <input type="date" name="incident_date" class="form-control" value="<?php echo htmlspecialchars($report['incident_date']); ?>" required>
        </div>
        <div class="form-group">
            <label>Station</label>
            <input type="text" name="station" class="form-control" value="<?php echo htmlspecialchars($report['station']); ?>" required>
        </div>
        <div class="form-group">
            <label>Details</label>
            <textarea name="details" class="form-control" required><?php echo htmlspecialchars($report['details']); ?></textarea>
        </div>
        <div class="form-group">
            <label>Action Taken</label>
            <textarea name="action_taken" class="form-control"><?php echo htmlspecialchars($report['action_taken']); ?></textarea>
        </div>
        <div class="form-group">
            <label>Officer Name</label>
            <input type="text" name="officer_name" class="form-control" value="<?php echo htmlspecialchars($report['officer_name']); ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Save Changes</button>
        <a href="view_reports.php?id=<?php echo $report_id; ?>" class="btn btn-primary">Cancel</a>
    </form>
</div>
</body>
</html>
<a href="view_reports.php?id=<?php echo $row['report_id']; ?>" class="btn btn-info btn-sm">View</a>
