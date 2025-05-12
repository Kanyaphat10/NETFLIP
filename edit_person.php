<?php
include('config.php');
session_start();

$personid = $fname = $mname = $lname = $bdate = $gender = $studioid = "";

if (isset($_GET["id"])) {
    $personid = $_GET["id"];

    // ดึงข้อมูลจากฐานข้อมูลโดยใช้ PersonID
    $sql = "SELECT Firstname, Middlename, Lastname, Birthdate, Gender, StudioID FROM person WHERE PersonID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $personid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $fname = $row["Firstname"];
        $mname = $row["Middlename"];
        $lname = $row["Lastname"];
        $bdate = $row["Birthdate"];
        $gender = $row["Gender"];
        $studioid = $row["StudioID"];
    }
    $stmt->close();
}

if (isset($_POST["edit"])) {
    // รับค่าจากฟอร์ม
    $fname = $_POST['fname'] ?? '';
    $mname = $_POST['mname'] ?? '';
    $lname = $_POST['lname'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $gender = $_POST['Gender'] ?? '';
    $studio = $_POST['studio'] ?? '';

    // อัปเดตข้อมูลในฐานข้อมูล
    $update = $conn->prepare("UPDATE person SET Firstname=?, Middlename=?, Lastname=?, Birthdate=?, Gender=?, StudioID=? WHERE PersonID = ?");
    $update->bind_param("ssssssi", $fname, $mname, $lname, $birthdate, $gender, $studio, $personid);

    if ($update->execute()) {
        echo "<script>alert('Update successful'); window.location.href='manage_person.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . $update->error . "');</script>";
    }
    $update->close();
    $conn->close();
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
        <div class="desktop-add-person">
            <h1>Edit Person</h1>
            <form action="edit_person.php?id=<?php echo $personid; ?>" method="POST">
                <div class="layout-add-person">
                    <div class="add-person-info">
                        <div class="name-person-add">
                            <label for="person-fname-info" class="label-info">Firstname</label>
                            <div class="person-fname-info">
                                <input type="text" id="person_fname" name="fname" value="<?php echo htmlspecialchars($fname); ?>" class="form-add-info" required />
                            </div>
                        </div>
                        <div class="mname-person-add">
                            <label for="person-mname-info" class="label-info">Middlename</label>
                            <div class="person-mname-info">
                                <input type="text" id="person_mname" name="mname" value="<?php echo htmlspecialchars($mname); ?>" class="form-add-info" required />
                            </div>
                        </div>
                        <div class="lname-person-add">
                            <label for="person-lname-info" class="label-info">Lastname</label>
                            <div class="person-lname-info">
                                <input type="text" id="person_lname" name="lname" value="<?php echo htmlspecialchars($lname); ?>" class="form-add-info" required />
                            </div>
                        </div>
                        <div class="birthdate-person-add">
                            <label for="person-birthdate-info" class="label-info">Birthdate</label>
                            <div class="person-birthdate-info">
                                <input type="date" id="person_birthdate" name="birthdate" value="<?php echo htmlspecialchars($bdate); ?>" class="form-add-info" required />
                            </div>
                        </div>
                        <div class="gender-person-add">
                            <label for="person-gender-info" class="label-info">Gender</label>
                            <div class="person-gender-info">
                                <select name="Gender" id="rate-age" class="form-add-info" required>
                                    <?php
                                        $gender_result = mysqli_query($conn, "SELECT * FROM list WHERE ListID LIKE 'Gen%'");
                                        while ($g = mysqli_fetch_array($gender_result)) {
                                            $selected = ($g['ListID'] == $gender) ? 'selected' : '';
                                            echo '<option value="' . $g['ListID']. '" ' . $selected .'>' . $g['Description'] . '</option>';
                                        }
                                    ?>
                            </select>
                            </div>
                            
                        </div>
                        <button type="submit" class="btn-add" name="edit">Edit Person</button>

                    </div>
                    <div class="search-studio">
                        <div class="movie-linked">
                            <h1>Studio Name</h1>
                        </div>
                        <div class="bottom">
                            <div class="studio-person-add">
                                <div class="person-studio-info">
                                <?php
                                    // Query เพื่อดึงข้อมูลสตูดิโอทั้งหมด
                                    $result = mysqli_query($conn, "SELECT * FROM studio");

                                    if ($result && mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            // เช็คว่ามี studio ไหนถูกเลือกอยู่แล้ว
                                            $selected = ($row['StudioID'] == $studioid) ? 'checked' : '';

                                            echo "<div class='deco-row'>
                                                    <input type='radio' name='studio' value='" . $row['StudioID'] . "' $selected required> " . htmlspecialchars($row["Name"]) . "
                                                </div>";
                                        }
                                    } else {
                                        echo "<div class='deco-row'>No studios found</div>";
                                    }
                                    ?>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </form>
        </div>
    </main>
</body>

</html>
