<?php
include('config.php');
session_start();

if (isset($_GET["id"])) {
    $subscriptionid = $_GET["id"];

    $sql = "SELECT * FROM package WHERE StudioID = '$subscriptionid'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $Name_of_package = $row["Name_of_package"];
        $Duration = $row["Duration"];
        $Cost = $row["Cost"];
        $Description = $row["Description"];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php include('sidebar.html'); ?>
<?php include('topbar.html'); ?>

<form action="" method="OST">
    
    <div class="name-studio-add">
                        <label for="studio-name-info" class="label-info">Name</label>
                        <div class="studio-name-info">
                        <input type="radio" name="package"  class="form-add-info" value="<?php echo htmlspecialchars($name); ?>" required />
                        </div>
                    </div>
</form>
</body>
</html>