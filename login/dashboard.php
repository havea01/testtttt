<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); // force login if not authenticated
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PNG ReportTrack Dashboard</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>RPNGC</h2>
    <ul>
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="file_report.php">File Report</a></li>
      <li><a href="track_report.php">Track Report</a></li>
      <li><a href="settings.php">Settings</a></li>
    </ul>
    <div class="profile">
      <p><?php echo $_SESSION['user_name']; ?></p>
      <p><?php echo $_SESSION['user_email']; ?></p>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h2>Dashboard</h2>
    <div class="stats">
      <div class="card">Total Reports: 6</div>
      <div class="card">New: 1</div>
      <div class="card">Active: 4</div>
      <div class="card">Resolved: 1</div>
      <div class="card">Critical: 2</div>
    </div>

    <h3>Recent Reports</h3>
    <table>
      <tr>
        <th>Case ID</th>
        <th>Description</th>
        <th>Location</th>
        <th>Status</th>
        <th>Priority</th>
        <th>Date</th>
      </tr>
      <tr>
        <td>RPNGC-258315-AB1C2</td>
        <td>Stolen vehicle at Gordons Market</td>
        <td>Gordons Market, Erima, NCD</td>
        <td>Investigating</td>
        <td>High</td>
        <td>Mar 15, 2026</td>
      </tr>
      <!-- Add more rows dynamically from DB -->
    </table>

    <div class="chart">
      <h3>Reports by Province</h3>
      <canvas id="provinceChart"></canvas>
    </div>
  </div>

  <script src="assets/js/chart.js"></script>
  <script>
    // Example chart setup
    const ctx = document.getElementById('provinceChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['NCD', 'Morobe', 'Eastern Highlands', 'East New Britain', 'Western Highlands'],
        datasets: [{
          label: 'Reports',
          data: [10, 6, 4, 3, 2],
          backgroundColor: '#0a2a5e'
        }]
      }
    });
  </script>
</body>
</html>
