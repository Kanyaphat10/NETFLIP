<?php
include 'config.php';
session_start();

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>NETFLIP</title>

        <link rel="stylesheet" href="style.css">
    </head>

    <body class="landing-page">
        <img src="icon/decoration/loco.png" alt="loco" class="loco-netflip">
        <div class="container-text">
            <div class="content">
                <h1>WELCOME</h1>
                <p class="greeting">Greetings Lady and Gentleman to World of Movie</p>
                <a href="login.php" class="btn-landing-page">Sign In</a>
                <p class="warning">Don’t have an account? <a href="sign_up.php" class="btn-bold">Sign Up</a></p>
            </div>
        </div>
    </body>
</html>
