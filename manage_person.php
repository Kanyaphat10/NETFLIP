<?php
include('config.php');
session_start();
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
                <!-- <a href="add_person.php" class="person">Edit Person</a> -->
            </div>
            <div class="table-manage-person">

            </div>
        </div>
    </main>
</body>

</html>