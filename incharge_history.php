<?php
session_start();
include('../db_connect.php');

// Ensure officer is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "incharge") {
    header("Location: incharge_login.php");
    exit();
}

$officerId   = $_SESSION['incharge_id'] ?? 'INC001';
$officerName = $_SESSION['officer_name'] ?? 'Officer Name';
$station     = $_SESSION['station'] ?? 'Unknown Station';
$lastLogin   = $_SESSION['last_login'] ?? date("d M Y H:i");
$createdBy   = $_SESSION['officer_name']; // adjust if your session stores differently
?>
<!DOCTYPE html>
<html>
<head>
  <title>Incharge History</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
</head>
<body style="background:#08305a; color:#fff;">

<div class="container" style="margin-top:40px;">
  <!-- Officer Profile -->
  <h2 class="text-center" style="color:#ffd700;">Officer Profile</h2>
  <div class="panel panel-default" style="background:#0a1a3a; color:#fff;">
    <div class="panel-body text-center">
      <p><strong>Name:</strong> <?php echo $officerName; ?></p>
      <p><strong>ID:</strong> <?php echo $officerId; ?></p>
      <p><strong>Station:</strong> <?php echo $station; ?></p>
      <p><strong>Last Login:</strong> <?php echo $lastLogin; ?></p>
    </div>
  </div>

  <!-- Cases Handled -->
  <h3 style="color:#ffd700;">Cases Handled</h3>
  <?php
  $caseStmt = $conn->prepare("SELECT COUNT(*) AS case_count FROM case_reports WHERE created_by = ?");
  if ($caseStmt === false) {
      die("SQL error: " . $conn->error);
  }
  $caseStmt->bind_param("s", $createdBy);
  $caseStmt->execute();
  $result = $caseStmt->get_result();
  $row = $result->fetch_assoc();
  $caseCount = $row['case_count'] ?? 0;
  echo "<div class='alert alert-info'><strong>Total Cases Handled:</strong> ".$caseCount."</div>";
  $caseStmt->close();

  // Show full list of cases
  $listStmt = $conn->prepare("SELECT ob_no, case_title, incident_date, station FROM case_reports WHERE created_by = ? ORDER BY incident_date DESC");
  if ($listStmt === false) {
      die("SQL error: " . $conn->error);
  }
  $listStmt->bind_param("s", $createdBy);
  $listStmt->execute();
  $listResult = $listStmt->get_result();

  if ($listResult->num_rows > 0) {
      echo "<table class='table table-bordered' style='background:#0a1a3a; color:#fff;'>";
      echo "<tr><th>OB Number</th><th>Case Title</th><th>Incident Date</th><th>Station</th></tr>";
      while ($row = $listResult->fetch_assoc()) {
          echo "<tr>
                  <td>".$row['ob_no']."</td>
                  <td>".$row['case_title']."</td>
                  <td>".$row['incident_date']."</td>
                  <td>".$row['station']."</td>
                </tr>";
      }
      echo "</table>";
  } else {
      echo "<p>No case records found.</p>";
  }
  $listStmt->close();
  ?>

  <!-- Registered Officers -->
  <h3 style="color:#ffd700;">Registered Police Officers</h3>
  <?php
  $officerStmt = $conn->prepare("SELECT id, full_name, badge_number, police_iid, station, province, district, email, phone, rank FROM police_users ORDER BY full_name ASC");
  if ($officerStmt === false) {
      die("SQL error: " . $conn->error);
  }
  $officerStmt->execute();
  $officerResult = $officerStmt->get_result();

  if ($officerResult->num_rows > 0) {
      echo "<table class='table table-striped' style='background:#0a1a3a; color:#fff;'>";
      echo "<tr><th>ID</th><th>Full Name</th><th>Badge Number</th><th>Police IID</th><th>Station</th><th>Province</th><th>District</th><th>Email</th><th>Phone</th><th>Rank</th></tr>";
      while ($row = $officerResult->fetch_assoc()) {
          echo "<tr>
                  <td>".$row['id']."</td>
                  <td>".$row['full_name']."</td>
                  <td>".$row['badge_number']."</td>
                  <td>".$row['police_iid']."</td>
                  <td>".$row['station']."</td>
                  <td>".$row['province']."</td>
                  <td>".$row['district']."</td>
                  <td>".$row['email']."</td>
                  <td>".$row['phone']."</td>
                  <td>".$row['rank']."</td>
                </tr>";
      }
      echo "</table>";
  } else {
      echo "<p>No officers registered yet.</p>";
  }
  $officerStmt->close();
  ?>

  <!-- Actions Log -->
  <h3 style="color:#ffd700;">Recent Actions</h3>
  <?php
  $actionStmt = $conn->prepare("SELECT action, timestamp FROM history WHERE officer_name = ? ORDER BY timestamp DESC");
  if ($actionStmt === false) {
      die("SQL error: " . $conn->error);
  }
  $actionStmt->bind_param("s", $officerName);
  $actionStmt->execute();
  $actionResult = $actionStmt->get_result();

  if ($actionResult->num_rows > 0) {
      echo "<ul class='list-group'>";
      while ($row = $actionResult->fetch_assoc()) {
          echo "<li class='list-group-item' style='background:#0a1a3a; color:#fff;'>"
               .$row['timestamp']." - ".$row['action']."</li>";
      }
      echo "</ul>";
  } else {
      echo "<p>No recent actions recorded.</p>";
  }
  $actionStmt->close();
  ?>
</div>

</body>
</html>
