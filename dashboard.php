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
    <link rel="stylesheet" href="test.css?v=2.0">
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

            </div>
        </div>
    </main>
</body>

</html>