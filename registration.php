
<?php
session_start();
// include 'dbconnect.php';

if(isset($_POST['submit'])){
    $u_name = $_POST['name'];
    $u_id = $_POST['email'];
    $u_pass = $_POST['password'];
    $u_addr = $_POST['adress'];
    $gen = $_POST['gender'];
    $mob = $_POST['mobile_number'];
    $province = $_POST['province'];
    $district = $_POST['district'];

    $query = "INSERT INTO `user`(`u_name`, `u_id`, `u_pass`, `u_addr`, `gen`, `mob`, `province`, `district`) 
              VALUES ('$u_name','$u_id','$u_pass','$u_addr','$gen','$mob','$province','$district')";

    $res = mysqli_query($con, $query);
    mysqli_close($con);

    if($res){
        echo "<script>alert('User Registered Successfully');</script>";
    } else {
        echo "<script>alert('User Already Exists');</script>";
    }
}
?>

  
<script>
	function submitted(){
		document.getElementById("submit").value = "register";
	}
    function f1() {
    var sta=document.getElementById("name1").value;
    var sta1=document.getElementById("email1").value;
    var sta2=document.getElementById("pass").value;
    var sta3=document.getElementById("addr").value;
    var sta5=document.getElementById("mobno").value;

    var x=sta.trim();
    var x1=sta1.indexOf(' ');
    var x2=sta2.indexOf(' ');
    var x3=sta3.trim();
    var x5=sta5.indexOf(' ');

    if(sta!="" && x==""){
        document.getElementById("name1").value="";
        document.getElementById("name1").focus();
        alert("Space Not Allowed");
    }
    else if(sta1!="" && x1>=0){
        document.getElementById("email1").value="";
        document.getElementById("email1").focus();
        alert("Space Not Allowed");
    }
    else if(sta2!="" && x2>=0){
        document.getElementById("pass").value="";
        document.getElementById("pass").focus();
        alert("Space Not Allowed");
    }
    else if(sta3!="" && x3==""){
        document.getElementById("addr").value="";
        document.getElementById("addr").focus();
        alert("Space Not Allowed");
    }
    else if(sta5!="" && x5>=0){
        document.getElementById("mobno").value="";
        document.getElementById("mobno").focus();
        alert("Space Not Allowed");
    }
}

</script>    
    
<head>
<title>Citizen Registration</title>

<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
<link href="http://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css">
<link href="complainer_page.css" rel="stylesheet" type="text/css" media="all" />

</head>
<body>

<nav class="navbar navbar-default navbar-fixed-top">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="home.php"><b>DPRTS Portal</b></a>
    </div>
    <div id="navbar" class="collapse navbar-collapse">
      <ul class="nav navbar-nav">
        <li class="active"><a href="registration.php">Registration</a></li>
       </ul>
    </div>
  </div>
</nav>
	
<div class="video" style="margin-top: 5%"> 
	<div class="center-container">
		 <div class="bg-agile">
       <h1>Registration Form</h1>
			<br><br>
			<div class="login-form">	
				<form action="#" method="post">
					<p style="color:#dfdfdf">Full Name</p><input type="text"  name="name"  required="" id="name1" onfocusout="f1()" />
					<p style="color:#dfdfdf">Email-Id</p><input type="email"  name="email"  required="" id="email1" onfocusout="f1()"/>
                    <p style="color:#dfdfdf">Password</p><input type="text"  name="password"  placeholder="6 Character minimum" pattern=".{6,}" id="pass" onfocusout="f1()"/>
					
<p style="color:#dfdfdf">Province</p>
<select class="form-control" name="province" id="province" required>
    <option value="">Select Province</option>
    <option value="Southern Highlands">Southern Highlands</option>
    <option value="Western Highlands">Western Highlands</option>
    <option value="Eastern Highlands">Eastern Highlands</option>
    <option value="Morobe">Morobe</option>
    <option value="Madang">Madang</option>
    <option value="Enga">Enga</option>
    <option value="Jiwaka">Jiwaka</option>
    <option value="Hela">Hela</option>
    <option value="Chimbu">Chimbu</option>
    <option value="East Sepik">East Sepik</option>
    <option value="West Sepik">West Sepik</option>
    <option value="Central">Central</option>
    <option value="NCD">NCD</option>
    <option value="Gulf">Gulf</option>
    <option value="Milne Bay">Milne Bay</option>
    <option value="Oro">Oro</option>
    <option value="Western">Western</option>
    <option value="New Ireland">New Ireland</option>
    <option value="East New Britain">East New Britain</option>
    <option value="West New Britain">West New Britain</option>
    <option value="Bougainville">Bougainville</option>
</select>

<p style="color:#dfdfdf">District</p>
<select class="form-control" name="district" id="district" required>
    <option value="">Select District</option>
</select>
<script>
const districts = {
    "Southern Highlands": ["Ialibu-Pangia", "Mendi-Munihu", "Imbonggu", "Kagua-Erave", "Nipa-Kutubu"],
    "Western Highlands": ["Hagen Central", "Mul-Baiyer", "Tambul-Nebilyer", "Dei"],
    "Eastern Highlands": ["Goroka", "Kainantu", "Henganofi", "Lufa", "Obura-Wonenara", "Okapa"],
    "Morobe": ["Lae", "Bulolo", "Huon Gulf", "Markham", "Finschhafen", "Kabwum", "Tewae-Siassi"],
    "Madang": ["Madang", "Bogia", "Middle Ramu", "Rai Coast", "Sumkar", "Usino-Bundi"],
    "Enga": ["Wabag", "Wapenamanda", "Kompiam-Ambum", "Lagaip-Porgera", "Kandep"],
    "Jiwaka": ["Anglimp-South Waghi", "Jimi", "North Waghi"],
    "Hela": ["Tari-Pori", "Komo-Margarima", "Koroba-Kopiago"],
    "Chimbu": ["Kundiawa-Gembogl", "Kerowagi", "Chuave", "Gumine", "Sinasina-Yonggomugl", "Karamui-Nomane"],
    "East Sepik": ["Wewak", "Maprik", "Ambunti-Dreikikir", "Angoram", "Yangoru-Saussia"],
    "West Sepik": ["Vanimo-Green", "Aitape-Lumi", "Nuku", "Telefomin"],
    "Central": ["Abau", "Hiri-Koiari", "Kairuku", "Rigo"],
    "NCD": ["Moresby North-East", "Moresby North-West", "Moresby South"],
    "Gulf": ["Kerema", "Kikori"],
    "Milne Bay": ["Alotau", "Esa'ala", "Kiriwina-Goodenough", "Samarai-Murua"],
    "Oro": ["Ijivitari", "Sohe"],
    "Western": ["North Fly", "Middle Fly", "South Fly"],
    "New Ireland": ["Kavieng", "Namatanai"],
    "East New Britain": ["Kokopo", "Rabaul", "Gazelle", "Pomio"],
    "West New Britain": ["Talasea", "Kandrian-Gloucester"],
    "Bougainville": ["North Bougainville", "Central Bougainville", "South Bougainville"]
};

document.getElementById('province').addEventListener('change', function() {
    const province = this.value;
    const districtSelect = document.getElementById('district');

    districtSelect.innerHTML = "<option value=''>Select District</option>";

    if (districts[province]) {
        districts[province].forEach(d => {
            const opt = document.createElement('option');
            opt.value = d;
            opt.textContent = d;
            districtSelect.appendChild(opt);
        });
    }
});
</script>
<p style="color:#dfdfdf">Home Adress</p><input type="text"  name="adress"  required="" id="addr" onfocusout="f1()"/>

						<p style="color:#dfdfdf">Gender</p><select class="form-control" name="gender">
              <option value="">Select Your Gender</option>
							<option>Male</option>
							<option>Female</option>
							<option>Others</option>
						</select>
					</div>
					<div class="right-agileits">
						<p style="color:#dfdfdf">Mobile</p><input type="text"  name="mobile_number" required pattern="[6789][0-9]{9}" minlength="11" maxlength="10" id="mobno" onfocusout="f1()"/>
					</div>

					<input type="submit" value="Submit" name="submit" onsubmit="submitted">
				</form>	
			</div>	
		</div>
	</div>	
</div>	
 <script type="text/javascript" src="https://code.jquery.com/jquery-2.1.4.js"></script>
 <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
</body>
</html>