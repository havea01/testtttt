<?php
session_start();
include('../db_connect.php'); // include your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId   = trim($_POST['userId'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($userId) && !empty($password)) {
        // Fetch police_id, password, full_name, and station
        $stmt = $conn->prepare("SELECT police_id, password, full_name, station 
                                FROM police_users WHERE police_id = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("s", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {
                // Store officer details in session
                $_SESSION['role']         = "police";
                $_SESSION['police_id']    = $row['police_id'];
                $_SESSION['officer_name'] = $row['full_name'];   // ✅ matches DB column
                $_SESSION['station_name'] = $row['station'];     // ✅ matches DB column

                header("Location: ../desboards/police_dashboard.php");
                exit();
            } else {
                echo "<p style='color:red;'>Invalid Police ID or Password.</p>";
            }
        } else {
            echo "<p style='color:red;'>Police ID not found.</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color:red;'>Please enter both Police ID and Password.</p>";
    }
}
?>
