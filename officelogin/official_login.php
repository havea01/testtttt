<?php
// Start session once at the top
session_start();
?>
<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "tril";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Official Login | RPNGC DPRTS Portal</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700" rel="stylesheet">
</head>
 <style>
    body {
      background-image: url("../asserts/images/OIP3.jpg");
      background-position: center;
      background-size: cover;
      background-repeat: no-repeat;
      font-family: "Lato", sans-serif;
      color: #fff;
      margin: 0;
      padding: 0;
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

    /* ===== NAVBAR ===== */
    .navbar {
      background-color: #08305a;
      border: none;
      margin-bottom: 0;
    }

    .navbar a {
      color: #fff !important;
      font-weight: 600;
    }

    .navbar a:hover {
      color: #ffd700 !important;
    }

    .navbar-nav .dropdown-menu {
      background-color: #08305a;
      border: none;
    }

    .navbar-nav .dropdown-menu > li > a {
      color: #fff;
      padding: 10px 20px;
    }

    .navbar-nav .dropdown-menu > li > a:hover {
      background-color: #0a1a3a;
      color: #ffd700;
    }

    /* ===== MAIN CONTENT ===== */
    .container {
      margin-top: 100px;
    }

    .info-box {
      background: rgba(0,0,0,0.75);
      padding: 45px;
      border-radius: 20px;
      color: #fff;
      line-height: 1.6;
    }

    .info-box h3 {
      color: #ffd700;
      font-weight: 700;
    }

    .login-panel {
      background: rgba(255,255,255,0.95);
      color: #000;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      text-align: left;
    }

    .login-panel h3 {
      color: #002b5c;
      font-weight: 700;
      margin-bottom: 25px;
    }

    .btn-primary {
      background-color: #002b5c;
      border: none;
    }

    .btn-primary:hover {
      background-color: #ffd700;
      color: #002b5c;
    }

    footer {
      background: rgba(0,0,0,0.85);
      color: #fff;
      padding: 30px 0;
      font-size: 14px;
      margin-top: 50px;
    }

    footer h4 {
      color: #ffd700;
    }

    footer a:hover {
      color: #ffd700;
    }
    /* ===== LOGIN PANEL LOGO ===== */
.login-panel {
  background: rgba(255,255,255,0.95);
  color: #000;
  padding: 40px;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0,0,0,0.3);
  text-align: center; /* centers everything inside */
}

.login-panel img {
  display: block;
  margin: 0 auto 20px;   /* centers logo and adds spacing below */
  height: 80px;          /* controls logo size */
  width: auto;           /* keeps aspect ratio */
}

.login-panel h3 {
  font-weight: 700;
  color: #002b5c;
  margin-bottom: 25px;
}


    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .header-row {
        flex-direction: column;
        text-align: center;
      }
      .header-info {
        text-align: center;
        margin-right: 0;
      }
      .container {
        margin-top: 60px;
      }
    }
  </style>
<body>
  <!-- ===== HEADER STRIP ===== -->
  <div class="header-strip">
    <div class="row header-row">
      <div class="col-md-3 text-center">
        <img src="../asserts/images/DPRTS_LOGO.PNG" alt="RPNGC Crest" height="60">
        <div class="header-title">Digital Police Report Tracking System (DPRTS)</div>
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

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-default">
    <div class="container">
      <div class="navbar-header">
        <a class="navbar-brand" href="../home.php"><b>DPRTS Portal</b></a>
      </div>
      <div id="navbar" class="collapse navbar-collapse">
        <ul class="nav navbar-nav">
          <li class="active"><a href="official_login.php">Official Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ===== MAIN CONTENT ===== -->
  <div class="container">
    <div class="row">
      <div class="col-md-7 col-sm-12">
        <div class="login-panel">
          <img src="../asserts/images/logo.png" alt="RPNGC Logo">
          <h3>Welcome to RPNGC Report Tracking System</h3>

          <form id="loginForm" method="POST">
            <div class="form-group">
              <label>User Type:</label><br>
              <label><input type="radio" name="userType" value="police"> POLICE LOGIN</label>
              <label style="margin-left:15px;"><input type="radio" name="userType" value="incharge"> INCHARGE LOGIN</label>
              <label style="margin-left:15px;"><input type="radio" name="userType" value="hq"> HQ LOGIN</label>
            </div>

            <div class="form-group">
              <input type="text" name="userId" class="form-control" placeholder="Enter RPNGC ID">
            </div>

            <div class="form-group">
              <input type="password" name="password" class="form-control" placeholder="Enter Password">
            </div>

            <button type="submit" class="btn btn-primary btn-block">LOGIN</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- ======= FOOTER ======= -->
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-4 col-sm-12">
          <h4>RPNGC Head Office</h4>
          <p>
            Royal Papua New Guinea Constabulary<br>
            Police Headquarters, Konedobu<br>
            Port Moresby, NCD<br>
            Papua New Guinea
          </p>
        </div>
        <div class="col-md-4 col-sm-12">
          <h4>Legal</h4>
          <ul style="list-style:none; padding-left:0; line-height:1.8;">
            <li><a href="../legal/terms.php" style="color:#fff;">Terms & Conditions</a></li>
            <li><a href="../legal/privacy.php" style="color:#fff;">Privacy Policy</a></li>
            <li><a href="#" style="color:#fff;">Data Protection Notice</a></li>
            <li><a href="#" style="color:#fff;">User Responsibilities</a></li>
          </ul>
        </div>
        <div class="col-md-4 col-sm-12">
          <h4>Connect With Us</h4>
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
            <a href="https://www.youtube.com/@RoyalPNGConstabulary" style="color:#fff; margin-right:15px; font-size:22px;">
              <i class="fa fa-youtube"></i>

            </a>
          </p>
        </div>

      </div>

      <hr style="border-color:#666;">

      <div class="text-center">
        © 2026 Royal Papua New Guinea Constabulary — All Rights Reserved.
        <p style="margin:0; font-size:12px;">
          Developed for the Digital Police Reporting & Tracking System (DPRTS)
        </p>
      </div>
    </div>
  </footer>

  <!-- ===== SCRIPTS ===== -->
  <script src="https://code.jquery.com/jquery-2.1.4.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>

  <!-- DATE/TIME SCRIPT -->
  <script>
    function updateDateTime() {
      const now = new Date();
      const optionsDate = { day: 'numeric', month: 'long', year: 'numeric' };
      const optionsTime = { hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true };
      const dateStr = now.toLocaleDateString('en-PG', optionsDate);
      const timeStr = now.toLocaleTimeString('en-PG', optionsTime);
      document.getElementById('datetime').textContent = `${dateStr} | ${timeStr}`;
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);
  </script>


  <!-- ===== SCRIPTS ===== -->
  <script>
    const loginForm = document.getElementById('loginForm');

    loginForm.addEventListener('submit', function(e) {
      const userType = document.querySelector('input[name="userType"]:checked');
      if (!userType) {
        e.preventDefault();
        alert("Please select a user type.");
        return;
      }

      if (userType.value === "police") {
        loginForm.action = "policelogin.php";
      } else if (userType.value === "incharge") {
        loginForm.action = "inchargelogin.php";
      } else if (userType.value === "hq") {
        loginForm.action = "HQlogin.php";
      }
    });
  </script>
</body>
</html>
