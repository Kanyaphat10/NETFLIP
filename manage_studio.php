<?php
include('config.php');
session_start();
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
                <a href="add_studio.php" class="studio">Add studio</a>
                <!-- <a href="add_person.php" class="person">Edit Person</a> -->
            </div>
            <div class="table-manage-person">

            </div>
        </div>
    </main>
</body>

</html>