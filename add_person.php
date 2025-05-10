<?php
include('config.php');
session_start();

if (isset($_POST['submit'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $fname = $_POST['movie_name'];
        $mname = $_POST['rate-age'];
        $lname = $_POST['rate-age'];
        $birthdate = $_POST['studio'];
        $gender = $_POST['type'];
        $studio = $_POST['country'];


        $stmt = $conn->prepare("INSERT INTO person (Firstname, Middlename, Lastname, Birthdate, Gender, StudioID) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdsi", $fname, $mname, $lname, $birthdate, $gender, $studio);


        if ($stmt->execute()) {
            header('location: about_movie.php');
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
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- jQuery (ต้องใช้ก่อน Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#studio').select2({
                placeholder: "Select a Studio",
                allowClear: true
            });
        });
    </script>

</head>

<body>
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>

    <main>
        <h1>Add Person</h1>
        <div class="desktop-add-person">
            <div class="add-person-info">
                <div class="name-person-add">
                    <label for="person-fname-info" class="label-info">Firstname</label>
                    <div class="person-fname-info">
                        <input type="text" id="person_fname" name="fname" placeholder="Enter person name" class="form-add-info" required />
                    </div>
                </div>
                <div class="mname-person-add">
                    <label for="person-mname-info" class="label-info">Middlename</label>
                    <div class="person-mname-info">
                        <input type="text" id="person_mname" name="mname" placeholder="Enter person mname" class="form-add-info" required />
                    </div>
                </div>
                <div class="lname-person-add">
                    <label for="person-lname-info" class="label-info">Lastname</label>
                    <div class="person-lname-info">
                        <input type="text" id="person_lname" name="lname" placeholder="Enter person lname" class="form-add-info" required />
                    </div>
                </div>
                <div class="birthdate-person-add">
                    <label for="person-birthdate-info" class="label-info">Birthdate</label>
                    <div class="person-birthdate-info">
                        <input type="date" id="person_birthdate" name="birthdate" placeholder="Enter person birthdate" class="form-add-info" required />
                    </div>
                </div>
                <div class="gender-person-add">
                    <label for="person-gender-info" class="label-info">Gender</label>
                    <div class="person-gender-info">
                        <select name="rate-age" id="rate-age" class="form-add-info" required>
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
                <div class="studio-person-add">
                    <label for="person-studio-info" class="label-info">Studio</label>
                    <div class="person-studio-info">
                        <select name="studio" id="studio" class="form-add-info">
                            <option value="" disabled selected>Default</option>
                            <?php
                            $studio_result = mysqli_query($conn, "SELECT * FROM studio");
                            while ($s = mysqli_fetch_array($studio_result)) {
                                echo '<option value="' . $s['StudioID'] . '">' . $s['Name'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <button class="btn-add" name="submit">Add Movie</button>
            </div>
            <div class="search-studio">
                <div class="top">
                    <h1>Studio Name</h1>
                </div>
                <div class="bottom">

                </div>
            </div>
        </div>
    </main>
</body>

</html>