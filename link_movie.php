<?php
include('config.php');
session_start();

// ตรวจสอบว่ามี movie_id ใน session หรือไม่
if (isset($_SESSION['movie_id'])) {
    $movie_id = $_SESSION['movie_id'];

    // ดึงข้อมูลหนังจากฐานข้อมูลที่มี movie_id ตรงกับ session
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

if (isset($_POST['submit'])) {
    // Get priority from the form
    $priority = $_POST['priority'];

    // ตรวจสอบว่ามีข้อมูลเกี่ยวกับ movie นี้ในตาราง link หรือไม่
    $select = "SELECT LinkID FROM link WHERE MovieID = ?";
    $stmt_select = $conn->prepare($select);
    $stmt_select->bind_param("i", $movie_id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();

    if (mysqli_num_rows($result) > 0) {
        // หากมีข้อมูลแล้ว ให้ดึง LinkID มา
        $row = mysqli_fetch_assoc($result);
        $linkid = $row["LinkID"];
        echo "Movie is already linked with LinkID: $linkid";
        $sql = "INSERT INTO link (LinkID, MovieID, Priority) VALUES ?, (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii",$linkid, $movie_id, $priority);
        $stmt->execute();
    } else {
        // หากยังไม่มีข้อมูลในตาราง link ให้เพิ่มข้อมูลใหม่
        $sql = "INSERT INTO link (MovieID, Priority) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $movie_id, $priority);
        $stmt->execute();

        echo "Movie linked successfully.";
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
        <div class="desktop-link-movie">
            <form action="" method="POST">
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
<!--                     
                    <div class="info-link-name">
                        <label for="link-ename-info" class="label-info">Linked Movie</label>
                        <div class="movie-bname-link">
                            <input type="text" name="bname" class="form-add-info" required />
                        </div>
                    </div> -->
                </div>
                
                <div class="movie-linked">
                    <table id="table">
                        <?php
                        $sql = "SELECT MovieID, Name FROM movie WHERE MovieID != ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $movie_id);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><input type='radio' name='movieID' value='" . $row['MovieID'] . "' required></td>";
                                echo "<td>" . $row["Name"] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='2'>No results found</td></tr>";
                        }
                        ?>
                    </table>
                </div>

                <div class="submit-btn">
                    <button type="submit" name="submit">Link Movie</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
