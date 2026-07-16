<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: HQlogin.php");
    exit;
}

include __DIR__ . '/../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ob_no = "OB-" . date("dmY-His");

    $case_title   = $_POST['case_title'];
    $incident_date= $_POST['incident_date'];
    $Station      = $_POST['Station'];
    $details      = $_POST['details'];
    $action_taken = $_POST['action_taken'];
    $officer      = $_POST['officer'];
    $officer_id   = $_SESSION['user'];

    // Handle signature upload securely
    $target_dir = __DIR__ . "/../uploads/signatures/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = basename($_FILES["signature"]["name"]);
    $file_tmp  = $_FILES["signature"]["tmp_name"];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed_ext = ["jpg", "jpeg", "png", "gif"];
    $new_name = uniqid("sig_", true) . "." . $file_ext;
    $target_file = $target_dir . $new_name;

    if (in_array($file_ext, $allowed_ext) && move_uploaded_file($file_tmp, $target_file)) {
        // Insert into case_reports table
        $stmt = $conn->prepare("INSERT INTO case_reports 
            (ob_no, case_title, incident_date, station, details, action_taken, officer_name, signature_file, created_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", 
            $ob_no, 
            $case_title, 
            $incident_date, 
            $Station, 
            $details, 
            $action_taken, 
            $officer, 
            $new_name, 
            $officer_id
        );

        if ($stmt->execute()) {
            echo "<p style='color:green;'>Report created successfully! OB Number: $ob_no</p>";
        } else {
            echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
        }
        $stmt->close();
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
  <title>HQ/Admin Dashboard</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
</head>
<body style="background:#08305a; color:#fff;">

  <!-- RPNGC Logo -->
  <div class="logo-container">
    <img src="../asserts/images/RPNGC.jpg" alt="RPNGC Logo">
  </div>

  <h2 style="color:red; text-align:center;">Create New Case Report / Occurrence Book (OB)</h2>
<form method="POST" class="report-form" enctype="multipart/form-data">

  <div class="form-row">
    <div class="form-group">
      <label>Case Title:</label>
      <input type="text" name="case_title" required>
    </div>
    <div class="form-group">
      <label>Incident Date:</label>
      <input type="date" name="incident_date" required>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group">
      <label>Station:</label>
      <input type="text" name="Station" required>
    </div>
    <div class="form-group">
      <label>Details:</label>
      <textarea name="details" rows="3" required></textarea>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group">
      <label>Action Taken:</label>
      <textarea name="action_taken" rows="3" required></textarea>
    </div>
    <div class="form-group">
      <label>Officer's Name:</label>
      <input type="text" name="officer" required>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group">
      <label>Signature (Upload File):</label>
      <input type="file" name="signature" accept="image/*" required>
    </div>
  </div>
  <form method="POST" class="report-form" enctype="multipart/form-data">

  <!-- your form fields here -->

  <div style="margin-top:20px; text-align:center;">
    <button type="submit" class="btn btn-danger" style="padding:10px 20px; font-size:16px;">
      Submit Report
    </button>
  </div>
  <br>
  <br>

<!-- View Reports button (outside the form) -->
<div style="margin-bottom:20px; text-align:center;">
  <a href="../report/view_reports.php" class="btn btn-success" style="padding:10px 20px; font-size:16px;">
    View Reports
  </a>
</div>
</form>
<!-- Report Form -->



  <!-- ======= FOOTER ======= -->
<footer style="
    background: rgba(0,0,0,0.85);
    color: #fff;
    padding: 40px 0;
    margin-top: 500px;
">
  <div class="container">
    <div class="row">

      <!-- ABOUT / ADDRESS -->
      <div class="col-md-4 col-sm-12">
        <h4 style="color:#ffd700;">RPNGC Head Office</h4>
        <p>
          Royal Papua New Guinea Constabulary<br>
          Police Headquarters, Konedobu<br>
          Port Moresby, NCD<br>
          Papua New Guinea
        </p>
      </div>

      <!-- TERMS & LINKS -->
      <div class="col-md-4 col-sm-12">
        <h4 style="color:#ffd700;">Legal</h4>
        <ul style="list-style:none; padding-left:0; line-height:1.8;">
          <li><a href="../legal/terms.php" style="color:#fff;">Terms & Conditions</a></li>
          <li><a href="../legal/privacy.php" style="color:#fff;">Privacy Policy</a></li>
          <li><a href="#" style="color:#fff;">Data Protection Notice</a></li>
          <li><a href="#" style="color:#fff;">User Responsibilities</a></li>
        </ul>
      </div>

      <!-- SOCIAL MEDIA -->
      <div class="col-md-4 col-sm-12">
        <h4 style="color:#ffd700;">Connect With Us</h4>
        <p>
          <a href="https://www.facebook.com/NationalPoliceHeadquarters" style="color:#fff; margin-right:15px; font-size:22px;">
            <i class="fa fa-facebook"></i>
          </a>
          <a href="#" style="color:#fff; margin-right:15px; font-size:22px;">
            <i class="fa fa-twitter"></i>
          </a>
          <a href="#" style="color:#fff; margin-right:15px; font-size:22px;">
            <i class="fa fa-instagram"></i>
          </a>
          <a href="www.youtube.com/@RoyalPNGConstabulary" style="color:#fff; margin-right:15px; font-size:22px;">
            <i class="fa fa-youtube"></i>
          </a>
        </p>
      </div>

    </div>

    <hr style="border-color:#666;">

    <div class="text-center">
© 2026 Royal Papua New Guinea Constabulary — All Rights Reserved.
      </p>
      <p style="margin:0; font-size:12px;">
        Developed for the Digital Police Reporting & Tracking System (DPRTS)
      </p>
    </div>

  </div>
</footer>
<!-- ======= END FOOTER ======= -->
</body>
</html>
