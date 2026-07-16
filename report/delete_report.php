<?php
session_start();
include __DIR__ . '/../db_connect.php';

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ["admin", "police"])) {
    header("Location: view_reports.php");
    exit();
}

if (isset($_GET['id'])) {
    $report_id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM case_reports WHERE report_id=?");
    $stmt->bind_param("i", $report_id);
    $stmt->execute();
}

header("Location: view_reports.php");
exit();
?>
