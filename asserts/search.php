<!DOCTYPE html>
<html>
<head>
  <title>Logging Out...</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <style>
    body {
      background:#08305a;
      color:#ffd700;
      text-align:center;
      padding-top:150px;
      font-family:Arial, sans-serif;
    }
    .spinner {
      font-size:60px;
      margin-top:20px;
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      100% { transform: rotate(360deg); }
    }
    .fade-out {
      animation: fadeOut 2s ease forwards;
    }
    @keyframes fadeOut {
      to { opacity: 0; }
    }
  </style>
  <script>
    // Trigger fade-out after 3 seconds, then redirect at 5 seconds
    setTimeout(() => {
      document.body.classList.add("fade-out");
    }, 3000);

    setTimeout(() => {
      window.location.href = "../home.php";
    }, 5000);
  </script>
</head>
<body>
  <h2>log out!..</h2>
  <p>You will be redirected to the Home page shortly.</p>
  <i class="fa fa-spinner spinner"></i>
</body>
</html>
