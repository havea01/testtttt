<?php
session_start();
include("../db_connect.php"); // FIXED path

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId   = $_POST['userId'] ?? '';
    $password = $_POST['password'] ?? '';

    // Example query for HQ admins
    $sql = "SELECT * FROM hq_admins WHERE admin_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['role'] = "admin";
            $_SESSION['user'] = $row['admin_id'];
            header("Location: ../desboards/hq_dashboard.php");
            exit;
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "Invalid HQ/Admin ID.";
    }
}
?>
