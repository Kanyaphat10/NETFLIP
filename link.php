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
            $stmt->bind_param("ii", $movie_id, $priority); 
            $stmt->execute();
            header('location: about_movie.php');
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
                    $row = $result->fetch_assoc();
                    $linkid = $row['LinkID'];
                }

                if($linkid){
                    $query = $conn->prepare("SELECT MAX(Priority) AS max_priority FROM link WHERE LinkID = ?");
                    $query->bind_param("i", $linkid);
                    $query->execute();
                    $result = $query->get_result();
                    $row = $result->fetch_assoc();
                    $linkIDgroup = $row['max_priority'] + 1;

                    $stmt = $conn->prepare("INSERT INTO link (LinkID, MovieID, Priority) VALUES (?, ?, ?)");
                    $stmt->bind_param("iii", $linkid, $movie_id, $linkIDgroup);
                    $stmt->execute();
                    header('location: about_movie.php');
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Movie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>
    <main>
        <h1>Link Movie</h1>
        <div class="link-main">
            <form method="POST">
                <div class="link-info">
                    <div class="info-link-name">
                        <label for="link-name-info" class="label-info">Movie Name</label>
                        <div class="movie-name-link">
                            <input type="text" name="name" class="form-add-info" value="<?php echo htmlspecialchars($movie_name); ?>" readonly />
                        </div>
                    </div>
                    <div class="info-link-priority">
                        <label for="link-priority-info" class="label-info">Priority</label>
                        <div class="movie-priority-link">
                            <input type="number" name="priority" class="form-add-info" required />
                        </div>
                    </div>
                </div>

                <!-- Table สำหรับเลือก movie ที่จะลิงก์ -->
                <div class="layout-table">
                    <div class="movie-linked">
                        <h1>Linked Movie Name</h1>
                    </div>
                    <div class="table-link-movie">
                        <table>
                            <?php
                                $sql = "SELECT MovieID, Name FROM movie WHERE MovieID != ?";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("i", $movie_id);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<div class='deco-row'><input type='radio' name='OmovieID' value='" . $row['MovieID'] . "'> " . $row["Name"] . "</div>";
                                    }
                                } else {
                                    echo "<tr><td colspan='2'>No results found</td></tr>";
                                }
                            ?>
                        </table>
                    </div>
                </div>

                <!-- ปุ่ม Submit -->
                <div class="submit-btn">
                    <button type="submit" name="submit" class="btn-add">Link Movie</button>
                </div>
            </form>

        </div>
    
    
</main>

</body>
</html>