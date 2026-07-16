<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - RPNGC ReportTrack</title>
  <link rel="stylesheet" href="dashboard.css">
  <style type="text/css">
    body {
  margin: 0;
  font-family: Arial, sans-serif;
  display: flex;
}

.sidebar {
  width: 220px;
  background: #002b5c;
  color: #fff;
  padding: 20px;
  height: 100vh;
}

.sidebar h2 {
  margin-top: 0;
}

.sidebar ul {
  list-style: none;
  padding: 0;
}

.sidebar ul li {
  margin: 15px 0;
}

.sidebar ul li a {
  color: #fff;
  text-decoration: none;
}

.user-info {
  margin-top: 30px;
  font-size: 14px;
}

.main {
  flex: 1;
  padding: 20px;
}

.stats {
  display: flex;
  gap: 15px;
  margin-bottom: 20px;
}

.card {
  background: #f4f4f4;
  padding: 15px;
  border-radius: 6px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.card.critical {
  background: #ffcccc;
}

.file-report {
  background: #007bff;
  color: #fff;
  padding: 10px 15px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  margin-bottom: 20px;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 30px;
}

table th, table td {
  border: 1px solid #ddd;
  padding: 8px;
}

table th {
  background: #f4f4f4;
}

  </style>
</head>
<body>
  <div class="sidebar">
    <h2>RPNGC</h2>
    <ul>
      <li><a href="#">Dashboard</a></li>
      <li><a href="#">File Report</a></li>
      <li><a href="#">Track Report</a></li>
      <li><a href="#">Settings</a></li>
    </ul>
    <div class="user-info">
      <p><?php echo $_SESSION['user']; ?></p>
      <p><?php echo $_SESSION['user']; ?>@gmail.com</p>
    </div>
  </div>

  <div class="main">
    <h1>Dashboard — Royal Papua New Guinea Constabulary</h1>
    <div class="stats">
      <div class="card">Total Reports: 6</div>
      <div class="card">New: 1</div>
      <div class="card">Active: 4</div>
      <div class="card">Resolved: 1</div>
      <div class="card critical">Critical: 2</div>
    </div>

    <button class="file-report">File New Report</button>

    <h2>Recent Reports</h2>
    <table>
      <tr>
        <th>ID</th><th>Title</th><th>Status</th><th>Location</th><th>Date</th>
      </tr>
      <tr>
        <td>RPNGC-250315-AB1C2</td>
        <td>Stolen vehicle at Gordons Market</td>
        <td>Investigating, High</td>
        <td>Gordons Market, Erima, NCD</td>
        <td>Mar 15, 2026</td>
      </tr>
      <tr>
        <td>RPNGC-250318-XY324</td>
        <td>Assault at Lae Main Market</td>
        <td>Submitted, High</td>
        <td>Lae Main Market, Morobe</td>
        <td>Mar 18, 2026</td>
      </tr>
      <tr>
        <td>RPNGC-250310-DESF6</td>
        <td>Mobile money fraud – K5,000 lost</td>
        <td>Under Review, Medium</td>
        <td>Waigani, NCD</td>
        <td>Mar 10, 2026</td>
      </tr>
      <tr>
        <td>RPNGC-250320-GH718</td>
        <td>Report (Critical)</td>
        <td>Investigating, Critical</td>
        <td>—</td>
        <td>Mar 20, 2026</td>
      </tr>
    </table>

    <h2>Reports by Province</h2>
    <div class="chart">
      <!-- Placeholder for chart (use Chart.js or similar) -->
      <p>[Bar chart here]</p>
    </div>
  </div>
</body>
</html>
