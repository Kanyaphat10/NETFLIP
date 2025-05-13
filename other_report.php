<?php
include('config.php');
session_start();

$createdFile = "";

if (isset($_GET['report_type'])) {  // Check if report_type is set
    $reportType = $_GET['report_type'];  // Get report type from the button clicked
    
    // Create a file only if a specific report is requested
    if ($reportType == "report6") {
        // Query 1
        $sql1 = "SELECT l.Description,
                        (SELECT COUNT(c.CustomerID)
                         FROM Customer c
                         WHERE c.Country = l.ListID) AS Number_of_user
                  FROM List l
                  WHERE l.ListID LIKE 'Cou%'
                  ORDER BY Number_of_user DESC";
        $result1 = $conn->query($sql1);
        $header = ['Description', 'Number_of_user'];
        $rows = [];
        while ($row = $result1->fetch_assoc()) {
            $rows[] = [$row['Description'], $row['Number_of_user']];
        }
    } elseif ($reportType == "report2") {
        // Query 2
        $sql2 = "SELECT m.Name, COUNT(v.CustomerID) AS Number_of_view
                 FROM Movie m LEFT JOIN View v ON v.MovieID = m.MovieID
                 WHERE v.MovieID IS NULL OR TIMESTAMPDIFF(MINUTE, v.TimeIn, v.TimeOut) > 5
                 GROUP BY m.Name
                 HAVING Number_of_view < (SELECT COUNT(*) FROM Customer) * 0.05
                 ORDER BY Number_of_view ASC";
        $result2 = $conn->query($sql2);
        $header = ['Movie Name', 'Number_of_view'];
        $rows = [];
        while ($row = $result2->fetch_assoc()) {
            $rows[] = [$row['Name'], $row['Number_of_view']];
        }
    } elseif ($reportType == "report3") {
        // Query 3
        $sql3 = "SELECT MovieID, Name, ExpireDate,
                        TIMESTAMPDIFF(MONTH, NOW(), ExpireDate) AS Remaining_time_Month,
                        DATEDIFF(ExpireDate, CURDATE()) AS Remaining_time_days
                  FROM Movie
                  WHERE TIMESTAMPDIFF(MONTH, NOW(), ExpireDate) < 3
                  ORDER BY Remaining_time_days ASC";
        $result3 = $conn->query($sql3);
        $header = ['MovieID', 'Name', 'ExpireDate', 'Remaining_time_Month', 'Remaining_time_days'];
        $rows = [];
        while ($row = $result3->fetch_assoc()) {
            $rows[] = [$row['MovieID'], $row['Name'], $row['ExpireDate'], $row['Remaining_time_Month'], $row['Remaining_time_days']];
        }
    } elseif ($reportType == "report1") {
        // Query 4
        $sql4 = "SELECT c.CustomerID, c.Username, MAX(h.TimeView) AS Last_View_Time
                 FROM Customer AS c LEFT JOIN History AS h ON c.CustomerID = h.CustomerID
                 WHERE c.Status = 1
                 GROUP BY c.CustomerID, c.Username
                 HAVING MAX(h.TimeView) IS NULL OR TIMESTAMPDIFF(MONTH, NOW(), MAX(h.TimeView)) > 1";
        $result4 = $conn->query($sql4);
        $header = ['CustomerID', 'Username', 'Last_View_Time'];
        $rows = [];
        while ($row = $result4->fetch_assoc()) {
            $rows[] = [$row['CustomerID'], $row['Username'], $row['Last_View_Time']];
        }
    } elseif ($reportType == "report5") {
        // Query 5
        $sql5 = "SELECT s.Name,
                        (SELECT COUNT(m.MovieID)
                         FROM Movie m WHERE s.StudioID = m.StudioID) AS COUNT_of_movie
                  FROM Studio s
                  ORDER BY COUNT_of_movie DESC";
        $result5 = $conn->query($sql5);
        $header = ['Studio Name', 'COUNT_of_movie'];
        $rows = [];
        while ($row = $result5->fetch_assoc()) {
            $rows[] = [$row['Name'], $row['COUNT_of_movie']];
        }
    } elseif ($reportType == "report4") {
        // Query 6
        $sql6 = "SELECT m.Name, COUNT(f.CustomerID) AS Count_of_favorite_movie
                 FROM Movie m LEFT JOIN FavoriteMovie f ON m.MovieID = f.MovieID
                 GROUP BY m.Name
                 ORDER BY Count_of_favorite_movie DESC";
        $result6 = $conn->query($sql6);
        $header = ['Movie Name', 'Count_of_favorite_movie'];
        $rows = [];
        while ($row = $result6->fetch_assoc()) {
            $rows[] = [$row['Name'], $row['Count_of_favorite_movie']];
        }
    }

    // Check if there are rows to write to the CSV file
    if (!empty($rows)) {
        $directory = "files";
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        // Create CSV filename with timestamp
        $filename = $directory . "/report_" . $reportType . "_" . date("Ymd_His") . ".csv";

        // Open file for writing
        $file = fopen($filename, "w");

        if ($file === false) {
            echo "Failed to create file.";
            exit;
        }

        // Write header to CSV
        fputcsv($file, $header);

        // Write data rows to CSV
        foreach ($rows as $row) {
            fputcsv($file, $row);
        }

        // Close the file
        fclose($file);

        // Set the filename for the download
        $createdFile = $filename;

        // Automatically force the download
        header('Content-Type: application/csv');
        header('Content-Disposition: attachment; filename="' . basename($createdFile) . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // Output the file content
        readfile($createdFile);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Other Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body >
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>

    <main>
        <h1>Other Report</h1>
        <div class="desktop-other-report">
            <form action="" method="GET">
                <table>
                    <tr class="title-report">
                        <th>Name Report</th>
                        <th>Download</th>
                    </tr>
                    <tr>
                        <td>Customers who haven’t watched a movie in a month or more</td>
                        <td class="btn-file"><a href="other_report.php?create_file=true&report_type=report1" >file</a></td>
                    </tr>

                    <tr>
                        <td>Movies that less than 5% of viewers have seen</td>
                        <td class="btn-file"><a href="other_report.php?create_file=true&report_type=report2">file</a></td>
                    </tr>
                    <tr>
                        <td>Movies whose contracts will expire within the next 3 months</td>
                        <td class="btn-file"><a href="other_report.php?create_file=true&report_type=report3">file</a></td>
                    </tr>
                    <tr>
                        <td>Number of users who marked a movie as favorite</td>
                        <td class="btn-file"><a href="other_report.php?create_file=true&report_type=report4">file</a></td>
                    </tr>
                    <tr>
                        <td>The number of movies in each studio</td>
                        <td class="btn-file"><a href="other_report.php?create_file=true&report_type=report5">file</a></td>
                    </tr>
                    <tr>
                        <td>The number of users in each country</td>
                        <td class="btn-file"><a href="other_report.php?create_file=true&report_type=report6">file</a></td>
                    </tr>
                    <tr class="temp">
                        <td>
                        </td>
                        <td>

                        </td>
                    </tr>

                </table>
            </form>

        
        </div>
    </main>
</body>
</html>
