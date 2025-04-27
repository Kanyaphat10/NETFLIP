<?php
    $conn = mysqli_connect("localhost", "root", "", "NETFLIP");
    if(!($conn)){
        echo "Connection not established";
    }
?>