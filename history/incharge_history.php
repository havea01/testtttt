<?php
session_start();
include('../db_connect.php');

$officerId = $_SESSION['incharge_id'];

// Officer Profile
echo "<h3>Officer Profile</h3>";
echo "<p>Name: ".$_SESSION['officer_name']."</p>";
echo "<p>ID: ".$officerId."</p>";
echo "<p>Station: ".$_SESSION['station']."</p>";

// Case Records
echo "<h3>Cases Handled</h3>";
$caseStmt = $conn->prepare("SELECT ob_number, case_title, incident_date, status FROM reports WHERE incharge_id = ?");
$caseStmt->bind_param("s", $officerId);
$caseStmt->execute();
$result = $caseStmt->get_result();
while ($row = $result->fetch_assoc()) {
    echo "<p>OB#: ".$row['ob_number']." | ".$row['case_title']." | ".$row['incident_date']." | Status: ".$row['status']."</p>";
}
$caseStmt->close();

// Actions Log
echo "<h3>Recent Actions</h3>";
$actionStmt = $conn->prepare("SELECT action, timestamp FROM history WHERE incharge_id = ? ORDER BY timestamp DESC");
$actionStmt->bind_param("s", $officerId);
$actionStmt->execute();
$actionResult = $actionStmt->get_result();
while ($row = $actionResult->fetch_assoc()) {
    echo "<p>".$row['timestamp']." - ".$row['action']."</p>";
}
$actionStmt->close();
?>
