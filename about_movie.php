<?php
include('config.php');
session_start();

if (!isset($_SESSION['order'])) {
    $_SESSION['order'] = 'ASC';
}

// ตรวจสอบว่ามีการกดปุ่มกรองหรือไม่
if (isset($_GET['filter'])) {
    $_SESSION['order'] = ($_SESSION['order'] == 'ASC') ? 'DESC' : 'ASC';
    $filter_column = $_GET['filter'];  // เปลี่ยนจาก $_POST เป็น $_GET

    // สร้างคำสั่ง SQL ตามคอลัมน์ที่ผู้ใช้เลือกกรอง
}

$sql = "SELECT 
                studio.Name AS StudioName, 
                movie.MovieID,
                movie.Name AS MovieName, 
                list.Description AS TypeDescription, 
                episode.Ep AS EpisodeNumber, 
                episode.Description AS EpisodeDescription, 
                movie.ExpireDate
            FROM 
                studio
            JOIN 
                movie ON movie.StudioID = studio.StudioID
            JOIN 
                list ON movie.Type = list.ListID
            JOIN 
                episode ON movie.MovieID = episode.MovieID
            WHERE 
                list.ListID LIKE 'TyM%'";

if (isset($filter_column)) {  // ตรวจสอบว่า $filter_column ถูกกำหนดหรือยัง
    if ($_SESSION['order'] == 'ASC') {
        if ($filter_column == 'Studio') {
            $sql .= " ORDER BY studio.Name ASC";
        } elseif ($filter_column == 'Movie') {
            $sql .= " ORDER BY movie.Name ASC";
        } elseif ($filter_column == 'Type') {
            $sql .= " ORDER BY list.Description ASC";
        } elseif ($filter_column == 'Episode') {
            $sql .= " ORDER BY episode.Ep ASC";
        } elseif ($filter_column == 'ExpireDate') {
            $sql .= " ORDER BY movie.ExpireDate ASC";
        }
    } else {
        if ($filter_column == 'Studio') {
            $sql .= " ORDER BY studio.Name DESC";
        } elseif ($filter_column == 'Movie') {
            $sql .= " ORDER BY movie.Name DESC";
        } elseif ($filter_column == 'Type') {
            $sql .= " ORDER BY list.Description DESC";
        } elseif ($filter_column == 'Episode') {
            $sql .= " ORDER BY episode.Ep DESC";
        } elseif ($filter_column == 'ExpireDate') {
            $sql .= " ORDER BY movie.ExpireDate DESC";
        }
    }
}

// ดำเนินการคิวรี
$result = mysqli_query($conn, $sql);

// ตรวจสอบว่ามีข้อผิดพลาดในการคิวรี
if (!$result) {
    echo "Error executing query: " . mysqli_error($conn);
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Movie</title>
    <link rel="stylesheet" href="style.css">
</head>
    <body class="about-movie">
        <?php include('sidebar.html'); ?>
        <?php include('topbar.html'); ?>

        <main>
            <h1>About Movie</h1>
            <div class="desktop-about-movie">
                <div class="btn-about-movie">
                    <a href="add_movie.php">Add Movie</a>
                </div>
                <div class="table-about-movie">
                    <form action="" method="GET">
                        <table>
                            <tr>
                                <th>Studio
                                    <button type="submit" name="filter" value="Studio">
                                        <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                    </button>
                                </th>
                                <th>Movie Name
                                    <button type="submit" name="filter" value="Movie">
                                        <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                    </button>
                                </th>
                                <th>Type
                                    <button type="submit" name="filter" value="Type">
                                        <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                    </button>
                                </th>
                                <th>Episode
                                    <button type="submit" name="filter" value="Episode">
                                        <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                    </button>
                                </th>
                                <th>Description</th>
                                <th>Expire Date
                                    <button type="submit" name="filter" value="ExpireDate">
                                        <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                    </button>
                                </th>
                                <th>Action</th>
                            </tr>
                            <?php
                            // Check if the result is valid and display the rows
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>" . $row["StudioName"] . "</td>";
                                    echo "<td>" . $row["MovieName"] . "</td>";
                                    echo "<td>" . $row["TypeDescription"] . "</td>";
                                    echo "<td>" . $row["EpisodeNumber"] . "</td>";
                                    echo "<td>" . $row["EpisodeDescription"] . "</td>";
                                    echo "<td>" . $row["ExpireDate"] . "</td>";
                                    echo "<td class='layout-edit-btn'><a class='btn-edit' href='edit_movie.php?id=" . $row["MovieID"] . "'>Edit</a></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6'>No results found</td></tr>";
                            }
                            ?>
                        </table>
                    </form>

                </div>
            </div>
        </main>
    </body>

</html>