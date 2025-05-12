<?php
include('config.php');
session_start();

if (!isset($_SESSION['order'])) {
    $_SESSION['order'] = 'ASC';
}

if (isset($_GET['filter'])) {
    $_SESSION['order'] = ($_SESSION['order'] == 'ASC') ? 'DESC' : 'ASC';
    $filter_column = $_GET['filter'];  // เปลี่ยนจาก $_POST เป็น $_GET

    // สร้างคำสั่ง SQL ตามคอลัมน์ที่ผู้ใช้เลือกกรอง
}
// $firstname_filter = isset($_GET['firstname']) ? $_GET['firstname'] : '';
// $middlename_filter = isset($_GET['middlename']) ? $_GET['middlename'] : '';
// $lastname_filter = isset($_GET['lastname']) ? $_GET['lastname'] : '';
// $gender_filter = isset($_GET['gender']) ? $_GET['gender'] : '';
// $studio_filter = isset($_GET['studio']) ? $_GET['studio'] : '';

$sql = "SELECT person.PersonID, Firstname, Middlename, Lastname, Birthdate, list.Description AS Gender, studio.Name
FROM person 
LEFT JOIN studio ON person.StudioID = studio.StudioID  
JOIN list ON person.Gender = list.ListID
WHERE list.ListID LIKE 'Gen%'";


// if ($firstname_filter != '') {
//     $sql .= " AND Firstname LIKE '%$firstname_filter%'";
// }
// if ($middlename_filter != '') {
//     $sql .= " AND Middlename LIKE '%$middlename_filter%'";
// }
// if ($lastname_filter != '') {
//     $sql .= " AND Lastname LIKE '%$lastname_filter%'";
// }
// if ($gender_filter != '') {
//     $sql .= " AND Gender LIKE '%$gender_filter%'";
// }
// if ($studio_filter != '') {
//     $sql .= " AND studio.Name LIKE '%$studio_filter%'";
// }


if (isset($filter_column)) {  // ตรวจสอบว่า $filter_column ถูกกำหนดหรือยัง
    if ($_SESSION['order'] == 'ASC') {
        if ($filter_column == 'Firstname') {
            $sql .= " ORDER BY person.Firstname ASC";
        } elseif ($filter_column == 'Middlename') {
            $sql .= " ORDER BY person.Middlename ASC";
        } elseif ($filter_column == 'Lastname') {
            $sql .= " ORDER BY person.Lastname ASC";
        } elseif ($filter_column == 'Gender') {
            $sql .= " ORDER BY person.Gender ASC";
        } elseif ($filter_column == 'studio') {
            $sql .= " ORDER BY studio.Name ASC";
        }
    } else {
        if ($filter_column == 'Firstname') {
            $sql .= " ORDER BY person.Firstname DESC";
        } elseif ($filter_column == 'Middlename') {
            $sql .= " ORDER BY person.Middlename DESC";
        } elseif ($filter_column == 'Lastname') {
            $sql .= " ORDER BY person.Lastname DESC";
        } elseif ($filter_column == 'Gender') {
            $sql .= " ORDER BY person.Gender DESC";
        } elseif ($filter_column == 'studio') {
            $sql .= " ORDER BY studio.Name DESC";
        }
    }
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Person</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="desktop-manage-person">
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>

    <main>
        <h1>Manage Person</h1>
        <div class="desktop-manage-person">
            <div class="btn-manage-person">
                <a href="manage_studio.php" class="studio">Manage Studio</a>
                <a href="add_person.php" class="person">Add Person</a>
            </div>
            <div class="table-manage-person">
                <form action="" method="GET">
                    <table>
                        <tr>
                            <th>Firstname
                                <button type="submit" name="filter" value="Firstname">
                                    <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                </button>
                                <!-- <input type="text" name="firstname" value="<?php echo $firstname_filter; ?>" placeholder="Filter Firstname"> -->
                            </th>
                            <th>Middlename
                                <button type="submit" name="filter" value="Middlename">
                                    <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                </button>
                                <!-- <input type="text" name="middlename" value="<?php echo $middlename_filter; ?>" placeholder="Filter Middlename"> -->
                            </th>
                            <th>Lastname
                                <button type="submit" name="filter" value="Lastname">
                                    <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                </button>
                                <!-- <input type="text" name="lastname" value="<?php echo $lastname_filter; ?>" placeholder="Filter Lastname"> -->
                            </th>
                            <th>Birthdate</th>
                            <th>Gender
                                <button type="submit" name="filter" value="Gender">
                                    <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                </button>
                                <!-- <input type="text" name="gender" value="<?php echo $gender_filter; ?>" placeholder="Filter Gender"> -->
                            </th>
                            <th>Studio
                                <button type="submit" name="filter" value="studio">
                                    <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                </button>
                                <!-- <input type="text" name="studio" value="<?php echo $studio_filter; ?>" placeholder="Filter Studio"> -->
                            </th>
                            <th>Action</th>
                        </tr>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row["Firstname"] . "</td>";
                                echo "<td>" . $row["Middlename"] . "</td>";
                                echo "<td>" . $row["Lastname"] . "</td>";
                                echo "<td>" . $row["Birthdate"] . "</td>";
                                echo "<td>" . $row["Gender"] . "</td>";
                                echo "<td>" . $row["Name"] . "</td>";
                                echo "<td class='layout-edit-btn'><a class='btn-edit' href='edit_person.php?id=" . $row["PersonID"] . "'>Edit</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7'>No results found</td></tr>";
                        }
                        ?>
                    </table>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
