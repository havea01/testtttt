<?php
session_start();
include __DIR__ . '/../db_connect.php'; 

// Allow only police or incharge roles
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['police','incharge'])) {
    header("Location: ../officelogin/policelogin.php");
    exit();
}

$success_ob = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ob_no = "OB-" . date("dmY-His");

    $case_title    = $_POST['case_title'];
    $incident_date = $_POST['incident_date'];
    $station       = $_POST['station'];
    $details       = $_POST['details'];
    $action_taken  = $_POST['action_taken'];
    $officer       = $_POST['officer'];
    $officer_id    = $_SESSION['user'];

    // Handle signature upload securely
    $target_dir = __DIR__ . "/../uploads/signatures/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = basename($_FILES["signature"]["name"]);
    $file_tmp  = $_FILES["signature"]["tmp_name"];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed_ext = ["jpg", "jpeg", "png", "gif"];
    $new_name    = uniqid("sig_", true) . "." . $file_ext;
    $target_file = $target_dir . $new_name;

    if (in_array($file_ext, $allowed_ext) && move_uploaded_file($file_tmp, $target_file)) {
        $stmt = $conn->prepare("INSERT INTO case_reports 
            (ob_no, case_title, incident_date, station, details, action_taken, officer_name, signature_file, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssssssss", 
                $ob_no, 
                $case_title, 
                $incident_date, 
                $station, 
                $details, 
                $action_taken, 
                $officer, 
                $new_name, 
                $officer_id
            );
            if ($stmt->execute()) {
                $success_ob = $ob_no; // store OB number for modal
            } else {
                echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
            }
            $stmt->close();
        } else {
            echo "<p style='color:red;'>Prepare failed: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:red;'>Error uploading signature file. Only JPG, JPEG, PNG, GIF allowed.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Create Report / Occurrence Book (OB)</title>
  <link rel="stylesheet" href="../asserts/css/reportstyle.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
</head>
<body style="background:#08305a; color:#fff; font-family:Arial, sans-serif;">

<!-- Logo strip -->
<div class="logo-strip" style="display:flex; justify-content:center; gap:40px; margin:20px 0;">
  <div class="logo-item" style="text-align:center;">
    <img src="../asserts/images/bg2.png" alt="PNG Flag" style="width:100px;">
    <p>Papua New Guinea</p>
  </div>
  <div class="logo-item" style="text-align:center;">
    <img src="../asserts/images/RPNGC.jpg" alt="Police Logo" style="width:100px;">
    <p>Royal Papua New Guinea Constabulary</p>
  </div>
  <div class="logo-item" style="text-align:center;">
    <img src="../asserts/images/i.webp" alt="Government Logo" style="width:100px;">
    <p>Government of Papua New Guinea</p>
  </div>
  <div class="logo-item" style="text-align:center;">
    <img src="../asserts/images/dprts_logo.png" alt="DPRTS Logo" style="width:100px;">
    <p>Digital Police Report Tracking System (DPRTS)</p>
  </div>
</div>

<!-- Title -->
<h2 style="color:red; text-align:center;">Create New Case Report / Occurrence Book (OB)</h2>

<!-- Report Form -->
<form method="POST" class="report-form" enctype="multipart/form-data" style="max-width:800px; margin:auto; background:#0b3d6d; padding:20px; border-radius:8px;">
  
 <div class="form-row" style="display:flex; gap:20px; margin-bottom:15px;">
  <div class="form-group" style="flex:1;">
    <label>Case Title:</label>
    <select name="case_title" class="form-control" required>
      <option value="">-- Select Crime --</option>
      <?php
        $crime_query = $conn->query("SELECT crime_name FROM crimes ORDER BY crime_name ASC");
        if ($crime_query && $crime_query->num_rows > 0) {
            while ($crime = $crime_query->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($crime['crime_name']) . "'>" 
                     . htmlspecialchars($crime['crime_name']) . "</option>";
            }
        } else {
            echo "<option value=''>No crimes available</option>";
        }
      ?>
    </select>
  </div>
  <div class="form-group" style="flex:1;">
    <label>Incident Date:</label>
    <input type="date" name="incident_date" class="form-control" required>
  </div>
</div>

<div class="form-row" style="display:flex; gap:20px; margin-bottom:15px;">
  <div class="form-group" style="flex:1;">
    <label>Station:</label>
    <input type="text" name="station" class="form-control" required>
  </div>
  <div class="form-group" style="flex:1;">
    <label>Details:</label>
    <textarea name="details" rows="3" class="form-control" required></textarea>
  </div>
</div>

<div class="form-row" style="display:flex; gap:20px; margin-bottom:15px;">
  <div class="form-group" style="flex:1;">
    <label>Action Taken:</label>
    <textarea name="action_taken" rows="3" class="form-control" required></textarea>
  </div>
  <div class="form-group" style="flex:1;">
    <label>Officer's Name:</label>
    <input type="text" name="officer" class="form-control" required>
  </div>
</div>

<div class="form-row" style="margin-bottom:15px;">
  <div class="form-group" style="flex:1;">
    <label>Signature (Upload File):</label>
    <input type="file" name="signature" accept="image/*" class="form-control" required>
  </div>
</div>

<div style="margin-top:20px; text-align:center;">
  <button type="submit" class="btn btn-danger">Submit Report</button>
</div>
</form>

<!-- View Reports Button -->
<div style="margin:20px; text-align:center;">
  <a href="view_reports.php" class="btn btn-success">View Reports</a>
</div>

<!-- Success Modal -->
<div id="successModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content" style="text-align:center; padding:20px;">
      <h4 style="color:green;">Report Submitted Successfully!</h4>
      <p>Your OB Number is:</p>
      <h3 id="obNumber" style="color:red; font-weight:bold;"></h3>
      <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
    </div>
  </div>
</div>

<?php if ($success_ob): ?>
<script>
  $(document).ready(function(){
    $('#obNumber').text("<?php echo $success_ob; ?>");
    $('#successModal').modal('show');
  });
</script>
<?php endif; ?>

</body>
</html>
