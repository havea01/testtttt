<?php
session_start();
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ["admin", "incharge"])) {
    header("Location: InchargeLogin.php"); // redirect to login, not back to add_police.php
    exit();
}

include __DIR__ . '/../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name    = $_POST['full_name'];
    $badge_number = $_POST['Badge_Number'];
    $police_id    = $_POST['police_id'];
    $station      = $_POST['station'];
    $province     = $_POST['province'];
    $district     = $_POST['district'];
    $email        = $_POST['email'];
    $phone        = $_POST['phone'];
    $rank         = $_POST['rank'];
    $force_reset  = isset($_POST['force_reset']) ? 1 : 0;
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ✅ Use correct session variable for logged-in officer
    // Adjust this to match what you set during login (e.g. $_SESSION['username'] or $_SESSION['police_id'])
    $registered_by = $_SESSION['username'] ?? $_SESSION['police_id'] ?? 'system';

    $stmt = $conn->prepare("INSERT INTO Police_users 
        (full_name, Badge_Number, police_id, password, station, province, district, email, phone, rank, force_reset, registered_by) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // ✅ Correct binding types: 11 strings + 1 integer
    $stmt->bind_param("sssssssssssi", 
        $full_name, $badge_number, $police_id, $password, $station, $province, $district, 
        $email, $phone, $rank, $force_reset, $registered_by
    );

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Police Officer registered successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}

?>


<!DOCTYPE html>
<html>
<head>
  <title>Register Police Officer</title>
  <link rel="stylesheet" type="text/css" href="../asserts/css/regstyle1.css">
  <style >
    .logo-strip {
  display: flex;
  justify-content: center;   /* Center logos horizontally */
  align-items: center;
  gap: 450px;                 /* Space between logos */
  background-color: #08305a; /* Dark blue strip background */
  padding: 10px 0;
  border-bottom: 3px solid #b22222; /* Red accent line */
  color: #fff;
  font-size: 20px;
  height: 250px;
}

.logo-strip img {
  height: 60px;              /* Adjust logo size */
  width: auto;
}
.site-footer {
  background-color: #08305a;
  color: #fff;
  padding: 30px 20px;
  font-size: 15px;
}

.footer-container {
  max-width: 1200px;
  margin: auto;
}

.footer-row {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  margin-bottom: 25px;
}

.footer-col {
  flex: 1;
  min-width: 250px;
  margin: 10px;
}

.footer-col h4 {
  color: #ffd700;
  margin-bottom: 10px;
}

.footer-col ul {
  list-style: none;
  padding: 0;
}

.footer-col ul li {
  margin-bottom: 8px;
}

.footer-col a {
  color: #fff;
  text-decoration: none;
}

.footer-col a:hover {
  color: #ffd700;
}

.footer-logo {
  height: 80px;
  margin-bottom: 10px;
}

.footer-social {
  text-align: center;
  border-top: 1px solid #444;
  padding-top: 15px;
}

.footer-social a {
  color: #fff;
  margin: 0 10px;
  font-size: 22px;
}

.footer-social a:hover {
  color: #ffd700;
}

.footer-bottom {
  text-align: center;
  margin-top: 15px;
  font-size: 14px;
  border-top: 1px solid #444;
  padding-top: 10px;
}




.logo-strip {
  display: flex;
  .logo-strip {
  display: flex;
  justify-content: center;
  gap: 20px;
}

.logo-item {
  text-align: center;
}

.logo-item img {
  width: 100px; /* adjust size */
  height: auto;
}

.logo-item p {
  margin-top: 5px;
  font-weight: bold;
  font-size: 14px;
}

 
  </style>
  
  <script>

  const districts = {
    "National Capital District": ["Moresby North-East", "Moresby South", "Moresby North-West"],
    "Central": ["Abau", "Goilala", "Kairuku-Hiri", "Rigo"],
    "Gulf": ["Kerema", "Malalaua", "Kikori"],
    "Milne Bay": ["Alotau", "Esa’ala", "Kiriwina-Goodenough", "Samarai-Murua"],
    "Oro (Northern)": ["Ijivitari", "Sohe"],
    "Morobe": ["Lae Urban", "Huon Gulf", "Markham", "Bulolo", "Finschhafen", "Kabwum", "Menyamya", "Nawae", "Tewae-Siassi"],
    "Madang": ["Madang", "Bogia", "Sumkar", "Usino-Bundi", "Rai Coast", "Middle Ramu"],
    "East Sepik": ["Wewak", "Angoram", "Maprik", "Yangoru-Saussia", "Wosera-Gawi", "Ambunti-Dreikikir"],
    "West Sepik (Sandaun)": ["Aitape-Lumi", "Nuku", "Telefomin", "Vanimo-Green"],
    "Eastern Highlands": ["Goroka", "Kainantu", "Henganofi", "Obura-Wonenara", "Unggai-Bena", "Lufa", "Okapa"],
    "Chimbu (Simbu)": ["Chuave", "Gumine", "Kerowagi", "Kundiawa-Gembogl", "Sinasina-Yonggomugl"],
    "Western Highlands": ["Hagen Central", "Mul-Baiyer", "Tambul-Nebilyer", "Dei"],
    "Jiwaka": ["Anglimp-South Waghi", "Jimi", "North Waghi"],
    "Enga": ["Wabag", "Kompiam-Ambum", "Lagaip-Porgera", "Wapenamanda"],
    "Southern Highlands": ["Ialibu-Pangia", "Mendi-Munihu", "Nipa-Kutubu", "Kagua-Erave", "Imbonggu"],
    "Hela": ["Tari-Pori", "Komo-Magarima", "Koroba-Kopiago"],
    "Western (Fly)": ["North Fly", "Middle Fly", "South Fly"],
    "West New Britain": ["Talasea", "Kandrian-Gloucester"],
    "East New Britain": ["Gazelle", "Kokopo", "Pomio", "Rabaul"],
    "New Ireland": ["Kavieng", "Namatanai"],
    "Manus": ["Manus Open"],
    "Bougainville (AROB)": ["North Bougainville", "Central Bougainville", "South Bougainville"]
  };

  function updateDistricts() {
    const province = document.getElementById("province").value;
    const districtSelect = document.getElementById("district");
    districtSelect.innerHTML = "";

    if (districts[province]) {
      districts[province].forEach(d => {
        const option = document.createElement("option");
        option.value = d;
        option.text = d;
        districtSelect.add(option);
      });
    }
  }
</script>

</head>
<body>
<div class="logo-strip">
  <div class="logo-item">
    <img src="../asserts/images/bg2.png" alt="DPRTS Logo">
    <p>Papua New Guinea</p>
  </div>
  <div class="logo-item">
    <img src="../asserts/images/RPNGC.jpg" alt="Police Logo">
    <p>Royal Papua New Guinea Constabulary</p>
  </div>
  <div class="logo-item">
    <img src="../asserts/images/i.webp" alt="Government Logo">
    <p>Government of Papua New Guinea</p>
  </div>
  <div class="logo-item">
    <img src="../asserts/images/dprts_logo.png" alt="DPRTS Logo">
    <p>Digital Police Report Tracking System (DPRTS)</p>
  </div>
</div>

  <div class="container">
    <div class="form-box">
      <div class="form-actions-left">
  <a href="list_officers.php" class="view-btn">View Registered Police Officers</a>
</div>
      <!-- Toggle switch top-right -->
      <div class="form-actions">
        <label class="switch">
          <input type="checkbox" id="colorToggle" onclick="toggleColor()">
          <span class="slider"></span>
        </label>
      </div>

      <h2>Register Police Officer</h2>
      <form method="POST" class="horizontal-form">

        <div class="form-row">
          <div class="form-group">
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required>
          </div>
          <div class="form-group">
            <label for="Badge_Number">Badge Number:</label>
            <input type="text" id="Badge_Number" name="Badge_Number" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="police_id">Police ID:</label>
            <input type="text" id="police_id" name="police_id" required>
          </div>
          <div class="form-group">
            <label for="password">Temporary Password:</label>
            <input type="password" id="password" name="password" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="province">Province:</label>
            <select id="province" name="province" onchange="updateDistricts()" required>
  <option value="">-- Select Province --</option>
  <option value="National Capital District">National Capital District</option>
  <option value="Central">Central</option>
  <option value="Gulf">Gulf</option>
  <option value="Milne Bay">Milne Bay</option>
  <option value="Oro (Northern)">Oro (Northern)</option>
  <option value="Morobe">Morobe</option>
  <option value="Madang">Madang</option>
  <option value="East Sepik">East Sepik</option>
  <option value="West Sepik (Sandaun)">West Sepik (Sandaun)</option>
  <option value="Eastern Highlands">Eastern Highlands</option>
  <option value="Chimbu (Simbu)">Chimbu (Simbu)</option>
  <option value="Western Highlands">Western Highlands</option>
  <option value="Jiwaka">Jiwaka</option>
  <option value="Enga">Enga</option>
  <option value="Southern Highlands">Southern Highlands</option>
  <option value="Hela">Hela</option>
  <option value="Western (Fly)">Western (Fly)</option>
  <option value="West New Britain">West New Britain</option>
  <option value="East New Britain">East New Britain</option>
  <option value="New Ireland">New Ireland</option>
  <option value="Manus">Manus</option>
  <option value="Bougainville (AROB)">Bougainville (AROB)</option>
</select>

          </div>
          <div class="form-group">
            <label for="district">District:</label>
            <select id="district" name="district" required>
              <option value="">-- Select District --</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="station">Police Station:</label>
            <input type="text" id="station" name="station" required>
          </div>
          <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone" required>
          </div>
          <div class="form-group">
            <label for="rank">Rank/Designation:</label>
            <input type="text" id="rank" name="rank" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="force_reset">Force Password Reset:</label>
            <input type="checkbox" id="force_reset" name="force_reset" value="1">
          </div>
        </div>

        <button type="submit">Register</button>
      </form>
    </div>
  </div>
  <script>
  function toggleColor() {
    const box = document.querySelector(".form-box");
    const toggle = document.getElementById("colorToggle");

    if (toggle.checked) {
      box.style.backgroundColor = "#2e8b57"; // green
    } else {
      box.style.backgroundColor = "#b22222"; // red
    }
  }
</script>

<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-row">
      <!-- Office Info -->
      <div class="footer-col">
        <img src="../asserts/images/logo.png" alt="RPNGC Logo" class="footer-logo">
        <h4>RPNGC Head Office</h4>
        <p>
          Police Headquarters, Konedobu<br>
          Port Moresby, NCD<br>
          Papua New Guinea
        </p>
      </div>

      <!-- Contact -->
      <div class="footer-col">
        <h4>Contact</h4>
        <p>
          Toll-free Number: <strong>1800-123-4567</strong><br>
          Email: <strong>rpngcchelpline@rpncc.gov.pg</strong><br>
          <a href="faqs.php">Refer FAQs</a>
        </p>
      </div>

      <!-- Legal -->
      <div class="footer-col">
        <h4>Legal</h4>
        <ul>
          <li><a href="legal/terms.php">Terms & Conditions</a></li>
          <li><a href="legal/privacy.php">Privacy Policy</a></li>
          <li><a href="#">Data Protection Notice</a></li>
          <li><a href="#">User Responsibilities</a></li>
        </ul>
      </div>
    </div>

    <!-- Social Media -->
    <div class="footer-social">
      <h4>Stay Connected</h4>
      <p>
        <a href="https://www.facebook.com/NationalPoliceHeadquarters"><i class="fa fa-facebook"></i></a>
        <a href="#"><i class="fa fa-twitter"></i></a>
        <a href="#"><i class="fa fa-instagram"></i></a>
        <a href="https://www.youtube.com/@RoyalPNGConstabulary"><i class="fa fa-youtube"></i></a>
      </p>
    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
      © 2026 Royal Papua New Guinea Constabulary — All Rights Reserved.
    </div>
  </div>
</footer>

</body>
</html>


