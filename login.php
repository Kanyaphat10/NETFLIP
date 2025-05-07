<?php
    include('config.php');
    session_start();
    
    // $msg='';
    if(isset($_POST['submit'])){
        $username = $_POST['username'];
        $password = $_POST['password'];

        $select = "SELECT * FROM `admin` WHERE username = '$username' AND password = '$password'";
        $select_user = mysqli_query($conn, $select);
        if(mysqli_num_rows($select_user) > 0){
            $row = mysqli_fetch_assoc($select_user); // ดึงข้อมูลผู้ใช้มา
            $_SESSION['username'] = $row['username']; // เซ็ตค่า session
            header('location: dashboard.php');
        } else {
            echo "Incorrect email or password!";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="style.css">
</head>
<body class ="login-page">
    <img src="icon/decoration/loco.png" alt="loco" class="loco-netflip">
    <!-- <div class="cloud-group">
        <img src="icon/decoration/Dec_ Login5.png" alt="cloud" class="cloud-1">
        <img src="icon/decoration/Dec_ Login6.png" alt="cloud" class="cloud-2">
        <img src="icon/decoration/Dec_ Login1.png" alt="movie" class="movie-1">
        <img src="icon/decoration/Dec_ Login2.png" alt="movie" class="movie-2">
        <img src="icon/decoration/Dec_ Login3.png" alt="movie" class="movie-3">
        <img src="icon/decoration/Dec_ Login4.png" alt="movie" class="movie-4">
    </div> -->
    <div class="form">
        <div class="form-layout">
            <form action="" method="post">
                <h2>Sign in</h2>
                <label for="username" class="username">Username</label>
                <div class="form-input">
                    <input type="text" id="username" name="username" placeholder="Enter your username" class="form-control" required />
                </div >
                <label for="password" class="password">Password</label>
                <div class="form-input">
                    <input type="password" id="password" name="password" placeholder="Enter your password" class="form-control" required />
                </div>
                <div class="checkbox-input">
                    <label for="remember" class="remember">
                        <input type="checkbox" id="remember" name="remember" class="checkbox" /> Remember For 30 Days
                    </label>
                    <a href="#" class="forgot">Forgot Password?</a>
                </div>
                <button class="btn-login" name="submit">Login</button>
            </div>
        </div>
    </body>
</html>

