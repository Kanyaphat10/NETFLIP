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
<body class="sidebar">
    <nav id="desktop-nav">
        <div>
            <ul class="nav-links">
                <li>
                    <!-- <a href="profile.php"> -->
                        <img src="icon/sidebar/Admin Profile_ Night.png" alt="Profile Icon" class="nav-icon-profile"> 
                        <!-- Profile -->
                    <!-- </a> -->
                </li>
                <li>
                    <a href="dashboard.php">
                        <img src="icon/sidebar/Home Button_ Night.png" alt="Manage Person Icon" class="nav-icon" onmouseover="this.src='icon/hover/Home Button_ Night [H].png'"   onmouseout="this.src='icon/sidebar/Home Button_ Night.png'">
                         <!-- Home -->
                    </a>
                </li>
                <li>
                    <a href="manage_studio.php">
                        <img src="icon/sidebar/Edit Button_ Night.png" alt="Profile Icon" class="nav-icon" <img src="icon/sidebar/basil_file-user-outline.png" alt="Manage Person Icon" class="nav-icon" onmouseover="this.src='icon/hover/Edit Button_Night [H].png'"   onmouseout="this.src='icon/sidebar/Edit Button_ Night.png'">
                         <!-- Edit -->
                    </a>
                </li>
                <li>
                    <!-- <a href="manage_person.php"> -->
                            <img src="icon/hover/basil_file-user-outline [H].png" alt="Manage Person Icon" class="nav-icon-h"> 
                        <!-- Manage Person -->
                    <!-- </a> -->
                </li>
                <li>
                    <a href="about_movie.php">
                        <img src="icon/sidebar/bx_camera-movie.png" alt="About Movie Icon" class="nav-icon" <img src="icon/sidebar/bx_camera-movie.png" alt="About Movie Icon" class="nav-icon" onmouseover="this.src='icon/hover/bx_camera-movie [H].png'"   onmouseout="this.src='icon/sidebar/bx_camera-movie.png'">
                        <!-- About Movie -->
                        </a>
                </li>
                <li>
                    <a href="other_report.php">
                        <img src="icon/sidebar/Other Report Button_ Night.png" alt="Other Report Icon" class="nav-icon" onmouseover="this.src='icon/hover/Other report Button_ Night [H].png'"   onmouseout="this.src='icon/sidebar/Other Report Button_ Night.png'">
                        <!-- Other Report -->
                    </a>
                </li>
                <li>
                    <a href="manage_user.php">
                            <img src="icon/sidebar/Manage User Button_ Night.png" alt="Profile Icon" class="nav-icon" onmouseover="this.src='icon/hover/Manage User Button_ Night [H].png'"   onmouseout="this.src='icon/sidebar/Manage User Button_ Night.png'"> 
                            <!-- Manage User -->
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</body>
<!-- <body>
    <div class="user-page">
        <h2>Welcome to Admin page!</h2>
        <p>Admin : <span><?php echo $_SESSION['username'];?></span></p>
        <a href="logout.php"><button class="btn font-weight-bold">Logout</button></a>
    </div>
</body> -->
</html>