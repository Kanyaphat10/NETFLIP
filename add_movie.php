<?php
include('config.php');
session_start();

if (isset($_POST['submit'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = $_POST['movie_name'];
        $rate_age = $_POST['rate-age'];
        $rate = 0;
        $studio = $_POST['studio'];
        $type = $_POST['type'];
        $country = $_POST['country'];
        $description = $_POST['description'];
        $p_year = $_POST['production-year'];
        $e_date = $_POST['expire-date'];
        $director = $_POST['director'];


        $stmt = $conn->prepare("INSERT INTO movie (Name, RateAge, Rate, StudioID, Type, Country, Description, LinkID, Production_year, ExpireDate) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdissssis", $name, $rate_age, $rate, $studio, $type, $country, $description, $link_id, $p_year, $e_date);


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
    <title>Add Movie</title>
    <link rel="stylesheet" href="style.css">
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#btn1").click(function() {
                $("#episode-extra").append(`
                    <div class="image-episode">
                        <div id="preview-container">
                            <img class="preview-image" src="icon/Ep_ Cover.png" alt="Image Preview" />
                        </div>
                        <input type="file" class="cover" name="cover" accept="image/*" style="display: none;" onchange="previewImage(event)">
                        <button type="button" onclick="this.previousElementSibling.click()">Insert cover</button>
                    </div>
                    <div class="episode-info">
                        <div class="">
                            <input type="text" id="episode-name" name="episode-name" placeholder="Enter episode name" class="form-add-info-episode" required />
                        </div>
                        <div class="">
                            <input type="text" id="duration" name="duration" placeholder="Time (hr:min:sec)" pattern="^([0-9]{1,2}):([0-5][0-9]):([0-5][0-9])$" class="form-add-info-episode" required>
                        </div>
                        <div class="media-add">
                            <input type="file" id="media" name="media" class="form-add-info-episode" style="display: none;" onchange="handleFile(event)">
                            <button type="button" onclick="document.getElementById('media').click()" class="search-button">
                                Media<img src="icon/Folder Icon.png" alt="search-icon">
                            </button>
                        </div>
                        <div class="">
                            <input type="time" id="adding-time" name="atime" class="form-add-info-episode">
                        </div>
                        <div class="">
                            <textarea name="" id="" class="form-add-info-description-episode"></textarea>
                        </div>
                    </div>
                `);
            });
        }); -->

    <!-- // Preview image function
        function previewImage(event) {
            var reader = new FileReader();

            // เมื่ออ่านไฟล์เสร็จแล้ว
            reader.onload = function() {
                // หาภาพที่ต้องการอัปเดตจาก input[type="file"]
                var previewImage = $(event.target).closest('.image-episode').find('.preview-image')[0];

                if (previewImage) {
                    previewImage.src = reader.result; // อัปเดต src ของ <img>
                }
            };

            // อ่านไฟล์ที่เลือก
            reader.readAsDataURL(event.target.files[0]);
        }

        function handleFile(event) {
            var fileName = event.target.files[0].name;
            alert('Selected file: ' + fileName);
        } -->
    </script>
</head>

<body class="add-movie">
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>


    <main>
        <h1>Add Movie</h1>
        <div class="desktop-about-movie-add">
            <form action="" method="POST">
                <div class="add-info">

                    <!-- name -->
                    <div class="name-add">
                        <label for="movie-name-info" class="label-info">Name</label>
                        <div class="movie-name-info">
                            <input type="text" id="movie_name" name="movie_name" placeholder="Enter movie name" class="form-add-info" required />
                        </div>
                    </div>

                    <!-- studio -->
                    <div class="studio-add">
                        <label for="movie-studio-name-info" class="label-info">Studio</label>
                        <div class="movie-studio-name-info">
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

                    <!-- director -->
                    <div class="director-add">
                        <label for="director-name-info" class="label-info">Director</label>
                        <div class="director-name-info">
                            <select name="director" id="director" class="form-add-info">
                                <option value="" disabled selected>Default</option>
                                <?php
                                $country_result = mysqli_query($conn, "SELECT p.Firstname, p.Middlename, p.Lastname, mp.MovieID FROM movie_person mp JOIN person p ON mp.PersonID = p.PersonID WHERE mp.RoleID = 'Rol01'");
                                while ($ct = mysqli_fetch_array($country_result)) {
                                    echo '<option value="' . $ct['PersonID'] . '">' . $ct['Firstname'] . ' ' . $ct['Middlename'] . ' ' . $ct['Lastname'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- country -->
                    <div class="country-add">
                        <label for="country-name-info" class="label-info">Country</label>
                        <div class="country-name-info">
                            <select name="country" id="country" class="form-add-info">
                                <option value="" disabled selected>Default</option>
                                <?php
                                $country_result = mysqli_query($conn, "SELECT * FROM  list  WHERE ListID LIKE 'Cou%'");
                                while ($ct = mysqli_fetch_array($country_result)) {
                                    echo '<option value="' . $ct['ListID'] . '">' . $ct['Description'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- production year -->
                    <div class="p-year">
                        <label for="production-year-info" class="label-info">Production year</label>
                        <div class="production-year-info">
                            <input type="number" id="production-year" name="production-year" placeholder="Enter movie name" class="form-add-info" required />
                        </div>
                    </div>

                    <!-- expire date -->
                    <div class="e-date">
                        <label for="movie-name-info" class="label-info">Expire Date</label>
                        <div class="movie-name-info">
                            <input type="date" id="expire-date" name="expire-date" placeholder="Enter movie name" class="form-add-info" required />
                        </div>
                    </div>

                    <!-- rate age -->
                    <div class="rate-age-add">
                        <label for="rate-age-info" class="label-info">Rate Age</label>
                        <div class="rate-age-info">
                            <select name="rate-age" id="rate-age" class="form-add-info" required>
                                <option value="" disabled selected>Default</option>
                                <?php
                                $rate_age_result = mysqli_query($conn, "SELECT * FROM list WHERE ListID LIKE 'Age%'");
                                while ($r = mysqli_fetch_array($rate_age_result)) {
                                    echo '<option value="' . $r['ListID'] . '">' . $r['Description'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- type -->
                    <div class="type-add">
                        <label class="label-info">Type</label><br>
                        <div class="input-type">
                            <div>
                                <input type="radio" name="type" value="TyM01" id="movie" required />
                                <label for="movie" class="label-type">Movie</label>
                            </div>
                            <div>
                                <input type="radio" name="type" value="TyM02" id="series" />
                                <label for="series" class="label-type">Series</label>
                            </div>
                        </div>

                    </div>

                    <!-- submit -->
                    <button class="btn-add" name="submit">Add Movie</button>
                </div>
                <div class="add-movie-2">
                    <div class="description-add">
                        <label for="description-info" class="label-info">Movie Description</label>
                        <div class="description-info">
                            <textarea id="description" name="description" placeholder="Description" class="form-add-info-description" required></textarea>
                        </div>

                    </div>
                    <div class="layout-episode">
                        <div class="episode-add">
                            <label for="episode" class="label-info">Episode</label>
                            <div class="add-another-episode" id="episode-list">
                                <?php include('add_episode.html'); ?>
                            </div>
                        </div>
                        <button id="btn1">Add Row</button>
                    </div>

                </div>
                <div class="add-movie-3">
                    <div class="add-movie-actor">
                        <div class="search-actor">
                            <label for="">Actor</label>
                            <input type="text" placeholder="Search">
                        </div>

                        <div class="list-actor">
                            <table>
                                <?php
                                $sql = "SELECT Firstname, Middlename, Lastname FROM person";
                                $result = mysqli_query($conn, $sql);

                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<tr>";
                                        echo "<td>" . " " . $row["Firstname"] . " " . "</td>";
                                        echo "<td>" . " " . $row["Middlename"] . " " . "</td>";
                                        echo "<td>" . " " . $row["Lastname"] . " " . "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3'>No results found</td></tr>";
                                }
                                ?>
                            </table>
                            <script>
                                let rows = document.querySelectorAll('table tr'); // Get all rows
                                input.addEventListener('input', filter);

                                function filter() {
                                    const search = input.value.toLowerCase(); // Case insensitive search
                                    rows.forEach(row => {
                                        const cells = row.querySelectorAll('td');
                                        let match = false;

                                        cells.forEach(cell => {
                                            if (cell.textContent.toLowerCase().includes(search)) {
                                                match = true;
                                            }
                                        });

                                        if (match) {
                                            row.style.display = '';
                                        } else {
                                            row.style.display = 'none';
                                        }
                                    });
                                }
                            </script>
                        </div>

                    </div>
                    <div class="add-movie-genre">
                        <div class="search-genre">

                        </div>
                        <div class="list-genre">

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>
</body>

</html>