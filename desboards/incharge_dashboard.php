<?php
session_start();
include ('../db_connect.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "incharge") {
    header("Location: incharge_login.php");
    exit();
}

// Officer details
$officerName = $_SESSION['officer_name'] ?? 'Officer Name';
$officerId   = $_SESSION['incharge_id'] ?? 'INC001';
$station     = $_SESSION['station'] ?? 'Port Moresby HQ';
$lastLogin   = $_SESSION['last_login'] ?? date("d M Y H:i");

// Reports count
$reportCount = 0;
$reportStmt = $conn->prepare("SELECT COUNT(*) AS report_count FROM reports WHERE incharge_id = ?");
if ($reportStmt) {
    $reportStmt->bind_param("s", $officerId);
    $reportStmt->execute();
    $reportResult = $reportStmt->get_result();
    $reportCount = $reportResult->fetch_assoc()['report_count'] ?? 0;
    $reportStmt->close();
}

// Officers count
$officerCount = 0;
$officerStmt = $conn->prepare("SELECT COUNT(*) AS officer_count FROM police_officers");
if ($officerStmt) {
    $officerStmt->execute();
    $officerResult = $officerStmt->get_result();
    $officerCount = $officerResult->fetch_assoc()['officer_count'] ?? 0;
    $officerStmt->close();
}

// Notifications count
$notifCount = 0;
$notifStmt = $conn->prepare("SELECT COUNT(*) AS notif_count FROM notifications WHERE incharge_id = ? AND is_read = 0");
if ($notifStmt) {
    $notifStmt->bind_param("s", $officerId);
    $notifStmt->execute();
    $notifResult = $notifStmt->get_result();
    $notifCount = $notifResult->fetch_assoc()['notif_count'] ?? 0;
    $notifStmt->close();
}

// Messages count
$msgCount = 0;
$msgStmt = $conn->prepare("SELECT COUNT(*) AS msg_count FROM messages WHERE receiver_id = ? AND is_read = 0");
if ($msgStmt) {
    $msgStmt->bind_param("s", $officerId);
    $msgStmt->execute();
    $msgResult = $msgStmt->get_result();
    $msgCount = $msgResult->fetch_assoc()['msg_count'] ?? 0;
    $msgStmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Incharge Dashboard</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
</head>
<style >
/* Sidebar styling */
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  height: 100%;
  width: 240px;
  background: #800000;
  color: #FFFFFF;
  padding: 20px;
  box-shadow: 2px 0 9px rgba(0,0,0,0.2);
}

/* Profile box */
.profile-box {
  text-align: center;
  margin-bottom: 20px;
  padding-bottom: 30px;
  border-bottom: 3px solid #444;
}
.profile-box img {
  border: 2px solid #ffd700;
  margin-bottom: 10px;
}
.profile-box h4 {
  color: #ffd700;
  margin: 5px 0;
}
.profile-box p {
  font-size: 13px;
  margin: 2px 0;
}

/* Menu */
.sidebar h3 {
  color: #ffd700;
  margin: 15px 0;
  text-align: center;
}
.sidebar ul {
  list-style: none;
  padding: 0;
}
.sidebar ul li {
  margin: 12px 0;
}
.sidebar ul li a {
  color: #fff;
  text-decoration: none;
  display: block;
  padding: 8px;
  border-radius: 4px;
}
.sidebar ul li a:hover {
  background: #ffd700;
  color: #000;
}
.sidebar ul li a {
  display: block;
  background-color: #a00000;
  margin: 8px 0;
  padding: 10px 15px;
  border-radius: 10px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.3);
  transition: all 0.3s ease;
}

.sidebar ul li a:hover {
  background-color: #ffd700;
  color: #000;
  box-shadow: 0 0 10px #ffd700;
  transform: translateX(5px);
}

    footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background:#2020D4;
      color:#fff;
      padding:30px 0;
      z-index: 1000;
    }

</style>
<body style="background:#08305a; color:#fff;">

<!-- ===== LOGO STRIP ===== -->
<div class="container" style="margin-top:20px; margin-bottom:20px;">
  <div class="row text-center">
    <div class="col-md-4">
      <img src="../asserts/images/DPRTS_LOGO.PNG" alt="DPRTS Logo" height="60">
      <div style="color:#ffd700;">Digital Police Report Tracking System (DPRTS)</div>
    </div>
    <div class="col-md-4">
      <img src="../asserts/images/bg2.png" alt="PNG Flag" height="60">
      <div style="color:#ffd700;">Papua New Guinea</div>
    </div>
    <div class="col-md-4">
      <img src="../asserts/images/logo.png" alt="RPNGC Crest" height="60">
      <div style="color:#ffd700;">Royal Papua New Guinea Constabulary (RPNGC)</div>
    </div>
  </div>
</div>

<!-- ===== TOPBAR ===== -->
<nav class="navbar navbar-inverse" style="background:#0a2a5e; border:none;">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand" href="home.php" style="color:#ffd700;"><b>DPRTS Portal</b></a>
    </div>

    <ul class="nav navbar-nav navbar-right">
      <!-- Notifications -->
      <li>
        <a href="../report/incharge_view_reports.php" style="color:#ffd700;">
          <i class="fa fa-bell"></i>
          <span class="badge" style="background:red;"><?php echo $notifCount; ?></span>
        </a>
      </li>

      <!-- Messages -->
      <li>
        <a href="../report/incharge_view_reports.php" style="color:#ffd700;">
          <i class="fa fa-envelope"></i>
          <span class="badge" style="background:red;"><?php echo $msgCount; ?></span>
        </a>
      </li>
</ul>
</div>
</nav>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
  <!-- User Profile -->
  <div class="profile-box">
   <li><a href="../profile/profile.php">My Profile</a></li>
    <h4><?php echo $officerName; ?></h4>
    <p>ID: <?php echo $officerId; ?></p>
    <p>Station: <?php echo $station; ?></p>
  </div>

  <!-- Navigation -->
  <h3>Menu</h3>
  <ul>
    <li><a href="../desboards/incharge_dashboard.php">Dashboard</a></li>
    <li><a href="../report/view_reports.php">Reports</a></li>
    <li><a href="../regestration/list_officers.php">Officers</a></li>
    <li><a href="../history/incharge_history.php">History</a></li>
    <li><a href="../calendar.php">Calendar</a></li>
    <li><a href="../messages.php">Messages</a></li>
    <li><a href="../preferences.php">Preferences</a></li>
    <li><a href="../settings.php">⚙ Settings</a></li>
    <li><a href="../home.php">Logout</a></li>
  </ul>
</div>

<!-- ===== DASHBOARD CONTENT ===== -->
<div class="container" style="margin-top:40px;">
  <h2 class="text-center" style="color:#ffd700;">
    👮 Hello, <?php echo $officerName; ?> (<?php echo $officerId; ?>)
  </h2>
  <p class="text-center">
    Station: <?php echo $station; ?> | Last Login: <?php echo $lastLogin; ?>
  </p>

  <div class="row text-center" style="margin-top:30px;">
    <!-- Reports -->
    <div class="col-md-3">
      <div class="panel panel-info">
        <div class="panel-heading">Reports</div>
        <div class="panel-body">
          <h3><?php echo $reportCount; ?></h3>
          <p>Total Reports</p>
          <a href="../report/create_report.php" class="btn btn-warning btn-block">File Report</a>
          <a href="../report/view_reports.php" class="btn btn-primary btn-block">View Reports</a>
        </div>
      </div>
    </div>

    <!-- Officers -->
    <div class="col-md-3">
      <div class="panel panel-success">
        <div class="panel-heading">Police Officers</div>
        <div class="panel-body">
          <h3><?php echo $officerCount; ?></h3>
          <p>Registered Officers</p>
          <a href="../regestration/add_police.php" class="btn btn-success btn-block">Add Officer</a>
          <a href="../regestration/list_officers.php" class="btn btn-primary btn-block">View Officers</a>
        </div>
      </div>
    </div>

    <!-- History -->
    <div class="col-md-3">
      <div class="panel panel-warning">
        <div class="panel-heading">History</div>
        <div class="panel-body">
          <p>View your recent actions</p>
          <a href="../history/incharge_history.php" class="btn btn-warning btn-block">View History</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== FOOTER ===== -->
<footer>
  <div class="container">
    <div class="row">
      <!-- Office Info + Logo -->
      <div class="col-md-4 text-center">
        <img src="../asserts/images/logo.png" alt="RPNGC Logo" height="80" style="margin-bottom:10px;">
        <h4 style="color:#ffd700;">RPNGC Head Office</h4>
        <p>
          Police Headquarters, Konedobu<br>
          Port Moresby, NCD<br>
          Papua New Guinea
        </p>
      </div>

      <!-- Contact -->
      <div class="col-md-4">
        <h4 style="color:#ffd700;">Contact</h4>
        <p>
          Toll-free Number: <strong>1800-123-4567</strong><br>
          Email: <strong>rpngcchelpline@rpncc.gov.pg</strong><br>
          <a href="faqs.php" style="color:#ffd700;">Refer FAQs</a>
        </p>
      </div>

      <!-- Legal -->
      <div class="col-md-4">
        <h4 style="color:#ffd700;">Legal</h4>
        <ul style="list-style:none; padding-left:0; line-height:1.8;">
          <li><a href="legal/terms.php" style="color:#fff;">Terms & Conditions</a></li>
          <li><a href="legal/privacy.php" style="color:#fff;">Privacy Policy</a></li>
          <li><a href="#" style="color:#fff;">Data Protection Notice</a></li>
          <li><a href="#" style="color:#fff;">User Responsibilities</a></li>
        </ul>
      </div>
    </div>

    <!-- Social Media Row -->
    <div class="row" style="margin-top:20px; border-top:1px solid #444; padding-top:15px;">
      <div class="col-md-12 text-center">
        <h4 style="color:#ffd700;">Stay Connected</h4>
        <p>
          <a href="https://www.facebook.com/NationalPoliceHeadquarters" style="color:#fff; margin:0 10px; font-size:22px;"><i class="fa fa-facebook"></i></a>
          <a href="#" style="color:#fff; margin:0 10px; font-size:22px;"><i class="fa fa-twitter"></i></a>
          <a href="#" style="color:#fff; margin:0 10px; font-size:22px;"><i class="fa fa-instagram"></i></a>
          <a href="https://www.youtube.com/@RoyalPNGConstabulary" style="color:#fff; margin:0 10px; font-size:22px;"><i class="fa fa-youtube"></i></a>
        </p>
      </div>
    </div>

    <!-- Copyright -->
    <div class="text-center" style="margin-top:15px; font-size:14px;">
      © 2026 Royal Papua New Guinea Constabulary — All Rights Reserved.
    </div>
  </div>
</footer>