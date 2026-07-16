<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'police') {
    header("Location: ../officelogin/policelogin.php");
    exit();
}

include('../db_connect.php');

$message = "";

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_SESSION['police_id'];

    // Update Profile
    if (isset($_POST['update_profile'])) {
        $name = $_POST['officer_name'];
        $station = $_POST['station_name'];

        $stmt = $conn->prepare("UPDATE police_users SET officer_name=?, station_name=? WHERE police_id=?");
        $stmt->bind_param("ssi", $name, $station, $id);
        if ($stmt->execute()) {
            $_SESSION['officer_name'] = $name;
            $_SESSION['station_name'] = $station;
            $message = "Profile updated successfully!";
        } else {
            $message = "Error updating profile.";
        }
    }

    // Change Password
    if (isset($_POST['change_password'])) {
        $current = $_POST['current_password'];
        $new = $_POST['new_password'];

        $stmt = $conn->prepare("SELECT password FROM police_users WHERE police_id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result && password_verify($current, $result['password'])) {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE police_users SET password=? WHERE police_id=?");
            $update->bind_param("si", $hashed, $id);
            if ($update->execute()) {
                $message = "Password changed successfully!";
            } else {
                $message = "Error changing password.";
            }
        } else {
            $message = "Current password incorrect.";
        }
    }

    // Manage Preferences
    if (isset($_POST['update_preferences'])) {
        $theme = $_POST['theme'];
        $notifications = isset($_POST['notifications']) ? 1 : 0;

        $stmt = $conn->prepare("UPDATE police_users SET theme=?, notifications=? WHERE police_id=?");
        $stmt->bind_param("sii", $theme, $notifications, $id);
        if ($stmt->execute()) {
            $_SESSION['theme'] = $theme;
            $_SESSION['notifications'] = $notifications;
            $message = "Preferences updated successfully!";
        } else {
            $message = "Error updating preferences.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>System Settings</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <style>
    body {
      background:#f4f4f4;
  
    }
    .sidebar {
      position: fixed;
      top: 140px;
      left: 0;
      height: calc(100% - 140px);
      width: 260px;
      background: #BF0033;
      padding-top: 30px;
      color: #fff;
      overflow-y: auto;
      font-size: 18px;

    }
    .sidebar h3 {
      color: #ffd700;
      text-align: center;
      font-size: 22px;
      border-bottom: 2px solid #ffd700;
      padding-bottom: 10px;
    }
    .sidebar ul {
      list-style: none;
      padding: 0;
    }
    .sidebar ul li a {
      color: #fff;
      text-decoration: none;
      display: block;
      background-color: #a00000;
      margin: 10px 15px;
      padding: 10px 15px;
      border-radius: 8px;
      transition: all 0.3s ease;
        border-radius: 80px; 
    }
    .sidebar ul li a:hover {
      background-color: #ffd700;
      color: #000;
      transform: translateX(8px);
    }
    .main-content {
      margin-left: 260px;
      padding: 20px;
    }
    .main-content {
  margin-left: 260px;   /* keep space for sidebar */
  padding: 20px;
  max-width: 800px;     /* fixed width for square look */
  background: #616FB0;     /* white card background */
  border-radius: 80px;   /* rounded corners */
  box-shadow: 0 0 12px rgba(0,0,0,0.3); /* subtle shadow */
}
 }
    .logo-strip {
 position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 120px; /* taller strip for breathing space */
  background: #0a2a5e;
  padding: 20px 0;
  border-bottom: 3px solid #ffd700;
  z-index: 1030;
    height: 140px; /* taller strip */
  padding: 30px 0; /* more vertical space */
}
.navbar-fixed-top {
  top: 120px; /* matches logo-strip height */
}

.main-content {
  margin-left: 260px;
  padding: 220px 20px 20px 20px; /* extra top padding */
}

.logo-strip .row .col-md-4 {
  text-align: center; /* center logos and text */
}
 footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background:#0023BF;
      color:#fff;
      padding:30px 0;
      z-index: 1000;
    }

  </style>
</head>
<body>
<!-- ===== LOGO STRIP ===== -->
<div class="logo-strip" style="background:#0a2a5e; padding:20px 0; border-bottom:3px solid #ffd700;">
  <div class="container">
    <div class="row text-center">
      <div class="col-md-4">
        <img src="../asserts/images/DPRTS_LOGO.PNG" alt="DPRTS Logo" height="60">
        <div style="color:#ffd700; margin-top:5px;">Digital Police Report Tracking System (DPRTS)</div>
      </div>
      <div class="col-md-4">
        <img src="../asserts/images/bg2.png" alt="PNG Flag" height="60">
        <div style="color:#ffd700; margin-top:5px;">Papua New Guinea</div>
      </div>
      <div class="col-md-4">
        <img src="../asserts/images/logo.png" alt="RPNGC Crest" height="60">
        <div style="color:#ffd700; margin-top:5px;">Royal Papua New Guinea Constabulary (RPNGC)</div>
      </div>
    </div>
  </div>
</div>
<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
  <h3>Navigation</h3>
  <ul>
    <li><a href="../home.php"><i class="fa fa-home"></i> Home</a></li>
    <li><a href="../desboards/police_dashboard.php"><i class="fa fa-bar-chart"></i> Dashboard</a></li>
    <li><a href="../report/view_reports.php"><i class="fa fa-file"></i> Reports</a></li>
    <li><a href="../calendar/view_calendar.php"><i class="fa fa-calendar"></i> Calendar</a></li>
    <li><a href="../messages/inbox.php"><i class="fa fa-envelope"></i> Messages</a></li>
    <li><a href="../notifications/manage_notifications.php"><i class="fa fa-bell"></i> Notifications</a></li>
    <li><a href="../settings/system_settings.php" style="background:#ffd700; color:#000;"><i class="fa fa-cogs"></i> System Settings</a></li>
    <li><a href="../audit/audit_logs.php"><i class="fa fa-list-alt"></i> Audit Logs</a></li>
    <li><a href="../legal/manage_compliance.php"><i class="fa fa-balance-scale"></i> Legal</a></li>
    <li><a href="../officelogin/policelogin.php"><i class="fa fa-sign-out"></i> Logout</a></li>
  </ul>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="main-content">
  <h2 class="text-center">System Settings</h2>
  <?php if ($message): ?>
    <div class="alert alert-info text-center"><?php echo $message; ?></div>
  <?php endif; ?>

  <!-- Profile Update -->
  <div class="panel panel-primary">
    <div class="panel-heading">Update Profile</div>
    <div class="panel-body">
      <form method="post">
        <div class="form-group">
          <label>Officer Name</label>
          <input type="text" name="officer_name" class="form-control" 
                 value="<?php echo $_SESSION['officer_name']; ?>" required>
        </div>
        <div class="form-group">
          <label>Station Name</label>
          <input type="text" name="station_name" class="form-control" 
                 value="<?php echo $_SESSION['station_name']; ?>" required>
        </div>
        <button type="submit" name="update_profile" class="btn btn-success">Update Profile</button>
      </form>
    </div>
  </div>

  <!-- Change Password -->
  <div class="panel panel-warning">
    <div class="panel-heading">Change Password</div>
    <div class="panel-body">
      <form method="post">
        <div class="form-group">
          <label>Current Password</label>
          <input type="password" name="current_password" class="form-control" required>
        </div>
        <div class="form-group">
          <label>New Password</label>
          <input type="password" name="new_password" class="form-control" required>
        </div>
        <button type="submit" name="change_password" class="btn btn-danger">Change Password</button>
      </form>
    </div>
  </div>

  <!-- Preferences -->
  <div class="panel panel-info">
    <div class="panel-heading">Manage Preferences</div>
    <div class="panel-body">
      <form method="post">
        <div class="form-group">
          <label>Theme</label>
          <select name="theme" class="form-control">
            <option value="light" <?php echo ($_SESSION['theme'] ?? '') === 'light' ? 'selected' : ''; ?>>Light</option>
            <option value="dark" <?php echo ($_SESSION['theme'] ?? '') === 'dark' ? 'selected' : ''; ?>>Dark</option>
          </select>
        </div>
        <div class="checkbox">
          <label>
            <input type="checkbox" name="notifications" 
              <?php echo ($_SESSION['notifications'] ?? 1) ? 'checked' : ''; ?>> Enable Notifications
          </label>
        </div>
        <button type="submit" name="update_preferences" class="btn btn-info">Save Preferences</button>
      </form>
    </div>
  </div>
<!-- Back to Home Button -->
<div class="text-center" style="margin-top:20px;">
  <a href="../desboards/police_dashboard.php" class="btn btn-default" style="font-size:18px; color:#000;">
    <i class="fa fa-arrow-left"></i> Back to Home
  </a>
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
</body>

