<?php
include('config.php');
session_start();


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
                    <a href="edit_movie.php">Edit Movie</a>
                </div>
                <div class="table-about-movie">
                    
                </div>
            </div>
        </main>
    </body>

</html>