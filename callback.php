<?php
session_start();

$id_token = $_POST['credential'] ?? '';

if ($id_token) {
    require 'vendor/autoload.php'; // Google API client

    $client = new Google_Client(['client_id' => '1234567890-abcxyz.apps.googleusercontent.com']);
    $payload = $client->verifyIdToken($id_token);

    if ($payload) {
        $_SESSION['user'] = $payload['email'];
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Invalid Google login.";
    }
} else {
    echo "No token received.";
}
?>
