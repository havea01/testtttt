<?php
// statistics.php
session_start();
include('db_connect.php'); // adjust path as needed

// Check if user is logged in and has permission
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    die("Access denied.");
}

// Query crime data grouped by type
$query = "SELECT crime_type, COUNT(*) as total 
          FROM police_reports 
          GROUP BY crime_type";
$result = mysqli_query($conn, $query);

$crimeData = [];
while ($row = mysqli_fetch_assoc($result)) {
    $crimeData[$row['crime_type']] = $row['total'];
}

// Convert to JSON for Chart.js
$labels = json_encode(array_keys($crimeData));
$values = json_encode(array_values($crimeData));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Crime Statistics</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="background:#0a1f44; color:white; text-align:center;">
    <h2>Crime Statistics</h2>
    <canvas id="crimeChart" width="600" height="400"></canvas>

    <script>
        const ctx = document.getElementById('crimeChart').getContext('2d');
        const crimeChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo $labels; ?>,
                datasets: [{
                    label: 'Number of Cases',
                    data: <?php echo $values; ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Crime Statistics by Type'
                    }
                }
            }
        });

        // Export chart as PNG automatically
        setTimeout(() => {
            const link = document.createElement('a');
            link.download = 'crime_statistics.png';
            link.href = crimeChart.toBase64Image();
            link.click();
        }, 2000);
    </script>
</body>
</html>
