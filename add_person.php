<?php
include('config.php');
session_start();

if (isset($_POST['submit'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $fname = $_POST['fname'];
        $mname = $_POST['mname'];
        $lname = $_POST['lname'];
        $birthdate = $_POST['birthdate'];
        $gender = $_POST['Gender'];
        $studio = $_POST['studio'];


        $stmt = $conn->prepare("INSERT INTO person (Firstname, Middlename, Lastname, Birthdate, Gender, StudioID) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $fname, $mname, $lname, $birthdate, $gender, $studio);


        if ($stmt->execute()) {
            header('location: manage_person.php');
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Person</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>

    <main>
        <h1>Add Person</h1>
        <div class="desktop-add-person">
            <form action="" method="POST">
                <div class="layout-add-person">
                    <div class="add-person-info">
                        <div class="name-person-add">
                            <label for="person-fname-info" class="label-info">Firstname</label>
                            <div class="person-fname-info">
                                <input type="text" id="fname" name="fname" placeholder="Enter person name" class="form-add-info" required />
                            </div>
                        </div>
                        <div class="mname-person-add">
                            <label for="person-mname-info" class="label-info">Middlename</label>
                            <div class="person-mname-info">
                                <input type="text" id="mname" name="mname" placeholder="Enter person mname" class="form-add-info" required />
                            </div>
                        </div>
                        <div class="lname-person-add">
                            <label for="person-lname-info" class="label-info">Lastname</label>
                            <div class="person-lname-info">
                                <input type="text" id="lname" name="lname" placeholder="Enter person lname" class="form-add-info" required />
                            </div>
                        </div>
                        <div class="birthdate-person-add">
                            <label for="person-birthdate-info" class="label-info">Birthdate</label>
                            <div class="person-birthdate-info">
                                <input type="date" id="birthdate" name="birthdate" class="form-add-info" required />
                            </div>
                        </div>
                        <div class="gender-person-add">
                            <label for="person-gender-info" class="label-info">Gender</label>
                            <div class="person-gender-info">
                                <select name="Gender" id="Gender" class="form-add-info" required>
                                    <option value="" disabled selected>Default</option>
                                    <?php
                                    $rate_age_result = mysqli_query($conn, "SELECT * FROM list WHERE ListID LIKE 'Gen%'");
                                    while ($r = mysqli_fetch_array($rate_age_result)) {
                                        echo '<option value="' . $r['ListID'] . '">' . $r['Description'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <button class="btn-add" name="submit">Add Person</button>
                    </div>
                    <div class="search-studio">
                        <div class="movie-linked">
                            <h1>Studio Name</h1>
                        </div>
                        <div class="bottom">
                            <div class="studio-person-add">
                                <div class="person-studio-info">
                                    <table>
                                    <?php
                                        $result = mysqli_query($conn, "SELECT * FROM studio");

                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<div class='deco-row'>
                                                <input type='radio' name='studio' value='" . $row['StudioID'] . "' required> " . $row["Name"] . "</div>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='2'>No results found</td></tr>";
                                        }
                                    ?>
                                    </table>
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