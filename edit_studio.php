<?php
include('config.php');
session_start();

$studioid = $name = $email = $phone = $website = "";

if (isset($_GET["id"])) {
    $studioid = $_GET["id"];

    // ดึงข้อมูลจากฐานข้อมูลโดยใช้ StudioID
    $sql = "SELECT Name, Phone, Email, Website FROM studio WHERE StudioID = '$studioid'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $name = $row["Name"];
        $phone = $row["Phone"];
        $email = $row["Email"];
        $website = $row["Website"];
    }
}

if (isset($_POST["edit"])) {
    // รับค่าจากฟอร์ม
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $website = $_POST["website"];

    // อัปเดตข้อมูลในฐานข้อมูล
    $update = "UPDATE studio SET Name='$name', Phone='$phone', Email='$email', Website='$website' WHERE StudioID = '$studioid'";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Update successful'); window.location.href='manage_studio.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Studio</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>

    <main>
        <div class="desktop-add-studio">
            <h1>Edit Studio</h1>
            <form action="edit_studio.php?id=<?php echo $studioid; ?>" method="POST">
                <div class="add-studio-info">
                    <div class="name-studio-add">
                        <label for="studio-name-info" class="label-info">Name</label>
                        <div class="studio-name-info">
                            <input type="text" name="name" class="form-add-info" value="<?php echo htmlspecialchars($name); ?>" required />
                        </div>
                    </div>
                    <div class="Phone-studio-add">
                        <label for="studio-phone-info" class="label-info">Phone</label>
                        <div class="studio-Phone-info">
                            <input type="number" name="phone" class="form-add-info" value="<?php echo htmlspecialchars($phone); ?>" required />
                        </div>
                    </div>
                    <div class="email-studio-add">
                        <label for="studio-email-info" class="label-info">Email</label>
                        <div class="studio-email-info">
                            <input type="text" name="email" class="form-add-info" value="<?php echo htmlspecialchars($email); ?>" required />
                        </div>
                    </div>
                    <div class="website-studio-add">
                        <label for="studio-website-info" class="label-info">Website</label>
                        <div class="studio-website-info">
                            <input type="text" name="website" class="form-add-info" value="<?php echo htmlspecialchars($website); ?>" required />
                        </div>
                    </div>
                    <button type="submit" class="edit" name="edit">Edit Studio</button>
                </div>
            </form>
        </div>
    </main>
</body>

</html>