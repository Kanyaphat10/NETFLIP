<?php
$sql = "
    SELECT
        CASE
            WHEN TIMESTAMPDIFF(YEAR, c.Birthdate, CURDATE()) BETWEEN 0 AND 12 THEN 'เด็ก (0-12)'
            WHEN TIMESTAMPDIFF(YEAR, c.Birthdate, CURDATE()) BETWEEN 12 AND 19 THEN 'วัยรุ่น (13-19)'
            WHEN TIMESTAMPDIFF(YEAR, c.Birthdate, CURDATE()) BETWEEN 20 AND 39 THEN 'วัยหนุ่มสาว (20-39)'
            WHEN TIMESTAMPDIFF(YEAR, c.Birthdate, CURDATE()) BETWEEN 40 AND 59 THEN 'วัยกลางคน (40-59)'
            WHEN TIMESTAMPDIFF(YEAR, c.Birthdate, CURDATE()) >= 60 THEN 'วัยชรา (60+)'
        END AS Age_Group,
        COUNT(*) AS Number_of_view
    FROM
        View v
        JOIN Customer c ON v.CustomerID = c.CustomerID
    WHERE
        TIMESTAMPDIFF(MINUTE, v.TimeIn, v.TimeOut) > 5
    GROUP BY Age_Group
    ORDER BY Number_of_view DESC;  -- Sort by the number of views in descending order
";

$result = $conn->query($sql);

// Prepare data for Chart.js
$labels = [];
$data = [];
$maxViews = 0;
$maxAgeGroup = '';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $labels[] = $row['Age_Group'];
        $data[] = (int)$row['Number_of_view'];

        // Check for the maximum views and the corresponding age group
        if ($row['Number_of_view'] > $maxViews) {
            $maxViews = $row['Number_of_view'];
            $maxAgeGroup = $row['Age_Group'];
        }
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
    <title>Age Group Distribution</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="layout-pie">
    <div class="pie">
        <!-- Pie Chart -->
    <canvas id="myPieChart" width="150" height="200"></canvas>

<script>
    // 4. Chart.js code to render the pie chart
    var ctx = document.getElementById('myPieChart').getContext('2d');
    var myPieChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($labels); ?>, // PHP array converted to JavaScript array
            datasets: [{
                label: 'Number of Views',
                data: <?php echo json_encode($data); ?>, // PHP array converted to JavaScript array
                backgroundColor: ['#FFEB3B', '#FFEB8D', '#FFEB00', '#FFDF00', '#FFCC00']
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
                            return tooltipItem.label + ': ' + tooltipItem.raw + ' views';
                        }
                    }
                }
            }
        }
    });
</script>
    </div>
    <div class="pie-text">
    <h5>
        <span style="color:white;">Top Age Range</span>
        
    </h5>
    <h2>
    <span style="color:#FCDB55; text-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);"><?php echo $maxAgeGroup; ?></span><br>
    <span style="color:#FCDB55; text-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);">(<?php echo $maxViews; ?> views)</span>
    </h2>
    </div>
    </div>

     
</body>
</html>
