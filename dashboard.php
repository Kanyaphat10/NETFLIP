<?php
    include('config.php');
    session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

    <body class="dashboard">
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>

        <main>
            <h1>Dashboard</h1>
            <div class="desktop-dashboard">
                <?php include('top_category.php'); ?>
                <div class="dashboard-report-from-user">
                    <div class="topic-report">
                        <img src="icon/dashboard/Report Icon.png" alt="Report icon">
                        <h4>Report from User</h4>
                    </div>
                    <div class="table-report">
                        <?php include('report_from_user.php');?>
                        <!-- <table>
                            <tr>
                                <td><img src="icon/Customer.png" alt="customer icon"></td>
                                <td>Good Movie</td>
                                <td><a href="">Edited</a></td>
                                <td><button><img src="icon/delete.png" alt="delete icon"></button></td>
                            </tr>
                            <tr>
                                <td><img src="icon/Customer.png" alt="customer icon"></td>
                                <td>Good Movie</td>
                                <td><a href="">Edited</a></td>
                                <td><button><img src="icon/delete.png" alt="delete icon"></button></td>
                            </tr>
                            <tr>
                                <td><img src="icon/Customer.png" alt="customer icon"></td>
                                <td>Good Movie</td>
                                <td><a href="">Edited</a></td>
                                <td><button><img src="icon/delete.png" alt="delete icon"></button></td>
                            </tr>
                            <tr>
                                <td><img src="icon/Customer.png" alt="customer icon"></td>
                                <td>Good Movie</td>
                                <td><a href="">Edited</a></td>
                                <td><button><img src="icon/delete.png" alt="delete icon"></button></td>
                            </tr>
                            <tr>
                                <td><img src="icon/Customer.png" alt="customer icon"></td>
                                <td>Good Movie</td>
                                <td><a href="">Edited</a></td>
                                <td><button><img src="icon/delete.png" alt="delete icon"></button></td>
                            </tr> 
                        </table> -->
                    </div>
                </div>
                <div class="dashboard-subscriptions">
                    <div class="topic-subscriptions">
                        <img src="icon/dashboard/Subscriptions Icon.png" alt="Subscriptions icon">
                        <h4>Subscriptions</h4>
                    </div>
                        
                    <div>

                    </div>
                    <div>
                    <?php include('subscription.php');?>
                    </div>
                </div>
                <?php include('top_10_movie.php');?>
                <div class="dashboard-age-range">
                    <div class="topic-age-range">
                        <img src="icon/dashboard/Age Range Icon.png" alt="Age Range icon">
                        <h4>Age Range</h4>
                    </div>
                    <div>
                        <?php include('age_range.php');?>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>