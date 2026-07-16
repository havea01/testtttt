<!DOCTYPE html>
<html>
 
<?php
include 'dbconnect.php';
session_start();
    if(!isset($_SESSION['x']))
        header("location:userlogin.php");
    
    
    // $conn=mysql_connect("localhost","root","");
    if(!$con)
    {
        die("could not connect". mysqli_connect_error());
    }
    mysqli_select_db($con,"crime_portal");
    
    $u_id=$_SESSION['u_id'];
        
        $result=mysqli_query($con,"SELECT a_no FROM user where u_id='$u_id' ");
        $q2=mysqli_fetch_assoc($result);
        $a_no=$q2['a_no'];
    
        $result1=mysqli_query($con,"SELECT u_name FROM user where u_id='$u_id' ");
        $q2=mysqli_fetch_assoc($result1);
        $u_name=$q2['u_name'];
    
    
if(isset($_POST['s'])){
    // $con=mysql_connect('localhost','root','');
    if(!$con)
    {
        die('could not connect: '.mysqli_error());
    }
    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        
        
        $location=$_POST['location'];
        $type_crime=$_POST['type_crime'];
        $d_o_c=$_POST['d_o_c'];
        $description=$_POST['description'];
        
        $var=strtotime(date("Ymd"))-strtotime($d_o_c);
        
        
    if($var>=0)
    {
          
      $query="insert into complaint(a_no,location,type_crime,d_o_c,description) values('$a_no','$location','$type_crime','$d_o_c','$description')";
      // mysql_select_db("crime_portal"); 
      $res=mysqli_query($con,$query);
      
      if(!$res)
      {
        $message1 = "Complaint already filed";
        echo "<script type='text/javascript'>alert('$message1');</script>";
      }
      else
      {
          $message = "Complaint Registered Successfully";
          echo "<script type='text/javascript'>alert('$message');</script>";
      }
    }
    else
    {
     $message = "Enter Valid Date";
      echo "<script type='text/javascript'>alert('$message');</script>";
    }
  }
}
?>
    
 <script>
     function f1()
        {
           var sta1=document.getElementById("desc").value;
           var x1=sta1.trim();
          if(sta1!="" && x1==""){
          document.getElementById("desc").value="";
          document.getElementById("desc").focus();
          alert("Space Found");
        }
}
 </script>
   
<head>
	<title>Complainer Home Page</title>

	<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">

	<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">

	<link href="http://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css">

	<link href="complainer_page.css" rel="stylesheet" type="text/css" media="all" />

</head>

<body style="background-size: cover;
    background-image: url(home_bg1.jpeg);
    background-position: center;">
	<nav  class="navbar navbar-default navbar-fixed-top">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="home.php"><b>Home</b></a>
    </div>
    <div id="navbar" class="collapse navbar-collapse">
      <ul class="nav navbar-nav">
        <li ><a href="userlogin.php">User Login</a></li>
        <li class="active"><a href="complainer_page.php">User Home</a></li>
      </ul>
     
      <ul class="nav navbar-nav navbar-right">
        <li class="active"><a href="complainer_page.php">Log New Complain</a></li>
        <li><a href="complainer_complain_history.php">Complaint History</a></li>
        <li><a href="logout.php">Logout &nbsp <i class="fa fa-sign-out" aria-hidden="true"></i></a></li>
      </ul>
    </div>
  </div>
 </nav>
    
    
<div class="video" style="margin-top: 5%"> 
	<div class="center-container">
		 <div class="bg-agile">
			<br><br>
			<div class="login-form"><p><h2 style="color:white">Welcome <?php echo "$u_name" ?></h2></p><br>
                                    <p><h2>Log New Complain</h2></p><br>	
				<form action="#" method="post" style="color: gray">National Identification Number (NID)
					<input type="text"  name="NID_number" placeholder="NID Number" required="" disabled value=<?php echo "$a_no"; ?>>
					
				<div class="top-w3-agile" style="color: gray">Location of Crime
                    
                    <select class="form-control" name="location">
                       <option>National Capital District (Port Moresby)</option>
        <option>Central Province</option>
        <option>Gulf Province</option>
        <option>Milne Bay Province</option>
        <option>Oro (Northern) Province</option>
        <option>Western (Fly) Province</option>
        <option>Southern Highlands Province</option>
        <option>Enga Province</option>
        <option>Western Highlands Province</option>
        <option>Jiwaka Province</option>
        <option>Simbu (Chimbu) Province</option>
        <option>Eastern Highlands Province</option>
        <option>Morobe Province</option>
        <option>Madang Province</option>
        <option>East Sepik Province</option>
        <option>Sandaun (West Sepik) Province</option>
        <option>Manus Province</option>
        <option>New Ireland Province</option>
        <option>East New Britain Province</option>
        <option>West New Britain Province</option>
        <option>Bougainville (Autonomous Region)</option>
        <option>Hela Province</option>
    </select>
    <div class="top-w3-agile" style="color: gray">District
    <select class="form-control" name="district">
        <option>Select Province First</option>
    </select>
</div>

<script>
    const districts = {
        "National Capital District (Port Moresby)": ["Moresby North-East", "Moresby North-West", "Moresby South"],
        "Central Province": ["Abau", "Goilala", "Kairuku-Hiri", "Rigo"],
        "Gulf Province": ["Kerema", "Kikori"],
        "Milne Bay Province": ["Alotau", "Esa’ala", "Kiriwina-Goodenough", "Samarai-Murua"],
        "Oro (Northern) Province": ["Ijivitari", "Sohe"],
        "Western (Fly) Province": ["North Fly", "Middle Fly", "South Fly"],
        "Southern Highlands Province": ["Ialibu-Pangia", "Kagua-Erave", "Mendi-Munihu", "Nipa-Kutubu", "Imbonggu"],
        "Enga Province": ["Kandep", "Kompiam-Ambum", "Lagaip-Porgera", "Wabag", "Wapenamanda"],
        "Western Highlands Province": ["Hagen Central", "Dei", "Mul-Baiyer", "Tambul-Nebilyer"],
        "Jiwaka Province": ["Anglimp-South Waghi", "Jimi", "North Waghi"],
        "Simbu (Chimbu) Province": ["Chuave", "Gumine", "Kerowagi", "Siane", "Kundiawa-Gembogl"],
        "Eastern Highlands Province": ["Goroka", "Henganofi", "Kainantu", "Lufa", "Obura-Wonenara", "Okapa", "Unggai-Bena"],
        "Morobe Province": ["Lae", "Huon Gulf", "Markham", "Bulolo", "Menyamya", "Kabwum", "Tewae-Siassi", "Finschhafen"],
        "Madang Province": ["Madang", "Sumkar", "Usino-Bundi", "Middle Ramu", "Rai Coast", "Bogia"],
        "East Sepik Province": ["Wewak", "Ambunti-Dreikikir", "Angoram", "Maprik", "Yangoru-Saussia", "Wosera-Gawi"],
        "Sandaun (West Sepik) Province": ["Aitape-Lumi", "Nuku", "Telefomin", "Vanimo-Green"],
        "Manus Province": ["Manus"],
        "New Ireland Province": ["Kavieng", "Namatanai"],
        "East New Britain Province": ["Gazelle", "Kokopo", "Pomio", "Rabaul"],
        "West New Britain Province": ["Kandrian-Gloucester", "Talasea"],
        "Bougainville (Autonomous Region)": ["North Bougainville", "Central Bougainville", "South Bougainville"],
        "Hela Province": ["Komo-Magarima", "Koroba-Lake Kopiago", "Tari-Pori"]
    };

    document.querySelector("select[name='location']").addEventListener("change", function() {
        const province = this.value;
        const districtSelect = document.querySelector("select[name='district']");
        districtSelect.innerHTML = "";
        if(districts[province]){
            districts[province].forEach(d => {
                let opt = document.createElement("option");
                opt.value = d;
                opt.innerHTML = d;
                districtSelect.appendChild(opt);
            });
        } else {
            let opt = document.createElement("option");
            opt.innerHTML = "Select Province First";
            districtSelect.appendChild(opt);
        }
    });
</script>
					
				    </select>
				</div>
				<div class="top-w3-agile" style="color: gray">Type of Crime
					<select class="form-control" name="type_crime">
						            <option>Theft & Burglary</option>
						            <option>Robbery</option>
                        <option>Pick Pocket</option>
                        <option>Murder</option>
                        <option>Rape</option>
                        <option>Molestation</option>
                        <option>Kidnapping</option>
                        <option>Missing Person</option>
                        <option>Sexual Violence</option>
                        <option>Tribal Fighting</option>
                       <option>Land Disputes</option>
                       <option>Child Abuse & Exploitation</option>
                       <option>Alcohol-Related Offenses</option>
                       <option>Drug Trafficking & Abuse</option>
                       <option>Domestic Violence</option>
                       <option>Arsont</option>
                       <option>Sexual Harassment</option>
                       <option>Human Traffickingt</option>
                       <option>Fraud & Corruptiont</option>
                       <option>Cybercrime</option>
                       <option>Illegal Firearms Possession</option>
                       
				    </select>
				</div>
					<div class="Top-w3-agile" style="color: gray">
					Date Of Crime : &nbsp &nbsp  
						<input style="background-color: #313131;color: white" type="date" name="d_o_c" required>
					</div>
					<br>
					<div class="top-w3-agile" style="color: gray">
					Description
						<textarea  name="description" rows="20" cols="50" placeholder="Describe the incident in details with time" onfocusout="f1()" id="desc" required></textarea>
					</div>
					<input type="submit" value="Submit" name="s">
				</form>	
			</div>	
		</div>
	</div>	
</div>	
<div style="position: relative;
   left: 0;
   bottom: 0;
   width: 100%;
   height: 30px;
   background-color: rgba(0,0,0,0.8);
   color: white;
   text-align: center;">
  <h4 style="color: white;">&copy <b> DPRTS 2026</b></h4>
</div>
 <script type="text/javascript" src="https://code.jquery.com/jquery-2.1.4.js"></script>
 <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
</body>
</html>