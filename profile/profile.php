<?php
session_start();
include('../db_connect.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "incharge") {
    header("Location: ../officlogin/incharge_login.php");
    exit();
}

$officerName = $_SESSION['officer_name'] ?? 'Officer Name';
$officerId   = $_SESSION['incharge_id'] ?? 'INC001'; // must be Police_id from login
$station     = $_SESSION['station'] ?? 'Port Moresby HQ';
$lastLogin   = $_SESSION['last_login'] ?? date("d M Y H:i");

// Fetch officer details from DB using Police_id
$stmt = $conn->prepare("SELECT email, phone, station, Badge_Number, rank 
                        FROM police_users WHERE  Police_id= ?");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("s", $officerId);
$stmt->execute();
$result = $stmt->get_result();
$officerData = $result->fetch_assoc();
$email   = $officerData['email'] ?? 'Not set';
$phone   = $officerData['phone'] ?? 'Not set';
$station = $officerData['station'] ?? $station;
$badge   = $officerData['Badge_Number'] ?? 'Not set';
$rank    = $officerData['rank'] ?? 'Not set';
$stmt->close();

// Total cases handled (case_reports table linked by Police_id)
$caseCount = 0;
$stmt = $conn->prepare("SELECT COUNT(*) AS total_cases FROM case_reports WHERE Police_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("s", $officerId);
$stmt->execute();
$result = $stmt->get_result();
$caseCount = $result->fetch_assoc()['total_cases'] ?? 0;
$stmt->close();

// Officers registered (police_users table linked by register_by)
$officerCount = 0;
$stmt2 = $conn->prepare("SELECT COUNT(*) AS total_officers FROM police_users WHERE register_by = ?");
if (!$stmt2) {
    die("Prepare failed: " . $conn->error);
}
$stmt2->bind_param("s", $officerId);
$stmt2->execute();
$result2 = $stmt2->get_result();
$officerCount = $result2->fetch_assoc()['total_officers'] ?? 0;
$stmt2->close();
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Profile</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
</head>
<body style="background:#08305a; color:#fff;">
<div class="container" style="margin-top:40px;">
  <h2 class="text-center" style="color:#ffd700;">👮 My Profile</h2>

  <!-- Profile Photo -->
  <div class="text-center">
    <img src="../uploads/<?php echo $officerId; ?>.jpg" alt="Profile Photo" class="img-circle" height="120">
    <form action="upload_photo.php" method="post" enctype="multipart/form-data" style="margin-top:15px;">
      <input type="file" name="profile_photo" class="form-control">
      <button type="submit" class="btn btn-warning" style="margin-top:10px;">Update Photo</button>
    </form>
  </div>

  <!-- Officer Info -->
  <div class="panel panel-info" style="margin-top:30px;">
    <div class="panel-heading">Officer Information</div>
    <div class="panel-body">
      <p><b>Name:</b> <?php echo $officerName; ?></p>
      <p><b>ID:</b> <?php echo $officerId; ?></p>
      <p><b>Badge Number:</b> <?php echo $badge; ?></p>
      <p><b>Rank:</b> <?php echo $rank; ?></p>
      <p><b>Station:</b> <?php echo $station; ?></p>
      <p><b>Email:</b> <?php echo $email; ?></p>
      <p><b>Phone:</b> <?php echo $phone; ?></p>
      <p><b>Last Login:</b> <?php echo $lastLogin; ?></p>
    </div>
  </div>

  <!-- Statistics -->
  <div class="row text-center" style="margin-top:20px;">
    <div class="col-md-6">
      <div class="panel panel-success">
        <div class="panel-heading">Cases Handled</div>
        <div class="panel-body">
          <h3><?php echo $caseCount; ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="panel panel-warning">
        <div class="panel-heading">Officers Registered</div>
        <div class="panel-body">
          <h3><?php echo $officerCount; ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Profile -->
  <div class="panel panel-primary" style="margin-top:30px;">
    <div class="panel-heading">Edit Profile</div>
    <div class="panel-body">
      <form action="update_profile.php" method="post">
        <div class="form-group">
          <label>Email:</label>
          <input type="email" name="email" class="form-control" value="<?php echo $email; ?>">
        </div>
        <div class="form-group">
          <label>Phone:</label>
          <input type="text" name="phone" class="form-control" value="<?php echo $phone; ?>">
        </div>
        <div class="form-group">
          <label>Station:</label>
          <input type="text" name="station" class="form-control" value="<?php echo $station; ?>">
          <!-- Change Password -->
<div class="form-group">
  <label>New Password:</label>
  <input type="password" name="new_password" class="form-control" placeholder="Enter new password">
</div>
<div class="form-group">
  <label>Confirm Password:</label>
  <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password">
</div>

        </div>
        <button type="submit" class="btn btn-success">Save Changes</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
