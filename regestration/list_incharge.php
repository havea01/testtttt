<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: HQlogin.php");
    exit;
}

include __DIR__ . '/../db_connect.php';

// Fetch all registered incharge officers
$sql = "SELECT incharge_id, full_name, position, station, province, district, email, phone, rank, status 
        FROM incharge_users ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Registered Incharge Officers</title>
   <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables CSS/JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Buttons extension -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<!-- File export dependencies -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
  <style>
    .results-box {
  margin: 40px auto;
  max-width: 95%;
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

#registered-incharge {
  text-align: center;
  margin-bottom: 20px;
  color: #333;
  font-weight: 600;
}

.results-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
  text-align: center;
}

.results-table th,
.results-table td {
  border: 1px solid #ddd;
  padding: 10px 12px;
}

.results-table th {
  background-color: #4682b4; /* steel blue header */
  color: #fff;
  font-weight: 600;
}

.results-table tr:nth-child(even) {
  background-color: #f9f9f9; /* zebra striping */
}

.results-table tr:hover {
  background-color: #eef6ff; /* light hover highlight */
}

/* Action links styled as buttons */
.results-table td a {
  display: inline-block;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 13px;
  font-weight: 500;
  text-decoration: none;
}

.results-table td a[href*="edit"] {
  background-color: #4682b4;
  color: #fff;
}

.results-table td a[href*="edit"]:hover {
  background-color: #315f7d;
}

.results-table td a[href*="delete"] {
  background-color: #b22222;
  color: #fff;
}

.results-table td a[href*="delete"]:hover {
  background-color: #7a1616;
}

  </style>

</head>
<body>
  <div class="results-box">
    <table class="results-table">
      <thead>
        <h2 id="registered-incharge" style="margin-top:40px;">Registered Incharge Officers</h2>
<!-- table output goes here -->

        <tr>
          <th>ID</th>
          <th>Full Name</th>
          <th>Position</th>
          <th>Station</th>
          <th>Province</th>
          <th>District</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Rank</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row['incharge_id']); ?></td>
            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
            <td><?php echo htmlspecialchars($row['position']); ?></td>
            <td><?php echo htmlspecialchars($row['station']); ?></td>
            <td><?php echo htmlspecialchars($row['province']); ?></td>
            <td><?php echo htmlspecialchars($row['district']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['rank']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
            <td>
              <a href="edit_incharge.php?id=<?php echo urlencode($row['incharge_id']); ?>" style="color:blue;">Edit</a> |
              <a href="delete_incharge.php?id=<?php echo urlencode($row['incharge_id']); ?>" style="color:red;" onclick="return confirm('Delete this officer?');">Delete</a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <script>
$(document).ready(function() {
    $('.results-table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'print',
            'excelHtml5',
            'pdfHtml5',
            'csvHtml5'
        ]
    });
});
</script>
</body>
</html>
