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

<body>
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>

    <main>
        <h1>Add Person</h1>
        <div class="desktop-add-person">
        <div class="add-person-info">

        </div>
        <div class="search-studio">
            <div class="top">
                <h1>Studio Name</h1>
            </div>
            <div class="bottom">

            </div>
        </div>
       </div>
    </main>
</body>

</html>