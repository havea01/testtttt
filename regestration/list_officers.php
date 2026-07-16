<?php
session_start();
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ["admin", "incharge"])) {
    header("Location: list_officers.php");
    exit();


}
include __DIR__ . '/../db_connect.php';

$result = $conn->query("SELECT id, full_name, Badge_Number, police_id, station, province, district, email, phone, rank, force_reset 
                        FROM Police_users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Registered Officers</title>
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
    /* Results container */
.results-box {
  margin: 40px auto;
  max-width: 95%;
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.15);
  overflow-x: auto; /* ✅ makes table scrollable on mobile */
}

/* Heading */
#registered-incharge,
h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #333;
  font-weight: 600;
}

/* Table styling */
.results-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
  text-align: center;
  min-width: 900px; /* ✅ ensures columns don’t squish */
}

.results-table th,
.results-table td {
  border: 1px solid #ddd;
  padding: 10px 12px;
  word-wrap: break-word;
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
  margin: 2px;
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

/* ✅ Responsive tweaks */
@media (max-width: 768px) {
  .results-table {
    font-size: 12px;
  }
  .results-table th, .results-table td {
    padding: 8px;
  }
}

  </style>
</head>
<body>
  <h2>Registered Police Officers</h2>
  <table class="results-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Badge Number</th>
        <th>Police IID</th>
        <th>Station</th>
        <th>Province</th>
        <th>District</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Rank</th>
        <th>Force Reset</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
            <td><?php echo htmlspecialchars($row['Badge_Number']); ?></td>
            <td><?php echo htmlspecialchars($row['police_id']); ?></td>
            <td><?php echo htmlspecialchars($row['station']); ?></td>
            <td><?php echo htmlspecialchars($row['province']); ?></td>
            <td><?php echo htmlspecialchars($row['district']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['rank']); ?></td>
            <td><?php echo $row['force_reset'] ? "Yes" : "No"; ?></td>
            <td>
              <a href="edit_officer.php?id=<?php echo urlencode($row['id']); ?>">Edit</a> |
              <a href="delete_officer.php?id=<?php echo urlencode($row['id']); ?>" onclick="return confirm('Delete this officer?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="12" style="text-align:center;">No officers registered yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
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
