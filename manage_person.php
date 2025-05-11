<?php
include('config.php');
session_start();
if (!isset($_SESSION['order'])) {
    $_SESSION['order'] = 'ASC';
}
if (isset($_POST['filter'])) {
    // Toggle order
    $_SESSION['order'] = ($_SESSION['order'] == 'ASC') ? 'NONE' : 'ASC';
}
  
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
                <form action="" method="POST">
                    <table>
                        <tr>
                            <th>Fistname
                                <button type="submit" name="filter">
                                    <img src="icon/mdi_filter-outline.png" alt="filter-icon">
                                </button>
                            </th>
                            <th>Middlename</th>
                            <th>Lastname</th>
                            <th>Birthdate</th>
                            <th>Gender</th>
                            <th>Studio</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        if ($_SESSION['order'] == 'ASC') {
                            $sql = "SELECT person.PersonID, Firstname, Middlename, Lastname, Birthdate, Gender, studio.Name FROM person LEFT JOIN studio ON person.StudioID = studio.StudioID ORDER BY Name ASC";
                        } else {
                            $sql = "SELECT person.PersonID, Firstname, Middlename, Lastname, Birthdate, Gender, studio.Name FROM person LEFT JOIN studio ON person.StudioID = studio.StudioID";
                        }
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row["Firstname"] . "</td>";
                                echo "<td>" . $row["Middlename"] . "</td>";
                                echo "<td>" . $row["Lastname"] . "</td>";
                                echo "<td>" . $row["Birthdate"] . "</td>";
                                echo "<td>" . $row["Gender"] . "</td>";
                                echo "<td>" . $row["Name"] . "</td>";
                                echo "<td><a href='edit_studio.php?id=" . $row["PersonID"] . "'>Edit</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No results found</td></tr>";
                        }
                        ?>
                    </table>
                </form>
            </div>
        </div>
    </main>
</body>

</html>