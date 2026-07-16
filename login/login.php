<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); // replace with password_hash in production

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    if ($row = mysqli_fetch_assoc($result)) {
        if (isset($row['verified']) && $row['verified'] == 1) {
            // Store session values
            $_SESSION['user_id']    = $row['id'];
            $_SESSION['user_name']  = $row['name'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['role']       = $row['role'];

            header("Location: dashboard.php");
            exit;
        } else {
            header("Location: verify.php?email=" . urlencode($email));
            exit;
        }
    } else {
        echo "Invalid email or password. <a href='index.php'>Try again</a>";
    }
}
?>
