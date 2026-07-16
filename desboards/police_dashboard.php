<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'police') {
    header("Location: ../officelogin/policelogin.php");
    exit();
}

include('../db_connect.php');

// Reports count
$reportCount = 0;
$reportResult = $conn->query("SELECT COUNT(*) AS total FROM case_reports");

if ($reportResult) {
    $reportCount = $reportResult->fetch_assoc()['total'];
} else {
    echo "<p style='color:red;'>Error in reports query: " . $conn->error . "</p>";
}

// Officers count
$officerCount = 0;
$officerResult = $conn->query("SELECT COUNT(*) AS total FROM police_users");
if ($officerResult) {
    $officerCount = $officerResult->fetch_assoc()['total'];
} else {
    echo "<p style='color:red;'>Error in police_users query: " . $conn->error . "</p>";
}
?>
<?php
$station = $_SESSION['station_name'];

$sql = "SELECT full_name, police_id 
        FROM police_online 
        JOIN police_users ON police_online.officer_id = police_users.id
        WHERE police_online.station_name = '$station' 
          AND police_online.status = 'online'";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<li style='margin:8px 0; color:#ffd700;'>
                <i class='fa fa-user-circle'></i> 
                {$row['full_name']} (ID: {$row['police_id']})
                <a href='chat.php?to={$row['police_id']}' 
                   class='btn btn-warning btn-sm' style='margin-left:10px;'>
                   <i class='fa fa-comments'></i> Chat
                </a>
              </li>";
    }
} else {
    echo "<p style='color:red;'>No officers online at this station or query failed: " . $conn->error . "</p>";
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>Police Dashboard</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="../asserts/css/fontawesome/all.min.css">

   <link rel="stylesheet" href="../asserts/css/police_dashboard.css">
</head>
<body>

<!-- ===== HEADER STRIP ===== -->
<div class="logo-strip">
  <div class="container-fluid">
    <div class="row">
      
      <!-- Left side: grouped logos -->
      <div class="col-md-6 logos-group">
        <div class="logo-item">
          <img src="../asserts/images/DPRTS_LOGO.PNG" alt="DPRTS Logo">
          <div class="logo-text">Digital Police Report Tracking System (DPRTS)</div>
        </div>
        <div class="logo-item">
          <img src="../asserts/images/bg2.png" alt="PNG Flag">
          <div class="logo-text">Papua New Guinea</div>
        </div>
        <div class="logo-item">
          <img src="../asserts/images/logo.png" alt="RPNGC Crest">
          <div class="logo-text">Royal Papua New Guinea Constabulary (RPNGC)</div>
        </div>
      </div>

      <!-- Right side: buttons and search -->
      <div class="col-md-6 actions-group">
        <a href="../communication/notifications.php" class="nav-link"><i class="fa fa-bell"></i></a>
        <a href="../communication/messages.php" class="nav-link"><i class="fa fa-envelope"></i></a>
        <form id="logoutForm" action="../officelogin/official_login.php" method="post">
          <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-sign-out"></i> Logout</button>

        </form>
        <form class="navbar-form" action="../report/search_reports.php" method="get">
          <input type="text" name="keyword" placeholder="Search reports...">
          <button type="submit" class="btn btn-warning btn-sm"><i class="fa fa-search"></i></button>
        </form>
      </div>

    </div>
  </div>
</div>
<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
  <div class="logo">DPRTS Portal</div>
  <h3>Menu</h3>
  <ul>
    <li><a href="police_dashboard.php"><i class="fa fa-home"></i> Home</a></li>
    <li><a href="../communication/calendar.php"><i class="fa fa-calendar"></i> Calendar</a></li>
    <li><a href="../report/view_reports.php"><i class="fa fa-file"></i> Reports</a></li>
    <li><a href="police_dashboard.php"><i class="fa fa-bar-chart"></i> Dashboard</a></li>
    <li><a href="../communication/contacts.php"><i class="fa fa-users"></i> Contacts</a></li>
    <li><a href="../regestration/manage_admin.php"><i class="fa fa-user-secret"></i> Manage Admin</a></li>
    <li><a href="../report/reports_oversight.php"><i class="fa fa-check-square"></i> Reports Oversight</a></li>
    <li><a href="../notifications/manage_notifications.php"><i class="fa fa-bullhorn"></i> Notifications</a></li>
    <li><a href="../audit/audit_logs.php"><i class="fa fa-list-alt"></i> Audit Logs</a></li>
    <li><a href="../setting/system_settings.php"><i class="fa fa-cogs"></i> System Settings</a></li>
    <li><a href="../statistics/analytics.php"><i class="fa fa-line-chart"></i> Analytics</a></li>
    <li><a href="../legal/manage_compliance.php"><i class="fa fa-balance-scale"></i> Legal & Compliance</a></li>
    <li><a href="../officelogin/official_login.php"><i class="fa fa-sign-out"></i> Logout</a></li>

  </ul>
</div>

<div class="welcome-banner">
  <h2>
    Welcome, 
    <?php echo isset($_SESSION['officer_name']) ? $_SESSION['officer_name'] : "Police Officer"; ?>
    (ID: <?php echo isset($_SESSION['police_id']) ? $_SESSION['police_id'] : "Unknown"; ?>,
     Station: <?php echo isset($_SESSION['station_name']) ? $_SESSION['station_name'] : "Unknown"; ?>)
  </h2>
</div>

<div class="row text-center dashboard-row">
  <!-- Reports, Case Assignment, Calendar, Analytics boxes -->
</div>

  <!-- Reports -->
  <div class="col-md-3 dashboard-box">
    <div class="panel panel-info">
      <div class="panel-heading">Reports</div>
      <div class="panel-body">
        <h3><?php echo $reportCount; ?></h3>
        <p>Total Reports</p>
      </div>
    </div>
    <div class="panel-buttons">
      <a href="../report/create_report.php" class="btn btn-warning btn-red">
        <i class="fa fa-user-shield"></i> File Police Report
      </a>
      <a href="../report/view_reports.php" class="btn btn-warning btn-blue">
        <i class="fa fa-user-shield"></i> View Reports
      </a>
    </div>
  </div>

  <!-- Case Assignment -->
  <div class="col-md-3 dashboard-box">
    <div class="panel panel-warning">
      <div class="panel-heading">Case Assignment</div>
      <div class="panel-body">
        <h3>Assign / Reassign</h3>
        <p>Manage officer case assignments</p>
      </div>
    </div>
    <div class="panel-buttons">
      <a href="../cases/assign_case.php" class="btn btn-warning btn-red">
        <i class="fa fa-tasks"></i> Assign Case
      </a>
      <a href="../cases/view_assignments.php" class="btn btn-warning btn-blue">
        <i class="fa fa-eye"></i> View Assignments
      </a>
    </div>
  </div>

  <!-- Incident Calendar -->
  <div class="col-md-3 dashboard-box">
    <div class="panel panel-primary">
      <div class="panel-heading">Incident Calendar</div>
      <div class="panel-body">
        <h3>Schedule</h3>
        <p>Hearings, patrols, investigations</p>
      </div>
    </div>
    <div class="panel-buttons">
      <a href="../calendar/add_event.php" class="btn btn-warning btn-red">
        <i class="fa fa-calendar-plus-o"></i> Add Event
      </a>
      <a href="../calendar/view_calendar.php" class="btn btn-warning btn-blue">
        <i class="fa fa-calendar"></i> View Calendar
      </a>
    </div>
  </div>
  
  <!-- Analytics -->
  <div class="col-md-3 dashboard-box">
    <div class="panel panel-info">
      <div class="panel-heading">Analytics</div>
      <div class="panel-body">
        <h3>Crime Trends</h3>
        <p>Visual reports & statistics</p>
      </div>
    </div>
    <div class="panel-buttons">
      <a href="../statistics/analytics.php" class="btn btn-warning btn-red">
        <i class="fa fa-line-chart"></i> View Analytics
      </a>
    </div>
  </div>
</div>
<!-- Incident Calendar -->
  <div class="col-md-3 dashboard-box">
    <div class="panel panel-primary">
      <div class="panel-heading">Incident Calendar</div>
      <div class="panel-body">
        <h3>Schedule</h3>
        <p>Hearings, patrols, investigations</p>
      </div>
    </div>
    <div class="panel-buttons">
      <a href="../calendar/add_event.php" class="btn btn-warning btn-red">
        <i class="fa fa-calendar-plus-o"></i> Add Event
      </a>
      <a href="../calendar/view_calendar.php" class="btn btn-warning btn-blue">
        <i class="fa fa-calendar"></i> View Calendar
      </a>
    </div>
  </div>
<!-- Online Officers -->
<?php
$station = $_SESSION['station_name'];
$sql = "SELECT full_name, police_id 
        FROM police_online 
        JOIN police_users ON police_online.officer_id = police_users.id
        WHERE police_online.station_name = '$station' 
          AND police_online.status = 'online'";
$result = $conn->query($sql);
?>

<!-- Online Officers -->
<div class="col-md-3 dashboard-box">
  <div class="panel panel-success">
    <div class="panel-heading">Online Officers</div>
    <div class="panel-body">
      <ul style="list-style:none; padding:0;">
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <li style="margin:8px 0; color:#ffd700;">
              <i class="fa fa-user-circle"></i>
              <?php echo $row['full_name']; ?> (ID: <?php echo $row['police_id']; ?>)
              <a href="chat.php?to=<?php echo $row['police_id']; ?>" 
                 class="btn btn-warning btn-sm" style="margin-left:10px;">
                <i class="fa fa-comments"></i> Chat
              </a>
            </li>
          <?php endwhile; ?>
        <?php else: ?>
          <li>No officers online at this station.</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</div>

<!-- Law Book -->
<div class="col-md-3 dashboard-box">
  <div class="panel panel-danger">
    <div class="panel-heading">Law Book</div>
    <div class="panel-body">
      <h3>Criminal Code</h3>
      <p>Categories of crime & penalties</p>
    </div>
  </div>
  <div class="panel-buttons">
    <a href="../legal/view_laws.php" class="btn btn-warning btn-red">
      <i class="fa fa-balance-scale"></i> View Laws
    </a>
   
  </div>
</div>




<!-- ===== FOOTER ===== -->
<footer>
  <div class="container">
    <div class="row">
      <!-- Office Info + Logo -->
      <div class="col-md-3 text-center">
        <img src="../asserts/images/logo.png" alt="RPNGC Logo" height="80" >
        <h4 >RPNGC Head Office</h4>
        <p>
          Police Headquarters, Konedobu<br>
          Port Moresby, NCD<br>
          Papua New Guinea
        </p>
      </div>

     <div class="footer-map">
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3940.566274054882!2d147.157!3d-9.478!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6c4ea7b0b7c6b2f1%3A0x7d6b8b2b8b2b8b2b!2sPolice%20Headquarters%2C%20Konedobu%2C%20Port%20Moresby!5e0!3m2!1sen!2spg!4v1680000000000!5m2!1sen!2spg"
      width="100%"
      height="100%"
      allowfullscreen=""
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  </div>

      <!-- Footer Section -->
<div class="footer-container">
  <!-- Contact -->
  <div class="footer-box">
    <h4><i class="fas fa-phone-alt"></i> Contact</h4>
    <p>
      Toll-free Number: <strong><a href="tel:18001234567">+ (675) 74173471</a></strong><br>
      Email: <strong><a href="mailto: rpngcchelpline@rpncc.gov.pg">rpngcchelpline@rpncc.gov.pg</a></strong><br>
      <a href="faqs.php"><i class="fas fa-question-circle"></i> Refer FAQs</a>
    </p>
  </div>

  <!-- Legal -->
  <div class="footer-box">
    <h4><i class="fas fa-balance-scale"></i>Legal</h4>
    <ul>
      <li><a href="legal/terms.php"><i class="fas fa-file-contract"></i> Terms & Conditions</a></li>
      <li><a href="legal/privacy.php"><i class="fas fa-user-shield"></i> Privacy Policy</a></li>
      <li><a href="#"><i class="fas fa-shield-alt"></i> Data Protection Notice</a></li>
      <li><a href="#"><i class="fas fa-users"></i> User Responsibilities</a></li>
    </ul>
  </div>
</div>
    
    <!-- Social Media Row -->
<div class="row footer-social">
  <div class="col-md-12 text-center">
    <h4>Stay Connected</h4>
    <p>
      <a href="https://www.facebook.com/NationalPoliceHeadquarters"><i class="fa fa-facebook"></i></a>
      <a href="#"><i class="fa fa-twitter"></i></a>
      <a href="#"><i class="fa fa-instagram"></i></a>
      <a href="https://www.youtube.com/@RoyalPNGConstabulary"><i class="fa fa-youtube"></i></a>
    </p>
  </div>
</div>

<!-- Copyright -->
<div class="text-center footer-copy">
  © 2026 Royal Papua New Guinea Constabulary — All Rights Reserved.
</div>
</footer>
<!-- Blur overlay -->
<div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
     background:rgba(255,255,255,0.6); backdrop-filter:blur(8px); z-index:9999;">
</div>

<!-- Confirmation Modal -->
<div id="logoutModal" style="display:none; position:fixed; top:50%; left:50%;
     transform:translate(-50%,-50%); background:#fff; padding:20px; border-radius:8px;
     box-shadow:0 4px 10px rgba(0,0,0,0.3); z-index:10000;">
  <p>Are you sure you want to logout?</p>
  <button id="confirmLogout" class="btn btn-danger btn-sm">Yes</button>
  <button id="cancelLogout" class="btn btn-default btn-sm">Cancel</button>
</div>

<!-- Loader (hidden until confirm) -->
<div id="loaderBox" style="display:none; position:fixed; top:50%; left:50%;
     transform:translate(-50%,-50%); z-index:10001;">
  <div class="loader"></div>
</div>

<script>
document.querySelectorAll("a[href='../officelogin/official_login.php'], form#logoutForm button")
.forEach(function(el){
  el.addEventListener("click", function(e){
    e.preventDefault();
    // Show blur + modal together
    document.getElementById("overlay").style.display = "block";
    document.getElementById("logoutModal").style.display = "block";
  });
});

document.getElementById("cancelLogout").addEventListener("click", function(){
  document.getElementById("logoutModal").style.display = "none";
  document.getElementById("overlay").style.display = "none";
});

document.getElementById("confirmLogout").addEventListener("click", function(){
  document.getElementById("logoutModal").style.display = "none";
  document.getElementById("loaderBox").style.display = "block";

  // Wait 2 seconds before redirect
  setTimeout(function(){
    window.location.href = "../officelogin/official_login.php";
  }, 2000);
});
</script>
</body>
</html>