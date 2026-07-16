<?php
session_start();
include __DIR__ . '/../db_connect.php'; 

// Allow only admin or police roles
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ["admin", "police"])) {
    header("Location: view_reports.php");
    exit();
}

$search_ob = "";
$search_case = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Search by OB Number
    if (!empty($_POST['ob_no'])) {
        $search_ob = trim($_POST['ob_no']);
        $stmt = $conn->prepare("SELECT * FROM case_reports WHERE ob_no = ?");
        $stmt->bind_param("s", $search_ob);
        $stmt->execute();
        $result = $stmt->get_result();
    }
    // Filter by Case Title (crime type)
    elseif (!empty($_POST['case_title'])) {
        $search_case = trim($_POST['case_title']);
        $stmt = $conn->prepare("SELECT report_id, ob_no, case_title, incident_date, station, officer_name 
                                FROM case_reports WHERE case_title = ? ORDER BY created_at DESC");
        $stmt->bind_param("s", $search_case);
        $stmt->execute();
        $result = $stmt->get_result();
    }
} else {
    $result = $conn->query("SELECT report_id, ob_no, case_title, incident_date, station, officer_name 
                            FROM case_reports ORDER BY created_at DESC");
}

// If a specific report ID is requested
if (isset($_GET['id'])) {
    $report_id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM case_reports WHERE report_id=$report_id");
    $report = $res->fetch_assoc();

    if (!$report) {
        echo "<p style='color:red;'>Report not found.</p>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Reports</title>
  <link rel="stylesheet" href="../asserts/css/reportstyle1.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <style>
/* Hide everything except the print-area when printing */
@media print {
  body * {
    visibility: hidden;
  }
  .print-area, .print-area * {
    visibility: visible;
  }
  .print-area {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
  }
  .no-print {
    display: none !important;
  }
}
</style>

</head>
<body style="background:#08305a; color:#fff;">

<h2 style="text-align:center; color:#ffd700;">Case Reports</h2>

<?php if (isset($report)) { ?>
    <!-- Single Report View -->
    <div class="container print-area" style="background:#fff; color:#000; padding:20px; border-radius:8px; margin-bottom:20px;">
        <h3>Report Details (OB: <?php echo htmlspecialchars($report['ob_no']); ?>)</h3>
        <p><strong>Case Title:</strong> <?php echo htmlspecialchars($report['case_title']); ?></p>
        <p><strong>Incident Date:</strong> <?php echo htmlspecialchars($report['incident_date']); ?></p>
        <p><strong>Station:</strong> <?php echo htmlspecialchars($report['station']); ?></p>
        <p><strong>Details:</strong> <?php echo nl2br(htmlspecialchars($report['details'])); ?></p>
        <p><strong>Action Taken:</strong> <?php echo nl2br(htmlspecialchars($report['action_taken'])); ?></p>
        <p><strong>Officer's Name:</strong> <?php echo htmlspecialchars($report['officer_name']); ?></p>
        <p><strong>Created By:</strong> <?php echo htmlspecialchars($report['created_by']); ?></p>
        <p><strong>Created At:</strong> <?php echo htmlspecialchars($report['created_at']); ?></p>
        <?php if (!empty($report['signature_file'])) { ?>
            <p><strong>Signature:</strong><br>
            <img src="../uploads/signatures/<?php echo htmlspecialchars($report['signature_file']); ?>" 
                 alt="Signature" 
                 style="max-width:150px; max-height:80px; object-fit:contain; border:1px solid #ccc; padding:5px;">
            </p>
        <?php } ?>
        
        <!-- CRUD Buttons -->
        <a href="edit_report.php?id=<?php echo $report['report_id']; ?>" class="btn btn-warning no-print">Edit</a>
        <a href="delete_report.php?id=<?php echo $report['report_id']; ?>" class="btn btn-danger no-print" onclick="return confirm('Are you sure you want to delete this report?');">Delete</a>
        <a href="update_report.php?id=<?php echo $report['report_id']; ?>" class="btn btn-success no-print">Update</a>
        <a href="view_reports.php" class="btn btn-primary no-print">Back to All Reports</a>
        <button onclick="window.print()" class="btn btn-default no-print">Print / Save as PDF</button>
    </div>
<?php } ?>

<!-- Search & Filter -->
<div class="container" style="margin-bottom:20px; text-align:center;">
    <form method="POST" class="form-inline" style="margin-bottom:10px;">
        <div class="form-group">
            <label for="ob_no" style="color:#fff;">Search by OB Number:</label>
            <input type="text" name="ob_no" id="ob_no" class="form-control" placeholder="Enter OB Number">
        </div>
        <button type="submit" class="btn btn-success">Search</button>
    </form>

    <form method="POST" class="form-inline">
        <div class="form-group">
            <label for="case_title" style="color:#fff;">Filter by Crime Type:</label>
            <select name="case_title" id="case_title" class="form-control">
                <option value="">-- Select Crime --</option>
                <?php
                $crime_query = $conn->query("SELECT DISTINCT case_title FROM case_reports ORDER BY case_title ASC");
                while ($crime = $crime_query->fetch_assoc()) {
                    echo "<option value='" . htmlspecialchars($crime['case_title']) . "'>" . htmlspecialchars($crime['case_title']) . "</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-info">Filter</button>
    </form>
</div>

<!-- All Reports List -->
<div class="container">
    <table class="table table-bordered table-striped" style="background:#fff; color:#000;">
        <thead>
            <tr>
                <th>OB No</th>
                <th>Case Title</th>
                <th>Incident Date</th>
                <th>Station</th>
                <th>Officer</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>".htmlspecialchars($row['ob_no'])."</td>
                        <td>".htmlspecialchars($row['case_title'])."</td>
                        <td>".htmlspecialchars($row['incident_date'])."</td>
                        <td>".htmlspecialchars($row['station'])."</td>
                        <td>".htmlspecialchars($row['officer_name'])."</td>
                        <td>
                            <a href='view_reports.php?id=".$row['report_id']."' class='btn btn-info btn-sm'>View</a>
                            <a href='edit_report.php?id=".$row['report_id']."' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='delete_report.php?id=".$row['report_id']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Delete this report?');\">Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='color:red; text-align:center;'>No reports found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
