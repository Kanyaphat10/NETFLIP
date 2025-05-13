<?php
include('config.php');
session_start();

if (isset($_SESSION['movie_id'])) {
    $movie_id = $_SESSION['movie_id'];

    $sql = "SELECT Name FROM movie WHERE MovieID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $movie_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $movie_name = $row['Name'];
    } else {
        echo "Movie not found.";
        exit;
    }
} else {
    echo "No movie ID found in session.";
    exit;
}

if(isset($_POST['submit'])){
    if(isset($_POST['priority'])){
        $priority = $_POST['priority']; 
        if($priority == 1){
            $stmt = $conn->prepare("INSERT INTO link (MovieID, Priority) VALUES (?, ?)");
            $stmt->bind_param("ii", $movie_id, 1); 
            $stmt->execute();
        }
        else{
            if(isset($_POST['OmovieID'])){
                $omovie_id = $_POST['OmovieID'];

                $linkid = null;

                $stmt = $conn->prepare("SELECT LinkID FROM link WHERE MovieID = ?");
                $stmt->bind_param("i", $omovie_id);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $row2 = $result->fetch_assoc();
                    $linkid = $row['LinkID'];
                }

                if($linkid){
                    $query = "SELECT MAX(Priority) AS max_priority FROM link WHERE LinkID = ?";
                    $query->bind_param("i", $linkid);
                    $query->execute();
                    $result = $stmt->get_result();
                    $row = $result->fetch_assoc();
                    $linkIDgroup = $row['max_priority'] + 1;

                    $stmt = $conn->prepare("INSERT INTO link (LinkID, MovieID, Priority) VALUES (?, ?, ?)");
                    $stmt->bind_param("iii", $linkid, $movie_id, $linkIDgroup);
                    $stmt->execute();
                }
            }
        }
    }
}
?>
