<?php
include('config.php');
if (session_status() == PHP_SESSION_NONE) {
    session_start(); // Start the session if not already started
}

if (!isset($_SESSION['order'])) {
    $_SESSION['order'] = 'ASC';  // Default sorting order
}

// ตรวจสอบว่ามีการกดปุ่มกรองหรือไม่
$filter_column = 'Number_of_view';  // Default sorting column
$limit = 10; // Default to top 10

// ตรวจสอบค่าจาก dropdown ว่าผู้ใช้เลือกอะไร
if (isset($_GET['filter'])) {
    $filter_option = $_GET['filter'];  // Get the filter option

    // เปลี่ยนการแสดงผลตามตัวเลือกที่เลือก
    if ($filter_option == 'top') {
        $order = 'DESC';  // Top 10 (most viewed)
    } elseif ($filter_option == 'lower') {
        $order = 'ASC';  // Lower 10 (least viewed)
    }
} else {
    // Default to Top 10
    $order = 'DESC';
}

$sql = "
        SELECT
            m.Name,
            m.Rate,
            GROUP_CONCAT(DISTINCT l.Description SEPARATOR ', ') AS Genres,
            COUNT(*) AS Number_of_view
        FROM View v
        LEFT JOIN Movie m ON v.MovieID = m.MovieID
        LEFT JOIN movie_genre mg ON m.MovieID = mg.MovieID
        LEFT JOIN List l ON mg.Genre = l.ListID
        WHERE TIMESTAMPDIFF(MINUTE, v.TimeIn, v.TimeOut) > 5
        AND v.TimeIn >= DATE_SUB(NOW(), INTERVAL 1 MONTH)
        GROUP BY m.Name, m.Rate
        ORDER BY Number_of_view $order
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

        <div class="sort-buttons">
            <!-- Dropdown for selecting Top 10 or Lower 10 -->
            <form action="" method="GET">
                <select name="filter" onchange="this.form.submit()">
                    <option value="top" <?php echo (isset($filter_option) && $filter_option == 'top') ? 'selected' : ''; ?>>Top 10</option>
                    <option value="lower" <?php echo (isset($filter_option) && $filter_option == 'lower') ? 'selected' : ''; ?>>Lower 10</option>
                </select>
            </form>
        </div>

        <div class="table-top-10">
            <table>
                <tr>
                    <th>Movie Name</th>
                    <th>Genres</th>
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
