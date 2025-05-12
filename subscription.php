<?php
include('config.php');


$sql = "
SELECT
    p.Name_of_package,
    SUM(CASE 
            WHEN s.CreateDate >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH) THEN p.Cost 
            ELSE 0
        END) AS Sum_of_price_last_month,
    SUM(CASE 
            WHEN s.CreateDate < DATE_SUB(CURDATE(), INTERVAL 1 MONTH) THEN p.Cost
            ELSE 0
        END) AS Sum_of_price_before_last_month
FROM Subscript s
LEFT JOIN Package p ON s.Name_of_package = p.Name_of_package
GROUP BY p.Name_of_package;
";

$result = $conn->query($sql);

$labels = [];
$last_month_data = [];
$before_last_month_data = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $labels[] = $row['Name_of_package'];
        $last_month_data[] = (int)$row['Sum_of_price_last_month'];
        $before_last_month_data[] = (int)$row['Sum_of_price_before_last_month'];
    }
} else {
    echo "No data found!";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stacked Bar Chart</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <canvas id="myBarChart" width="400" height="200"></canvas>
    <script>
        var ctx = document.getElementById('myBarChart').getContext('2d');
        var myBarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>, // PHP array converted to JS array
                datasets: [{
                    label: 'Last Month',
                    data: <?php echo json_encode($last_month_data); ?>, // Last month data
                    backgroundColor: '#FF5733',
                },
                {
                    label: 'This Month',
                    data: <?php echo json_encode($before_last_month_data); ?>, // Data from before last month
                    backgroundColor: '#FFC300',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                        color: 'white'  // Change legend text color to black
                    }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.dataset.label + ': $' + tooltipItem.raw;
                                
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true
                    },
                    y: {
                        stacked: true,
                        ticks: {
                            beginAtZero: true
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
