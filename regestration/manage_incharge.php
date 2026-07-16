<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: HQlogin.php");
    exit;
}

include __DIR__ . '/../db_connect.php';
 // adjust path to your DB connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name        = $_POST['full_name'];
    $position         = $_POST['position'];
    $incharge_id      = $_POST['incharge_id'];
    $station          = $_POST['station'];
    $province         = $_POST['province'];
    $district         = $_POST['district'];
    $email            = $_POST['email'];
    $phone            = $_POST['phone'];
    $rank             = $_POST['rank'];
    $appointment_date = $_POST['appointment_date'];
    $status           = $_POST['status'];
    $force_reset      = isset($_POST['force_reset']) ? 1 : 0;
    $password         = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO incharge_users 
        (full_name, position, incharge_id, password, station, province, district, email, phone, rank, appointment_date, status, force_reset, created_by) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssssis", 
        $full_name, $position, $incharge_id, $password, $station, $province, $district, 
        $email, $phone, $rank, $appointment_date, $status, $force_reset, $_SESSION['user']
    );

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Incharge Officer registered successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register Incharge Officer</title>
  <link rel="stylesheet" type="text/css" href="../asserts/css/regstyle.css">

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

  <div class="container">
    <div class="form-box">
      <div class="form-actions-left">
  <a href="list_incharge.php" class="view-btn">View Registered Incharge Officers</a>
</div>

      <!-- Toggle switch top-right -->
      <div class="form-actions">
        <label class="switch">
          <input type="checkbox" id="colorToggle" onclick="toggleColor()">
          <span class="slider"></span>
        </label>
      </div>

      <h2>Register Incharge Officer</h2>
      <form method="POST" class="horizontal-form">

        <div class="form-row">
          <div class="form-group">
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required>
          </div>
          <div class="form-group">
            <label for="position">Position:</label>
            <input type="text" id="position" name="position" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="incharge_id">Incharge ID:</label>
            <input type="text" id="incharge_id" name="incharge_id" required>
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
            <label for="appointment_date">Date of Appointment:</label>
            <input type="date" id="appointment_date" name="appointment_date" required>
          </div>
          <div class="form-group">
            <label for="status">Status:</label>
            <select id="status" name="status">
              <option value="Active">Active</option>
              <option value="Suspended">Suspended</option>
              <option value="Retired">Retired</option>
            </select>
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
</body>
</html>


