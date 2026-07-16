<?php
session_start();

// Only allow HQ/Admin role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: ../officelogin/official_login.php");
    exit;
}

// Optional: store userId in session during login
// $_SESSION['user'] = $userId; (set this in HQlogin.php)

include('../db_connect.php'); // adjust path

// Count reports
$reportResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM case_reports");
$reportCount = $reportResult ? mysqli_fetch_assoc($reportResult)['total'] : 0;

// Count police officers
$officerResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM police_users");
$officerCount = $officerResult ? mysqli_fetch_assoc($officerResult)['total'] : 0;

// Count incharge officers
$inchargeResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM incharge_users");
$inchargeCount = $inchargeResult ? mysqli_fetch_assoc($inchargeResult)['total'] : 0;
?>
<!DOCTYPE html>
<html>
<head>
  <title>HQ/Admin Dashboard</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
  body { background:#08305a; color:#fff; }
  .sidebar {
    position: fixed; top:0; left:0; height:100%; width:220px;
    background:#0a2a5e; padding-top:20px; color:#fff;
  }
  .sidebar a { display:block; padding:12px; color:#fff; text-decoration:none; }
  .sidebar a:hover { background:#001f3f; color:#ffd700; }
  .sidebar .logo { font-size:20px; font-weight:bold; color:#ffd700; margin-bottom:20px; text-align:center; }
  .sidebar .add-entry { background:#007bff; color:#fff; text-align:center; padding:10px; margin-top:20px; }
  .main { margin-left:240px; padding:20px; }
  .panel-heading { font-weight:bold; }


    .sidebar {
  position: fixed;
  top: 0; left: 0;
  height: 100%; width: 220px;
  background: #0a2a5e;
  padding-top: 20px;
  color: #fff;
}
.sidebar a {
  display: block;
  padding: 12px;
  color: #fff;
  text-decoration: none;
}
.sidebar a:hover {
  background: #001f3f;
  color: #ffd700;
}
.sidebar .logo {
  font-size: 20px;
  font-weight: bold;
  color: #ffd700;
  margin-bottom: 20px;
  text-align: center;
}
.sidebar .add-entry {
  background: #007bff;
  color: #fff;
  text-align: center;
  padding: 10px;
  margin-top: 20px;
}
.main {
  margin-left: 240px;
  padding: 20px;
}

  body { 
    background: skyblue;   /* Sky blue background */
    color: red;            /* Red font color */
  }
  .sidebar {
    position: fixed; 
    top:0; left:0; 
    height:100%; width:220px;
    background:#0a2a5e; 
    padding-top:20px; 
    color:#fff;
  }
  .sidebar a { 
    display:block; 
    padding:12px; 
    color:#fff; 
    text-decoration:none; 
  }
  .sidebar a:hover { 
    background:#001f3f; 
    color:#ffd700; 
  }
  .sidebar .logo { 
    font-size:20px; 
    font-weight:bold; 
    color:#ffd700; 
    margin-bottom:20px; 
    text-align:center; 
  }
  .sidebar .add-entry { 
    background:#007bff; 
    color:#fff; 
    text-align:center; 
    padding:10px; 
    margin-top:20px; 
  }
  .main { 
    margin-left:240px; 
    padding:20px; 
  }
  .panel-heading { 
    font-weight:bold; 
  }
   /* ===== HEADER STRIP ===== */
    .header-strip {
      background-color: #002b5c;
      color: #fff;
      padding: 15px 0;
      box-shadow: 0 2px 5px rgba(0,0,0,0.3);
    }

    .header-row {
      display: flex;
      justify-content: space-around;
      align-items: center;
      flex-wrap: wrap;
    }

    .header-title {
      font-weight: 700;
      font-size: 22px;
      text-align: center;
    }

    .header-info {
      text-align: right;
      font-size: 14px;
      margin-right: 50px;

    
    }
    footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background:#0a2a5e;
      color:#fff;
      padding:30px 0;
      z-index: 1000;
    }

  </style>
</head>
<body>
  <!-- ===== HEADER STRIP ===== -->
  <div class="header-strip">
    <div class="row header-row">
      <div class="col-md-3 text-center">
        <img src="../asserts/images/DPRTS_LOGO.PNG" alt="RPNGC Crest" height="60">
        <div class="header-title">.......Digital Police Report Tracking System (DPRTS)</div>
      </div>
      <div class="col-md-3 text-center">
        <img src="../asserts/images/bg2.png" alt="PNG Flag" height="60">
        <div class="header-title">Papua New Guinea</div>
      </div>
      <div class="col-md-3 text-center">
        <img src="../asserts/images/logo.png" alt="RPNGC Crest" height="60">
        <div class="header-title">Royal Papua New Guinea Constabulary (RPNGC)</div>
      </div>
    </div>
  </div>

<!-- Topbar -->
<div class="topbar" style="background:#08305a; color:#fff; padding:10px; display:flex; justify-content:flex-end; align-items:center;">
  
  <!-- Notifications -->
  <a href="notifications.php" style="color:#ffd700; margin-right:20px; font-size:20px;">
    <i class="fa fa-bell"></i>
  </a>
  
  <!-- Messages -->
  <a href="messages.php" style="color:#ffd700; margin-right:20px; font-size:20px;">
    <i class="fa fa-envelope"></i>
  </a>
  
  <!-- Logout -->
  <form id="logoutForm" action="../officelogin/official_login.php" method="post" style="display:inline;">
    <button type="button" id="logoutBtn" class="btn btn-danger btn-sm">
      <i class="fa fa-sign-out"></i> Logout
    </button>
  </form>
</div>

<!-- Search-style loading bar -->
<div id="loadingBar" style="display:none; margin-top:20px; text-align:center;">
  <input type="text" placeholder="Logging out..." 
         style="width:300px; padding:10px; font-size:16px; border:2px solid #08305a; border-radius:5px;" disabled>
  <div style="margin-top:10px; width:300px; height:5px; background:#ccc; border-radius:3px; overflow:hidden; margin:auto;">
    <div id="progress" style="width:0%; height:100%; background:#08305a;"></div>
  </div>
</div>
<div class="sidebar">
  <div class="logo">DPRTS Portal</div>
  <a href="home.php"><i class="fa fa-home"></i> Home</a>
  <a href="calendar.php"><i class="fa fa-calendar"></i> Calendar</a>
  <a href="../report/view_reports.php"><i class="fa fa-file"></i> Reports</a>
  <a href="dashboard.php"><i class="fa fa-bar-chart"></i> Dashboard</a>
  <a href="contacts.php"><i class="fa fa-users"></i> Contacts</a>
  
  <!-- Management Functions -->
  <a href="../regestration/manage_admin.php"><i class="fa fa-user-secret"></i> Manage Admin</a>
  <a href="../report/reports_oversight.php"><i class="fa fa-check-square"></i> Reports Oversight</a>
  <a href="../notifications/manage_notifications.php"><i class="fa fa-bullhorn"></i> Notifications</a>
  <a href="../audit/audit_logs.php"><i class="fa fa-list-alt"></i> Audit Logs</a>
  <a href="../settings/system_settings.php"><i class="fa fa-cogs"></i> System Settings</a>
  <a href="../statistics/analytics.php"><i class="fa fa-line-chart"></i> Analytics</a>
  <a href="../legal/manage_compliance.php"><i class="fa fa-balance-scale"></i> Legal & Compliance</a>

  <div class="add-entry">+ Add new entry</div>
</div>


<!-- MAIN CONTENT -->
<div class="main">
  <!-- Standalone Heading -->
<div style="margin:80px auto; max-width:900000px; background:#1D1170; padding:20px; border-radius:8px; box-shadow:0 0 8px rgba(0,0,0,0.15);">
  <h2 class="text-center" style="color:#2815BC
201093; font-weight:bold;">
    🏢 HQ/Admin Dashboard
  </h2>
</div>

  <!-- KPI Cards -->
  <div class="row text-center">
    <!-- Reports -->
    <div class="col-md-3">
      <div class="panel panel-info">
        <div class="panel-heading">Reports</div>
        <div class="panel-body">
          <h3><?php echo $reportCount; ?></h3>
          <p>Total Reports</p>
          <a href="../report/create_report.php" class="btn btn-warning" style="margin:10px; display:block; color:#fff; background:#D92A23;">
    <i class="fa fa-user-shield"></i> File Police Report
  </a>
   <a href="../report/view_reports.php" class="btn btn-warning" style="margin:10px; display:block; color:#fff; background: #112D70;">
    <i class="fa fa-user-shield"></i> View Reports
  </a>
        </div>
      </div>
    </div>
    <!-- Police -->
    <div class="col-md-3">
      <div class="panel panel-success">
        <div class="panel-heading">Police Officers</div>
        <div class="panel-body">
          <h3><?php echo $officerCount; ?></h3>
          <p>Registered Police</p>
          <a href="../regestration/add_police.php" class="btn btn-warning" style="margin:10px; display:block; color:#fff;">
    <i class="fa fa-user-shield"></i> Add Police Officer
  </a>
   <a href="../regestration/list_officers.php" class="btn btn-warning" style="margin:10px; display:block; color:#fff; background: #112D70;">
    <i class="fa fa-user-shield"></i> View Regestered Officers
  </a>
        </div>
      </div>
    </div>
    <!-- Incharge -->
    <div class="col-md-3">
      <div class="panel panel-warning">
        <div class="panel-heading">Incharge Officers</div>
        <div class="panel-body">
          <h3><?php echo $inchargeCount; ?></h3>
          <p>Registered Incharge</p>
 <a href="../regestration/manage_incharge.php" class="btn btn-warning" style="margin:10px; display:block; color:#fff;">
    <i class="fa fa-user-shield"></i> Add Incharge Officer
  </a>
  <a href="../regestration/list_incharge.php" class="btn btn-warning" style="margin:10px; display:block; color:#fff; background: #112D70;">
    <i class="fa fa-user-shield"></i> View Regestered Officers
  </a>
        </div>
      </div>
    </div>
   
    <!-- Admin -->
    <div class="col-md-3">
      <div class="panel panel-danger">
        <div class="panel-heading">Admin Accounts</div>
        <div class="panel-body">
          <h3>5</h3>
          <p>HQ/Admin Users</p>
           <a href="../report/" class="btn btn-warning" style="margin:10px; display:block; color:#fff; background:#D92A23;">
    <i class="fa fa-user-shield"></i>   Admin Info
  </a>
   <a href="../report/view_reports.php" class="btn btn-warning" style="margin:10px; display:block; color:#fff; background: #112D70;">
    <i class="fa fa-user-shield"></i> View Admin Users
  </a>
      
        </div>
      </div>
    </div>
  </div>
 <br>
  <br>
    <br>
  <br>
  <!-- Charts (moved below Management Panels) -->
  <div class="row">
    <div class="col-md-6">
      <div class="panel panel-primary">
        <div class="panel-heading">Crime Statistics</div>
        <div class="panel-body" style="height:250px;">
          <canvas id="crimeChart"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="panel panel-success">
        <div class="panel-heading">Reports Trend</div>
        <div class="panel-body" style="height:250px;">
          <canvas id="reportsChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Workload + Activity -->
  <div class="row">
    <div class="col-md-6">
      <div class="panel panel-info">
        <div class="panel-heading">Officer Workload</div>
        <div class="panel-body" style="height:250px;">
          <canvas id="workloadChart"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="panel panel-warning">
        <div class="panel-heading">Recent Activity</div>
        <div class="panel-body">
          <ul>
            <li>New report filed</li>
            <li>Officer account updated</li>
            <li>System alert issued</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  // Crime Statistics (Bar Chart)
  var crimeChart = new Chart(document.getElementById('crimeChart'), {
    type: 'bar',
    data: {
      labels: ['Station A','Station B','Station C'],
      datasets: [{
        label: 'Cases',
        data: [12,19,7],
        backgroundColor: '#ffd700'
      }]
    }
  });

  // Reports Trend (Line Chart)
  var reportsChart = new Chart(document.getElementById('reportsChart'), {
    type: 'line',
    data: {
      labels: ['Jan','Feb','Mar','Apr'],
      datasets: [{
        label: 'Reports',
        data: [5,10,8,15],
        borderColor: '#08305a',
        fill: false
      }]
    }
  });

  // Officer Workload (Donut Chart)
  var workloadChart = new Chart(document.getElementById('workloadChart'), {
    type: 'doughnut',
    data: {
      labels: ['Police','Incharge','Admin'],
      datasets: [{
        data: [
          <?php echo $officerCount; ?>,
          <?php echo $inchargeCount; ?>,
          5 // replace with dynamic admin count if needed
        ],
        backgroundColor: [
          '#28a745', // Police (green)
          '#ffc107', // Incharge (yellow)
          '#dc3545'  // Admin (red)
        ]
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,   // allows resizing
      plugins: {
        legend: {
          position: 'bottom',
          labels: { color: '#fff' }
        }
      }
    }
  });
<!-- Leaflet Map Script -->

  // Initialize map centered on Papua New Guinea
  var map = L.map('crimeMap').setView([-6.315, 143.955], 6);

  // Add OpenStreetMap tiles
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);

  // Example crime markers
  L.marker([-9.4438, 147.1803]).addTo(map)
    .bindPopup('Port Moresby: Theft Reported');
  L.marker([-5.8268, 144.9530]).addTo(map)
    .bindPopup('Mount Hagen: Assault Case');
  L.marker([-6.2167, 155.5667]).addTo(map)
    .bindPopup('Bougainville: Vandalism Report');
</script>
<script>
document.getElementById("logoutBtn").addEventListener("click", function() {
  let confirmLogout = confirm("Are you sure you want to log out?");
  
  if (confirmLogout) {
    // Show search bar loading
    document.getElementById("loadingBar").style.display = "block";
    let progress = document.getElementById("progress");
    let width = 0;
    
    let interval = setInterval(function() {
      if (width >= 100) {
        clearInterval(interval);
        // Redirect after loading
        document.getElementById("logoutForm").submit();
      } else {
        width += 5;
        progress.style.width = width + "%";
      }
    }, 175); // ~3.5 seconds total
  }
});
</script>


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
</html>
