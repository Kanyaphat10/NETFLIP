<?php
include('config.php');
session_start();

$name = $phone = $email = $website = "";
if (isset($_POST["add"])) {
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $website = $_POST["website"];

    $add = "INSERT INTO `studio`( `Name`, `Phone`, `Email`, `Website`) VALUES ('$name','$phone','$email','$website')";

    if (mysqli_query($conn, $add)) {
        $_SESSION['message'] = "Add successful";
    } else {
        $_SESSION['message'] = "Add failed: " . mysqli_error($conn);
    }

    // Redirect เพื่อป้องกันการ insert ซ้ำเมื่อ refresh
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// แสดงผล alert หลัง redirect
if (isset($_SESSION['message'])) {
    echo "<script>alert('" . $_SESSION['message'] . "');</script>";
    unset($_SESSION['message']);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Studio</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>

    <main>
        <div class="desktop-add-studio">
            <h1>Add Studio</h1>
            <form action="" method="POST">
                <div class="add-studio-info">
                    <div class="name-studio-add">
                        <label for="studio-name-info" class="label-info">Name</label>
                        <div class="studio-name-info">
                            <input type="text" id="studio_name" name="name" placeholder="Enter studio name" class="form-add-info" required />
                        </div>
                    </div>
                    <div class="Phone-studio-add">
                        <label for="studio-phone-info" class="label-info">Phone</label>
                        <div class="studio-Phone-info">
                            <input type="text" id="studio_name" name="phone" placeholder="Enter studio phone" class="form-add-info" required />
                        </div>
                    </div>
                    <div class="email-studio-add">
                        <label for="studio-email-info" class="label-info">Email</label>
                        <div class="studio-email-info">
                            <input type="text" id="studio_email" name="email" placeholder="Enter studio email" class="form-add-info" required />
                        </div>
                    </div>
                    <div class="website-studio-add">
                        <label for="studio-website-info" class="label-info">Website</label>
                        <div class="studio-website-info">
                            <input type="text" id="studio_website" name="website" placeholder="Enter studio website" class="form-add-info" required />
                        </div>
                    </div>
                    <button type="submit" name="add" class="save">Add Studio</button>
                </div>
            </form>
        </div>
    </main>
</body>

</html>