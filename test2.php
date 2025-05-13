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

if (isset($_POST['submit'])) {
    $priority = $_POST['priority'];
    $omovie_id = $_POST['OmovieID'];

    // ตรวจสอบ LinkID ของทั้ง movie_id และ omovie_id
    $linkid1 = null;
    $linkid2 = null;

    $stmt1 = $conn->prepare("SELECT LinkID FROM link WHERE MovieID = ?");
    $stmt1->bind_param("i", $movie_id);
    $stmt1->execute();
    $result1 = $stmt1->get_result();
    if ($result1->num_rows > 0) {
        $row1 = $result1->fetch_assoc();
        $linkid1 = $row1['LinkID'];
    }

    $stmt2 = $conn->prepare("SELECT LinkID FROM link WHERE MovieID = ?");
    $stmt2->bind_param("i", $omovie_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    if ($result2->num_rows > 0) {
        $row2 = $result2->fetch_assoc();
        $linkid2 = $row2['LinkID'];
    }

    if ($linkid1 && $linkid2) {
        if ($linkid1 == $linkid2) {
            echo "ทั้งสองหนังถูกลิงก์แล้วในกลุ่มเดียวกัน (LinkID: $linkid1)";
        } else {
            echo "ทั้งสองหนังถูกลิงก์คนละกลุ่ม (LinkID: $linkid1 กับ $linkid2). ควร merge หรือแจ้งเตือนผู้ดูแล.";
        }
    } elseif ($linkid1 || $linkid2) {
        // มีหนังหนึ่งเรื่องมี link แล้ว → ใช้ link เดิมลิงก์อีกเรื่อง
        $link_to_use = $linkid1 ?? $linkid2;
        $movie_to_link = $linkid1 ? $omovie_id : $movie_id;

        $stmt = $conn->prepare("INSERT INTO link (LinkID, MovieID, Priority) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $link_to_use, $movie_to_link, $priority);
        $stmt->execute();

        echo "ลิงก์หนังที่เหลือเข้ากลุ่ม LinkID: $link_to_use เรียบร้อยแล้ว";
    } else {
        // ทั้งสองยังไม่มี LinkID → สร้างใหม่
        $stmt = $conn->prepare("INSERT INTO link (MovieID, Priority) VALUES (?, ?)");
        $stmt->bind_param("ii", $movie_id, $priority);
        $stmt->execute();
        $new_linkid = $conn->insert_id;

        // อัปเดตให้ row แรกมี LinkID = ตัวเอง
        $stmt_up = $conn->prepare("UPDATE link SET LinkID = ? WHERE MovieID = ?");
        $stmt_up->bind_param("ii", $new_linkid, $movie_id);
        $stmt_up->execute();

        $oprioruty = $priority-1;
        // ลิงก์ omovie_id ด้วย LinkID เดียวกัน
        $stmt2 = $conn->prepare("INSERT INTO link (LinkID, MovieID, Priority) VALUES (?, ?, ?)");
        $stmt2->bind_param("iii", $new_linkid, $omovie_id, $oprioruty);
        $stmt2->execute();

        echo "สร้างกลุ่มใหม่และลิงก์หนังทั้งสองเรียบร้อยแล้ว (LinkID: $new_linkid)";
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
            <div class="desktop-link-movie">
                <form  method="POST"> <!-- กำหนด action ในฟอร์ม -->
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

                    
                </form>
                <div class="submit-btn">
                        <button type="submit" name="submit" class="btn-add">Link Movie</button>
                    </div>
            </div>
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
                                    echo "<div class='deco-row'>
                                    <input type='radio' name='OmovieID' value='" . $row['MovieID'] . "' required> " . $row["Name"] . "</div>";


                                }
                            } else {
                                echo "<tr><td colspan='2'>No results found</td></tr>";
                            }
                        ?>
                    </table>
                </div>
            </div>
            
        </div>
    
    
</main>

</body>
</html>