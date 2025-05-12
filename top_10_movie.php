<?php
include('config.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Only start session if it's not already started
}

$sql = "
    SELECT
        m.Name,
        m.Rate,
        GROUP_CONCAT(l.Description) AS Genres,  -- Combined genres
        COUNT(*) AS Number_of_view
    FROM View v
    LEFT JOIN Movie m ON v.MovieID = m.MovieID
    LEFT JOIN movie_genre mg ON m.MovieID = mg.MovieID
    LEFT JOIN List l ON mg.Genre = l.ListID
    WHERE TIMESTAMPDIFF(MINUTE, v.TimeIn, v.TimeOut) > 5
    AND v.TimeIn >= DATE_SUB(NOW(), INTERVAL 1 MONTH)
    GROUP BY m.Name, m.Rate
    ORDER BY Number_of_view DESC
    LIMIT 10;
";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top 10 Movies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-top-10-movies">
        <div class="topic-top-10-movies">
            <img src="icon/dashboard/Top 10 Movies Sign.png" alt="Top 10 Movies icon">
            <h4>Top 10 Movies</h4>
        </div>

        <div class="table-top-10">
            <table>
                <tr>
                    <th>Movie Name</th>
                    <th>Type</th>
                    <th>Rating</th>
                    <th>View</th>
                </tr>
                <?php
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td class='record-top-10'>" . htmlspecialchars($row['Name']) . "</td>
                        <td class='record-top-10'>" . htmlspecialchars($row['Genres']) . "</td>
                        <td class='record-top-10-number'>" . htmlspecialchars($row['Rate']) . "</td>
                        <td class='record-top-10-number'>" . htmlspecialchars($row['Number_of_view']) . "</td>
                    </tr>";
            }
            ?>
            </table>
        </div>
    </div>
</body>
</html>