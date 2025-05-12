<?php
    include('config.php');
    session_start();

// Get today's date (timestamp)
$date = date('Y-m-d');

// Prepare the query
$sql = "
SELECT l.Description, COUNT(v.MovieID) AS Count_of_category
FROM View v
JOIN Movie_Genre m ON v.MovieID = m.MovieID
JOIN List l ON m.Genre = l.ListID
WHERE v.TimeIn >= DATE_SUB('$date', INTERVAL 1 MONTH)
AND TIMESTAMPDIFF(MINUTE, v.TimeIn, v.TimeOut) > 5
AND l.ListID LIKE 'GeM%' 
GROUP BY l.Description
ORDER BY Count_of_category DESC
LIMIT 3;
";

// Execute the query
$result = $conn->query($sql);

// Initialize variables for the categories
$categories = [];
$rank = 1;

if ($result->num_rows > 0) {
    // Store query results in an array
    while ($row = $result->fetch_assoc()) {
        $categories[] = [
            'rank' => $rank,
            'description' => htmlspecialchars($row['Description']),
            'count' => $row['Count_of_category'],
            'rank_class' => $rank === 1 ? 'first' : 'rank-other',
            'percentage' => $row['Count_of_category'] . '%',
        ];
        $rank++;
    }
} else {
    $categories[] = ['description' => 'No results found', 'count' => 0];
}

// Close the connection
$conn->close();
?>

<!-- HTML -->
<div class="dashboard-box-categories">
    <div class="topic">
        <img src="icon/dashboard/Top categories Icon.png" alt="Top Categories icon">
        <h4>Top Categories</h4>
    </div>
    <?php foreach ($categories as $category): ?>
        <div class="rank <?php echo $category['rank_class']; ?>">
            <img src="icon/dashboard/Star Icon.png" alt="Star icon">
            <h5>Rank#<?php echo $category['rank']; ?> <?php echo $category['description']; ?> <?php echo $category['percentage']; ?></h5>
        </div>
    <?php endforeach; ?>
</div>
