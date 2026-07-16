<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: HQlogin.php");
    exit;
}

include __DIR__ . '/../db_connect.php';

$results = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $keyword = $_POST['keyword'];
    $stmt = $conn->prepare("SELECT * FROM reports 
        WHERE ob_no LIKE ? 
        OR case_title LIKE ? 
        OR location LIKE ? 
        OR details LIKE ?");
    $like = "%$keyword%";
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head><title>Search Report</title>
<link rel="stylesheet" href="../asserts/css/reportstyle.css">
</head>
<body style="background:#08305a; color:#fff;">
<h2>Search Case Reports</h2>
<form method="POST">
  <label>Enter Your OB Number or keywords:</label><br>
  <input type="text" name="keyword" required><br><br>
  <button type="submit">Search</button>
</form>

<?php if (!empty($results) && $results->num_rows > 0): ?>
  <h3>Results:</h3>
  <table border="1" cellpadding="8" style="background:#0a1a3a; color:#fff;">
    <tr>
      <th>ID</th><th>OB No</th><th>Case Title</th><th>Date</th><th>Location</th><th>Details</th><th>Created By</th>
    </tr>
    <?php while($row = $results->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['ob_no']; ?></td>
        <td><?php echo $row['case_title']; ?></td>
        <td><?php echo $row['incident_date']; ?></td>
        <td><?php echo $row['location']; ?></td>
        <td><?php echo $row['details']; ?></td>
        <td><?php echo $row['created_by']; ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php endif; ?>

</body>
</html>
