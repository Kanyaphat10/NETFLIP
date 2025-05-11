<?php
session_start();
include('config.php');

// ตรวจสอบว่าเมื่อผู้ใช้เลือก movieID แล้วให้บันทึกใน session
if (isset($_POST['submit'])) {
    $movie_id = $_POST['movieID'];
    
    // ตั้งค่า movie_id ใน session
    $_SESSION['movie_id'] = $movie_id;

    // รีไดเรกต์ไปที่หน้า link_page.php
    header('Location: link_movie.php');
    exit;
}

$sql = "SELECT MovieID, Name FROM movie";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Movie</title>
</head>
<body>
    <h1>Select a Movie</h1>
    <form action="" method="POST">
        <table>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><input type="radio" name="movieID" value="<?php echo $row['MovieID']; ?>" required></td>
                    <td><?php echo $row['Name']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <button type="submit" name="submit">Select Movie</button>
    </form>
</body>
</html>
