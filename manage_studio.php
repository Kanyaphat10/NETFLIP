<?php
include('config.php');
session_start();

if (!isset($_SESSION['order'])) {
    $_SESSION['order'] = 'ASC';
}

if (isset($_POST['filter'])) {
    $_SESSION['order'] = ($_SESSION['order'] == 'ASC') ? 'DESC' : 'ASC';
}

// $studio_filter = isset($_POST['studio_name']) ? $_POST['studio_name'] : '';


$sql = "SELECT StudioID, Name, Phone, Email, Website FROM studio WHERE 1=1";

// if ($studio_filter != '') {
//     $sql .= " AND Name LIKE '%$studio_filter%'";
// }

$sql .= " ORDER BY Name " . $_SESSION['order'];

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Studio</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="desktop-manage-studio">
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>

    <main>
        <h1>Manage Studio</h1>
        <div class="desktop-manage-studio">
            <div class="btn-manage-studio">
                <a href="manage_person.php" class="person">Manage Person</a>
                <a href="add_studio.php" class="studio">Add Studio</a>
            </div>
            <div class="table-manage-studio">
                <form action="" method="POST">
                    <table>
                        <tr>
                            <th>Studio Name
                                <button type="submit" name="filter">
                                    <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                </button>
                                <!-- <input type="text" name="studio_name" value="<?php echo $studio_filter; ?>" placeholder="Filter by Name"> -->
                            </th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Website</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row["Name"] . "</td>";
                                echo "<td>" . $row["Phone"] . "</td>";
                                echo "<td>" . $row["Email"] . "</td>";
                                echo "<td>" . $row["Website"] . "</td>";
                                echo "<td class='layout-edit-btn'><a class='btn-edit' href='edit_studio.php?id=" . $row["StudioID"] . "'>Edit</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>No results found</td></tr>";
                        }
                        ?>
                    </table>
                </form>
            </div>
        </div>
    </main>
</body>

</html>
