<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DPRTS Portal</title>

  <!-- Bootstrap CSS (CDN + local fallback) -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css"
        onerror="this.onerror=null;this.href='css/bootstrap.min.css';">

  <!-- Font Awesome (CDN + local fallback) -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css"
        onerror="this.onerror=null;this.href='css/font-awesome.min.css';">

  <!-- Google Fonts (online) + local fallback -->
  <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="home.css">

  <style>
    html {
  font-size: 16px; /* default is ~14–16px, bumping it up enlarges everything */
}

    body {
      font-family: 'Lato', sans-serif;
      margin: 0;
      background-size: cover;
      background-position: center;
      transition: background-image 3s ease-in-out;
    }
    

    /* ===== HEADER STRIP ===== */
    .header-strip {
      background-color: #002b5c;
      color: #fff;
      padding: 10px;
    }
  .header-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.header-left {
  display: flex;
  flex-direction: column; /* stack logo above text */
  align-items: center;
  margin-left: 180px;     /* inset from left */
}

.header-left img {
  height: 60px;
  margin-bottom: 8px;
}

.header-title {
  font-weight: 800;
  font-size: 26px;
  color: #fff;
  text-align: center;
}

.header-middle {
  flex: 1;
  display: flex;
 flex-direction: column; /* stack logo above text */
   align-items: center;
  margin-left: 180px;     /* inset from left */
}

.header-middle img {
  height: 60px;
  margin-bottom: 8px;
}
.header-right {
  flex: 1;
  display: flex;
 flex-direction: column; /* stack logo above text */
   align-items: center;
  margin-left: 130px;     /* inset from left */
}

.header-right img {
  height: 50px;
  margin-bottom: 8px;
}

.header-info {
  text-align: right;
  font-size: 14px;
  margin-right: 180px;
      /* inset from right */
}

.header-left { margin-left: 130px; }
.header-info { margin-right: 130px; }


    /* ===== NAVBAR ===== */
    .navbar {
      background-color: #004080;
      border: none;
      margin-bottom: 0;
    }
    .navbar-nav > li > a {
      color: #fff !important;
      font-weight: 500;
    }
    .navbar-nav > li > a:hover {
      background-color: #002b5c !important;
      color: #ffd700 !important;
    }
    .navbar-right .btn-warning {
      margin-top: 5px;
      font-weight: 600;
    }
    /* Show dropdown on hover */
.navbar-nav li.dropdown:hover > .dropdown-menu {
  display: block;

    /* ===== NOTICE BAR ===== */
    .notice-bar {
      background-color: #skyblue;
      color: #darkred;
      font-weight: 600;
      text-align: center;
      padding: 8px 0;
    }
    .notice-bar marquee { font-size: 10px; }
}
  

/* Container for all hero banners */
.hero-banners {
  display: flex;
  justify-content: space-between; /* distributes banners evenly */
  align-items: flex-start;        /* keeps them aligned at the top */
  padding: 60px 40px;             /* spacing around the row */
  gap: 40px;                      /* consistent spacing between banners (~5cm equivalent) */
}

/* Shared banner styles */
.hero-banner,
.hero-banner-right,
.hero-banner-cyber {
  flex: 1;                        /* equal width for all three */
  color: #ffd700;
  text-align: center;             /* consistent alignment */
  padding: 40px 20px;
  background-size: cover;
  background-position: center;
  border-radius: 6px;
}

/* Specific backgrounds */
.hero-banner {
  background-image: url('asserts/images/Report.jpg');
}
.hero-banner-right {
  background-image: url('asserts/images/Policerecuritment.png');
}
.hero-banner-cyber {
  background-image: url('asserts/images/Cybersecurity.webp');
}

/* Content styling */
.hero-banner h1,
.hero-banner-right h1,
.hero-banner-cyber h1 {
  font-weight: 900;
  font-size: 28px;
  margin-bottom: 15px;
}
.hero-banner p,
.hero-banner-right p,
.hero-banner-cyber p {
  font-size: 16px;
  margin-bottom: 12px;
}
.hero-banner .highlight,
.hero-banner-right .highlight,
.hero-banner-cyber .highlight {
  font-size: 16px;
  font-weight: 600;
  color: #ffd700;
  margin-bottom: 20px;
}
.hero-banner .btn-warning,
.hero-banner-right .btn-warning,
.hero-banner-cyber .btn-warning {
  font-weight: 600;
  padding: 10px 25px;
  font-size: 16px;
}
/* Shared highlight style */
.hero-banner,
.hero-banner-right,
.hero-banner-cyber {
  color: #ffd700;        /* gold highlight for all text */
  font-weight: 600;      /* bold for emphasis */
  text-shadow: 1px 1px 2px #000; /* optional: adds contrast */
}

/* Keep buttons consistent */
.hero-banner .btn-warning,
.hero-banner-right .btn-warning,
.hero-banner-cyber .btn-warning {
  font-weight: 700;
  padding: 10px 25px;
  font-size: 20px;
  color: #000;           /* button text stays readable */
  background-color: #white;
  border: none;
}
    /* ===== FOOTER ===== */
 
    }
    footer h4 { color: #ffd700; font-weight: 600; }
    footer a { color: #fff; }
    footer a:hover { color: #ffd700; text-decoration: underline; }
    footer hr { border-color: #666; }

     footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background:#0a2a5e;
      color:#fff;
      padding:30px 0;
      z-index: 1000;
    }
  </style>
</head>
<body>



<!-- ===== HEADER STRIP ===== -->
<div class="header-strip">
  <div class="row header-row">
    
    <!-- Left side: logo + title -->
    <div class="header-left">
      <img src="./asserts/images/DPRTS_LOGO.PNG" alt="RPNGC Crest">
      <div class="header-title">Digital Police Report Tracking System (DPRTS)</div>
    </div>

    <!-- Middle: second logo -->
    <div class="header-middle">
      <img src="./asserts/images/bg2.png" alt="RPNGC Crest">
       <div class="header-title">Papua New Guinea</div>
    </div>
    <!-- Right side: logo + title -->
     <div class="header-right">
      <img src="./asserts/images/logo.png" alt="Third Crest">
        <div class="header-title">Royal Papua New Guinea Constabulary (RPNGC)</div>
    </div>
    <!-- Right side: datetime + helpline -->
    <div class="header-info">
      <span id="datetime"></span><br>
      <strong>24/7 Helpline: 1800-123-4567</strong>
    </div>
  </div>
</div>


 <!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-default">
  <div class="container">
    <ul class="nav navbar-nav">
      <li><a href="about.php">About Us</a></li>
      
      <!-- Dropdown Service -->
      <li class="dropdown">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
          Services <span class="caret"></span>
        </a>
        <ul class="dropdown-menu">
          <li><a href="consulting.php">Consulting</a></li>
          <li><a href="training.php">Training</a></li>
          <li><a href="support.php">Technical Support</a></li>
        </ul>
      </li>
        <li class="dropdown">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
        Advisories <span class="caret"></span>
        </a>
        <ul class="dropdown-menu">
          <li><a href="consulting.php">Consulting</a></li>
          <li><a href="training.php">Training</a></li>
          <li><a href="support.php">Technical Support</a></li>
        </ul>
      </li>
 <li class="dropdown">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
        Video Tutorials <span class="caret"></span>
        </a>
        <ul class="dropdown-menu">
          <li><a href="consulting.php">Consulting</a></li>
          <li><a href="training.php">Training</a></li>
          <li><a href="support.php">Technical Support</a></li>
        </ul>
      </li>
<li class="dropdown">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
       Customer Support <span class="caret"></span>
        </a>
        <ul class="dropdown-menu">
          <li><a href="consulting.php">Consulting</a></li>
          <li><a href="training.php">Training</a></li>
          <li><a href="support.php">Technical Support</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
       Quick Links<span class="caret"></span>
        </a>
        <ul class="dropdown-menu">
          <li><a href="consulting.php">Consulting</a></li>
          <li><a href="training.php">Training</a></li>
          <li><a href="support.php">Technical Support</a></li>
        </ul>
      </li>
    </ul>
    <ul class="nav navbar-nav navbar-right">
      <li>
        <a href="officelogin/official_login.php" 
           class="btn btn-warning navbar-btn">LOGIN</a>
      </li>
    </ul>
  </div>
</nav>
  <!-- ===== NOTICE BAR ===== -->
  <div class="notice-bar">
    <marquee behavior="scroll" direction="left">
      The official Digital Police Report Tracking System for Papua New Guinea — Stay informed with latest advisories.
    </marquee>
  </div>
<!--====HERO BANNER====--->
 <div class="hero-banners">
  <!-- Complaint Banner -->
  <div class="hero-banner">
    <h1>Special Relief Window for Complaints</h1>
    <p>Submit your complaints or feedback directly to RPNGC — now live!<br>
    Linking Twenty Two (22) Provinces in Papua New Guinea</p>
    <a href="registration.php" class="btn btn-warning">Submit Complaint</a>
  </div>

  <!-- Recruitment Banner -->
  <div class="hero-banner-right">
    <h1>Police Recruitment</h1>
    <p>Join the Royal Papua New Guinea Constabulary and serve your nation with pride.<br>
    Applications for 2026 intake are open</p>
    <a href="https://rpngc.gov.pg/rpngc-recruitment-process/" class="btn btn-warning">Apply Now</a>
  </div>

  <!-- Cybersecurity Awareness Banner -->
  <div class="hero-banner-cyber">
    <h1>Cybersecurity Awareness</h1>
    <p>Protect yourself online — stay alert against phishing, malware, and data theft.<br>
    Your safety starts with awareness</p>
    <a href="cybersecurity.php" class="btn btn-warning">Learn More</a>
  </div>
</div>
 
  <!-- ===== FOOTER ===== -->
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <h4>RPNGC Head Office</h4>
          <p>Police Headquarters, Konedobu<br>Port Moresby, NCD<br>Papua New Guinea</p>
        </div>
        <div class="col-md-4">
          <h4>Contact</h4>
          <p>
            Toll-free Number: 1800-123-4567<br>
            Email: rpngcchelpline@rpncc.gov.pg<br>
            <a href="faqs.php" style="color:#ffd700;">Click Here to refer FAQs</a>
          </p>
        </div>
        <div class="col-md-4 col-sm-12">
          <h4 style="color:#ffd700;">Legal</h4>
          <ul style="list-style:none; padding-left:0; line-height:1.8;">
            <li><a href="legal/terms.php">Terms & Conditions</a></li>
            <li><a href="legal/privacy.php">Privacy Policy</a></li>
            <li><a href="#">Data Protection Notice</a></li>
            <li><a href="#">User Responsibilities</a></li>
          </ul>
        </div>
        <!-- SOCIAL MEDIA -->
      <div class="col-md-4 col-sm-12">
        <h4 style="color:#ffd700;">Stay Connect With Us On</h4>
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

      <div class="text-center">
        © 2026 Royal Papua New Guinea Constabulary — All Rights Reserved. © 
      </div>

    </div>
  </footer>

  <!-- ===== DATE/TIME SCRIPT ===== -->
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

  <!-- ===== BACKGROUND SLIDESHOW SCRIPT ===== -->
  <script>
    const backgrounds = [
      "asserts/images/bg1.jpg",
   
     
    ];
    let current = 0;
    function changeBackground() {
      document.body.style.backgroundImage = `url('${backgrounds[current]}')`;
      current = (current + 1) % backgrounds.length;
    }
    changeBackground();
    setInterval(changeBackground, 5000);
  </script>
</style>

<!-- ===== jQuery (Optional for fade effect) ===== -->
<script>
$(document).ready(function(){
  $('.navbar-nav .dropdown').hover(function() {
    $(this).find('.dropdown-menu')
      .stop(true, true).delay(100).fadeIn(200);
  }, function() {
    $(this).find('.dropdown-menu')
      .stop(true, true).delay(100).fadeOut(200);
  });
});
</script>
  <!-- jQuery + Bootstrap (CDN + local fallback) -->
 </body>
 </html>

