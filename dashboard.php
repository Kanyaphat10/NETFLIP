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
                <div class="dashboard-box-categories">
                    <div class="topic">
                        <img src="icon/dashboard/Top categories Icon.png" alt="Top Categories icon">
                        <h4>Top Categories</h4>
                    </div>
                    <div class="rank first">
                        <img src="icon/dashboard/Star Icon.png" alt="Star icon">
                        <h5>Rank#1 DRAMA 40%</h5>
                    </div>
                    <div class="rank-other">
                        <h5>Rank#2 Horror 15%</h5>
                    </div>
                    <div class="rank-other">
                        <h5>Rank#3 Sci-Fi 7%</h5>
                    </div>
                </div>
                <div class="dashboard-report-from-user">
                    <div class="topic-report">
                        <img src="icon/dashboard/Report Icon.png" alt="Report icon">
                        <h4>Report from User</h4>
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

                    </div>
                </div>
                <div class="dashboard-top-10-movies">
                    <div class="topic-top-10-movies">
                        <img src="icon/dashboard/Top 10 Movies Sign.png" alt="Top 10 Movies icon">
                        <h4>Top 10 Movies</h4>
                    </div>
                    <div>

                    </div>
                </div>
                <div class="dashboard-age-range">
                    <div class="topic-age-range">
                        <img src="icon/dashboard/Age Range Icon.png" alt="Age Range icon">
                        <h4>Age Range</h4>
                    </div>
                    <div>
css/style.css
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>