<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: HQlogin.php");
    exit;
}

include __DIR__ . '/../db_connect.php';

$report = [
    'report_id'    => '',
    'case_title'   => '',
    'incident_date'=> '',
    'station'      => '',
    'details'      => '',
    'action_taken' => '',
    'officer_name' => ''
];

// Load report if ID is passed
if (isset($_GET['id'])) {
    $report_id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM case_reports WHERE report_id=$report_id");
    if ($result && $result->num_rows > 0) {
        $report = $result->fetch_assoc();
    } else {
        echo "<p style='color:red;'>Report not found.</p>";
        exit;
    }
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $report_id     = intval($_POST['id']);
    $case_title    = $_POST['case_title'];
    $incident_date = $_POST['incident_date'];
    $station       = $_POST['station'];
    $details       = $_POST['details'];
    $action_taken  = $_POST['action_taken'];
    $officer_name  = $_POST['officer_name'];

    $stmt = $conn->prepare("UPDATE case_reports 
        SET case_title=?, incident_date=?, station=?, details=?, action_taken=?, officer_name=? 
        WHERE report_id=?");
    $stmt->bind_param("ssssssi", $case_title, $incident_date, $station, $details, $action_taken, $officer_name, $report_id);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Report updated successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Report</title>
  <link rel="stylesheet" href="../asserts/css/reportstyle1.css">
</head>
<body style="background:#08305a; color:#fff;">
  <h2>Edit Case Report</h2>
  <form method="POST">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($report['report_id']); ?>">

    <label>Case Title:</label><br>
    <input type="text" name="case_title" value="<?php echo htmlspecialchars($report['case_title']); ?>" required><br><br>

    <label>Incident Date:</label><br>
    <input type="date" name="incident_date" value="<?php echo htmlspecialchars($report['incident_date']); ?>" required><br><br>

    <label>Station:</label><br>
    <input type="text" name="station" value="<?php echo htmlspecialchars($report['station']); ?>" required><br><br>

    <label>Details:</label><br>
    <textarea name="details" rows="5" cols="40" required><?php echo htmlspecialchars($report['details']); ?></textarea><br><br>

    <label>Action Taken:</label><br>
    <textarea name="action_taken" rows="3" cols="40" required><?php echo htmlspecialchars($report['action_taken']); ?></textarea><br><br>

    <label>Officer's Name:</label><br>
    <input type="text" name="officer_name" value="<?php echo htmlspecialchars($report['officer_name']); ?>" required><br><br>

    <button type="submit">Update Report</button>
  </form>
</body>
</html>
