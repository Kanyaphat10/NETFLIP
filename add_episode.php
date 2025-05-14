<?php
include('config.php');
session_start();

if(isset($_GET['id']) && isset($_GET['ep'])){
    $movieID = $_GET['id'];
    $ep = $_GET['ep'];

    $sql = "SELECT* FROM movie JOIN episode ON movie.MovieID = episode.MovieID MovieID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $movieID);
    $stmt->execute();
    $result = $stmt->get_result();
}
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row["Name"];
        $rateAge = $row["RateAge"];
        $rate = $row["Rate"];
        $studioID = $row["StudioID"];
        $type = $row["Type"];
        $country = $row["Country"];
        $description = $row["Description"];
        $p_year = $row["production_year"];
        $e_date = $row["ExpireDate"];
    }


if (isset($_POST['submit'])) {
    $name = $_POST['movie_name'];
    $rate_age = $_POST['rate-age'];
    $rate = 0; 
    $studio = $_POST['studio'];
    $type = $_POST['type'];
    $country = $_POST['country'];
    $description = $_POST['description'];
    $p_year = $_POST['production-year'];
    $e_date = $_POST['expire-date'];


    $stmt = $conn->prepare("INSERT INTO movie (Name, RateAge, Rate, StudioID, Type, Country, Description, Production_year, ExpireDate) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiisssis", $name, $rate_age, $rate, $studio, $type, $country, $description, $p_year, $e_date);
    $stmt->execute();
    $movie_id = $stmt->insert_id;

    if (!empty($_POST['ep_name'])) {
        foreach ($_POST['ep_name'] as $key => $ep_name) {
            $ep = $_POST['ep'][$key];
            $ep_description = $_POST['ep_description'][$key];

            if (isset($_FILES['media']['name'][$key]) && isset($_FILES['cover']['name'][$key])) {
                $media_name = $_FILES['media']['name'][$key];
                $media_tmp = $_FILES['media']['tmp_name'][$key];
                $cover_name = $_FILES['cover']['name'][$key];
                $cover_tmp = $_FILES['cover']['tmp_name'][$key];

                move_uploaded_file($media_tmp, "uploads/media/" . $media_name);
                move_uploaded_file($cover_tmp, "uploads/cover/" . $cover_name);
            } else {
                continue;
            }

            $time = $_POST['time'][$key];
            $adding_date = $_POST['adding_date'][$key];

            $stmt2 = $conn->prepare("INSERT INTO episode (ep, Ep_name, Description, Media, Cover, Time, Adding_Date, MovieID) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param("issssssi", $ep, $ep_name, $ep_description, $media_name, $cover_name, $time, $adding_date, $movie_id);
            $stmt2->execute();
        }
    }

    if (isset($_POST['genre']) && isset($_POST['actor']) && isset($_POST['director'])) {
        $genres = $_POST['genre'];
        $actor = $_POST['actor'];
        $director = $_POST['director'];


        // Insert genres into the movie_genre table
        foreach ($genres as $genre) {
            $stmt3 = $conn->prepare("INSERT INTO movie_genre (MovieID, Genre) VALUES (?, ?)");
            $stmt3->bind_param("is", $movie_id, $genre);
            $stmt3->execute();
        }

        // Loop through each actor
        foreach ($actor as $person_id) {
            // Assign RoleID for actor
            $role_id = 'Rol02'; // Actor RoleID

            // Insert actor with RoleID into movie_person table
            $stmt4 = $conn->prepare("INSERT INTO movie_person (MovieID, PersonID, RoleID) VALUES (?, ?, ?)");
            $stmt4->bind_param("iis", $movie_id, $person_id, $role_id);
            $stmt4->execute();
        }

        foreach ($director as $person_id) {
            $role_id = 'Rol01'; // Director RoleID
            $stmt5 = $conn->prepare("INSERT INTO movie_person (MovieID, PersonID, RoleID) VALUES (?, ?, ?)");
            $stmt5->bind_param("iis", $movie_id, $person_id, $role_id);
            $stmt5->execute();
        }
        
        

    }

    $_SESSION['movie_id'] = $movie_id;
    echo "<script>
            if (confirm('ต้องการเชื่อมภาคต่อไหม?')) {
                window.location.href = 'link.php'; // If OK
            } else {
                window.location.href = 'about_movie.php'; // If Cancel
            }
          </script>";
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie and Episodes</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function addEpisode() {
            const episodeContainer = document.getElementById("episode-container");
            const episodeCount = episodeContainer.querySelectorAll(".episode").length;

            const newEpisode = document.createElement("div");
            newEpisode.classList.add("episode");

            newEpisode.innerHTML = `
                <input type="hidden" name="ep[]" value="${episodeCount + 1}">

                <div class="image-episode">
                    <div class="preview-container">
                        <img class="preview-image" src="icon/Ep_ Cover.png" alt="Image Preview" />
                    </div>
                    <input type="file" name="cover[]" accept="image/*" style="display: none;" onchange="previewImage(event)" required>
                    <button type="button" onclick="openCoverFileInput(this)">Insert cover</button>
                </div>

                <div class="episode-info">
                    <input type="text" name="ep_name[]" placeholder="Episode Name" class="form-add-info-episode" required>
                    <input type="time" name="time[]" step="1" class="form-add-info-episode" required>

                    <div class="media-add">
                        <input type="file" name="media[]" class="form-add-info-episode" style="display: none;" onchange="handleFile(event)" required>
                        <button type="button" onclick="openMediaFileInput(this)" class="search-button">
                            <span>Media</span>
                            <img src="icon/Folder Icon.png" alt="search-icon">
                        </button>
                    </div>

                    <input type="date" name="adding_date[]" class="form-add-info-episode" required>
                    <textarea name="ep_description[]" placeholder="Enter episode description" class="form-add-info-description-episode" required></textarea>
                    <h3 class="ep-num"> ${episodeCount + 1}</h3>
                </div>`;

            episodeContainer.appendChild(newEpisode);
        }


        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const imageContainer = event.target.closest('.image-episode');
                const previewImage = imageContainer.querySelector('.preview-image');
                if (previewImage) {
                    previewImage.src = reader.result;
                }
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        function openCoverFileInput(button) {
            const input = button.closest('.image-episode').querySelector('input[type="file"]');
            input.click();
        }

        function openMediaFileInput(button) {
            const input = button.closest('.media-add').querySelector('input[type="file"]');
            input.click();
        }

 
        function handleFile(event) {
            const fileInput = event.target;
            const fileName = fileInput.files[0]?.name || "Media";

            const button = fileInput.nextElementSibling;
            const span = button.querySelector('span');

            if (span) {
                span.textContent = fileName;
            }
        }

        
    </script>
</head>

<body class="add-movie">
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>
    <main>
        <h1>Add Movie</h1>
        <div class="desktop-about-movie-add">
            <form method="POST" enctype="multipart/form-data">
                <div class=" add-info">
                    <!-- Movie Name -->
                    <div class="name-add">
                        <label for="movie_name" class="label-info">Name</label>
                        <div class="movie-name-info">
                            <input type="text" id="movie_name" name="movie_name" placeholder="Enter movie name" class="form-add-info" required>
                        </div>
                    </div>

                    <!-- Studio -->
                    <div class="studio-add">
                        <label for="studio" class="label-info">Studio</label>
                        <div class="movie-studio-name-info">
                            <select name="studio" id="studio" class="form-add-info" required>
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

                    <!-- Director -->
                    <div class="add-movie-director">
                        <label class="label-info">Director</label>
                        <div class="list-director-checkbox">
                            <?php
                                $country_result = mysqli_query($conn, "SELECT PersonID, Firstname, Middlename, Lastname FROM person");
                                while ($ct = mysqli_fetch_array($country_result)) {
                                    $person_id = $ct['PersonID'];
                                    $fullname = $ct['Firstname'] . " " . $ct['Middlename'] . " " . $ct['Lastname'];
                                    echo "<div class='checkbox-director'>";
                                    echo "<label>";
                                    echo "<input type='checkbox' name='director[]' value='$person_id'> $fullname";
                                    echo "</label>";
                                    echo "</div>";
                                }
                            ?>
                        </div>
                    </div>


                    <!-- Country -->
                    <div class="country-add">
                        <label for="country" class="label-info">Country</label>
                        <div class="country-name-info">
                            <select name="country" id="country" class="form-add-info" required>
                                <option value="" disabled selected>Default</option>
                                <?php
                                $country_result = mysqli_query($conn, "SELECT * FROM list WHERE ListID LIKE 'Cou%'");
                                while ($ct = mysqli_fetch_array($country_result)) {
                                    echo '<option value="' . $ct['ListID'] . '">' . $ct['Description'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Production Year -->
                    <div class="p-year">
                        <label for="production-year" class="label-info">Production Year</label>
                        <div class="production-year-info">
                            <input type="text" id="production-year" name="production-year" placeholder="Enter production year (1901-2155)" class="form-add-info" required>
                        </div>
                    </div>

                    <!-- Expire Date -->
                    <div class="e-date">
                        <label for="expire-date" class="label-info">Expire Date</label>
                        <div class="movie-name-info">
                            <input type="date" id="expire-date" name="expire-date" class="form-add-info" required>
                        </div>
                    </div>

                    <!-- Rate Age -->
                    <div class="rate-age-add">
                        <label for="rate-age" class="label-info">Rate Age:</label>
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

                    <!-- Type (Movie/Series) -->
                    <div class="type-add">
                        <label for="type" class="label-info">Type</label>
                        <div class="input-type">
                            <div>
                                <input type="radio" name="type" value="TyM01" id="movie" required />
                                <label for="movie" class="label-type">Movie</label>
                            </div>
                            <div>
                                <input type="radio" name="type" value="TyM02" id="series" required />
                                <label for="series" class="label-type">Series</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="submit" class="btn-add">Add Movie</button>
                </div>
                <div class="add-movie-2">

                    <!-- Description -->
                    <div class="description-add">
                        <label for="description" class="label-info">Description</label>
                        <div class="description-info">
                            <textarea id="description" name="description" placeholder="Movie description" class="form-add-info-description"></textarea>
                        </div>
                    </div>

                    <!-- Episode Information -->
                    <div class="layout-episode">
                        <div id="episode-container">
                            <label class="label-info">Episode</label>
                            <!-- Episode form will be appended here -->
                        </div>
                        <button type="button" onclick="addEpisode()">Add Episode</button>
                    </div>
                </div>
                <div class="add-movie-3">

                    <!-- Actor -->
                    <div class="add-movie-actor">
                        <label class="label-info">Actor</label>
                        <div class="list-actor">
                            <?php
                            $director_result = mysqli_query($conn, "SELECT PersonID, Firstname, Middlename, Lastname FROM person");


                            while ($dr = mysqli_fetch_array($director_result)) {
                                echo "<div class='deco-row'>
                                        <input type='checkbox' name='actor[]' value='" . $dr['PersonID'] . "'>" . $dr['Firstname'] . " " . $dr['Middlename'] . " " . $dr['Lastname'] . "
                                        </div>";
                            }
                            ?>

                        </div>
                    </div>

                    <!-- Genre -->
                    <div class="add-movie-genre">
                        <label class="label-info">Genre</label>
                        <div class="list-genre">
                            <?php
                            $genre_result = mysqli_query($conn, "SELECT list.Description, list.ListID FROM list WHERE listID LIKE 'GeM%'");
                            while ($genre = mysqli_fetch_array($genre_result)) {
                                echo "<div class='deco-row'>
                                        <input type='checkbox' name='genre[]' value='" . $genre['ListID'] . "'>
                                        " . $genre['Description'] . "
                                      </div>";
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>


</body>

</html>