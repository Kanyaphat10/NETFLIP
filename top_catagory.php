<?php

$date = date('Y-m-d');

// Fetch top categories with views and percentage using prepared statements
$sql = "SELECT 
                l.Description, 
                COUNT(v.MovieID) AS Count_of_category,
                SUM(TIMESTAMPDIFF(MINUTE, v.TimeIn, v.TimeOut)) AS Total_View_Time,
                (SUM(TIMESTAMPDIFF(MINUTE, v.TimeIn, v.TimeOut)) / 
                (SELECT SUM(TIMESTAMPDIFF(MINUTE, TimeIn, TimeOut)) 
                FROM View 
                WHERE TimeIn >= DATE_SUB(?, INTERVAL 1 MONTH) 
                AND TIMESTAMPDIFF(MINUTE, TimeIn, TimeOut) > 5) * 100) AS Percentage
            FROM 
                View v
            JOIN 
                Movie_Genre m ON v.MovieID = m.MovieID
            JOIN 
                List l ON m.Genre = l.ListID
            WHERE 
                v.TimeIn >= DATE_SUB(?, INTERVAL 1 MONTH)
                AND TIMESTAMPDIFF(MINUTE, v.TimeIn, v.TimeOut) > 5
                AND l.ListID LIKE 'GeM%' 
            GROUP BY 
                l.Description
            ORDER BY 
                Total_View_Time DESC
            LIMIT 3";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $date, $date);
$stmt->execute();
$result = $stmt->get_result();

$categories = [];

if ($result->num_rows > 0) {
    $rank = 1;
    while ($row = $result->fetch_assoc()) {
        // Calculate rank_class and percentage for each category
        $rank_class = $rank === 1 ? 'first' : 'rank-other';
        $percentage = round($row['Percentage'], 2) . '%';

        // Store the category details
        $categories[] = [
            'rank_class' => $rank_class,
            'rank' => $rank,
            'description' => htmlspecialchars($row['Description']),
            'percentage' => $percentage
        ];

        $rank++; // Increment rank
    }
} else {
    echo "No data found for the given date range.";
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Categories</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-box-categories">
        <div class="topic">
            <img src="icon/dashboard/Top categories Icon.png" alt="Top Categories icon">
            <h4>Top Categories</h4>
        </div>
        <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
                <div class="rank <?php echo $category['rank_class']; ?>">
                    <img src="icon/dashboard/Star Icon.png" alt="Star icon">
                    <h5>Rank#<?php echo $category['rank']; ?> <?php echo $category['description']; ?> <?php echo $category['percentage']; ?></h5>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No categories found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
