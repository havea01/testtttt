<?php
session_start();
include('../db_connect.php');

$officerId = $_SESSION['incharge_id'] ?? null;

if (!$officerId) {
    die("No officer ID found in session.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $station = $_POST['station'] ?? '';

    // Update officer details
    $stmt = $conn->prepare("UPDATE police_users SET email=?, phone=?, station=? WHERE Police_id=?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ssss", $email, $phone, $station, $officerId);
    $stmt->execute();
    $stmt->close();

    // Handle password change
    if (!empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
        if ($_POST['new_password'] === $_POST['confirm_password']) {
            $newPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE police_users SET password=?, force_reset=0 WHERE Police_id=?");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("ss", $newPassword, $officerId);
            $stmt->execute();
            $stmt->close();
        } else {
            echo "<p style='color:red;'>Passwords do not match!</p>";
            exit();
        }
    }

    $_SESSION['station'] = $station;
}

header("Location: profile.php");
exit();
?>
