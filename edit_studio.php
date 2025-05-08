<?php
include("config.php");

$studioid = $_GET["StudioID"];
$select = "SELECT * FROM `studio` WHERE `StudioID` = '$studioid'";
$result = mysqli_query($conn, $select);
$row = mysqli_fetch_assoc($result);
$name = $row["Name"];
$phone = $row["Phone"];
$email = $row["Email"];
$website = $row["Website"];

if (isset($_POST["edit"])) {
    $name = $_POST["Name"];
    $phone = $_POST["Phone"];
    $email = $_POST["Email"];
    $website = $_POST["Website"];

    $update = "UPDATE `studio` SET`Name`='$name',`Phone`='$phone',`Email`='$email',`Website`='$website' WHERE `StudioID` = '$studioid'";

    $result = mysqli_query($conn, $update);

    if (mysqli_num_rows($result) > 0) {
    }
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
                            <input type="text" id="studio_name" name="name" placeholder="Enter studio name" class="form-add-info" value="<?php echo $name; ?>" required />
                        </div>
                    </div>
                    <div class="Phone-studio-add">
                        <label for="studio-phone-info" class="label-info">Phone</label>
                        <div class="studio-Phone-info">
                            <input type="text" id="studio_name" name="phone" placeholder="Enter studio phone" class="form-add-info" value="<?php echo $phone; ?>" required />
                        </div>
                    </div>
                    <div class="email-studio-add">
                        <label for="studio-email-info" class="label-info">Email</label>
                        <div class="studio-email-info">
                            <input type="text" id="studio_email" name="email" placeholder="Enter studio email" class="form-add-info" value="<?php echo $email; ?>" required />
                        </div>
                    </div>
                    <div class="website-studio-add">
                        <label for="studio-website-info" class="label-info">Website</label>
                        <div class="studio-website-info">
                            <input type="text" id="studio_website" name="website" placeholder="Enter studio website" class="form-add-info" value="<?php echo $website; ?>" required />
                        </div>
                    </div>
                    <button type="submit" name="add" class="save">Add Studio</button>
                </div>
            </form>
        </div>
    </main>
</body>

</html>