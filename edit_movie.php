<?php
include('config.php');
session_start();

if (isset($_GET["id"])) {
    $movie_id = $_GET["id"];

    // Fetch existing movie info
    $sql = "SELECT Name, RateAge, Rate, StudioID, Type, Country, Description, production_year, ExpireDate FROM movie WHERE MovieID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $movie_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row["Name"];
        $rateAge = $row["RateAge"];
        $rate = $row["Rate"];
        $studioid = $row["StudioID"];
        $type = $row["Type"];
        $country = $row["Country"];
        $description = $row["Description"];
        $p_year = $row["production_year"];
        $e_date = $row["ExpireDate"];

        // Make movie name available for use/display
        $movie_name = $name;
        $movie_type = $type; 
    }

    $stmt->close();

    // Update movie info if form is submitted
    if (isset($_POST["edit"])) {
        $name = $_POST["Name"] ?? '';
        $rateAge = $_POST["RateAge"] ?? '';
        $rate = $_POST["Rate"] ?? '';
        $studioid = $_POST["StudioID"] ?? '';
        $type = $_POST["Type"] ?? '';
        $country = $_POST["Country"] ?? '';
        $description = $_POST["Description"] ?? '';
        $p_year = $_POST["production_year"] ?? '';
        $e_date = $_POST["ExpireDate"] ?? '';

        $update = $conn->prepare("UPDATE movie SET Name=?, RateAge=?, Rate=?, StudioID=?, Type=?, Country=?, Description=?, production_year=?, ExpireDate=? WHERE MovieID = ?");
        $update->bind_param("ssdisssssi", $name, $rateAge, $rate, $studioid, $type, $country, $description, $p_year, $e_date, $movie_id);
        $update->execute();
        $update->close();
    }

    // Handle genres and actors (directors or other roles)
    if (isset($_POST['genre']) && isset($_POST['actor'])) {
        $genres = $_POST['genre'];
        $actors = $_POST['actor']; // Changed from directors to actors for consistency

        // Insert genres into the movie_genre table
        foreach ($genres as $genre) {
            $stmt3 = $conn->prepare("INSERT INTO movie_genre (MovieID, Genre) VALUES (?, ?)");
            $stmt3->bind_param("is", $movie_id, $genre);
            $stmt3->execute();
            $stmt3->close();
        }

        // Loop through each actor (or director or other roles)
        foreach ($actors as $person_id) {
            // Prepare query to get the RoleID for the actor
            $stmt_role = $conn->prepare("SELECT mp.RoleID FROM movie_person mp JOIN person p ON mp.PersonID = p.PersonID WHERE p.PersonID = ?");
            $stmt_role->bind_param("i", $person_id);
            $stmt_role->execute();
            $result_role = $stmt_role->get_result();
            $role_data = $result_role->fetch_assoc();

            // Check if a valid RoleID is returned
            if ($role_data) {
                $role_id = $role_data['RoleID'];

                // Insert person with correct RoleID into movie_person table
                $stmt4 = $conn->prepare("INSERT INTO movie_person (MovieID, PersonID, RoleID) VALUES (?, ?, ?)");
                $stmt4->bind_param("iis", $movie_id, $person_id, $role_id);
                $stmt4->execute();
                $stmt4->close();
            } else {
                // Handle the case where no RoleID is found for this person
                echo "No role found for person with PersonID: $person_id";
            }
            $stmt_role->close();
        }
    }

    // Handle episode insertion (from previous code)
    if (!empty($_POST['ep_name'])) {
        foreach ($_POST['ep_name'] as $key => $ep_name) {
            $ep = $_POST['ep'][$key];
            $ep_description = $_POST['ep_description'][$key];
            $time = $_POST['time'][$key];
            $adding_date = $_POST['adding_date'][$key];

            $media_name = '';
            $cover_name = '';

            if (isset($_FILES['media']['name'][$key]) && isset($_FILES['cover']['name'][$key])) {
                $media_name = $_FILES['media']['name'][$key];
                $media_tmp = $_FILES['media']['tmp_name'][$key];
                $cover_name = $_FILES['cover']['name'][$key];
                $cover_tmp = $_FILES['cover']['tmp_name'][$key];

                move_uploaded_file($media_tmp, "uploads/media/" . $media_name);
                move_uploaded_file($cover_tmp, "uploads/cover/" . $cover_name);
            }

            $stmt2 = $conn->prepare("INSERT INTO episode (ep, Ep_name, Description, Media, Cover, Time, Adding_Date, MovieID) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param("issssssi", $ep, $ep_name, $ep_description, $media_name, $cover_name, $time, $adding_date, $movie_id);
            $stmt2->execute();
            $stmt2->close();
        }
    }
}
?>


<!-- HTML form remains the same as before, with the addition of pre-filled values for editing. -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie and Episodes</title>
    <link rel="stylesheet" href="style.css">
    <script>
    // Initialize episodes if any are pre-loaded
    function loadEpisodes(episodes) {
        const episodeContainer = document.getElementById("episode-container");

        episodes.forEach((episode, index) => {
            const newEpisode = document.createElement("div");
            newEpisode.classList.add("episode");
            newEpisode.innerHTML = `
                <input type="hidden" name="ep[]" value="${episode.ep_id}">

                <div class="image-episode">
                    <div class="preview-container">
                        <img class="preview-image" src="${episode.cover}" alt="Image Preview" />
                    </div>
                    <input type="file" name="cover[]" accept="image/*" style="display: none;" onchange="previewImage(event)" required>
                    <button type="button" onclick="this.previousElementSibling.click()">Insert cover</button>
                </div>

                <div class="episode-info">
                    <input type="text" name="ep_name[]" value="${episode.name}" placeholder="Episode Name" class="form-add-info-episode" required>
                    <input type="time" name="time[]" value="${episode.time}" class="form-add-info-episode" required>
                    
                    <div class="media-add">
                        <input type="file" name="media[]" class="form-add-info-episode" style="display: none;" onchange="handleFile(event)" required>
                        <button type="button" onclick="document.getElementById('media').click()" class="search-button"><span>Media</span><img src="icon/Folder Icon.png" alt="search-icon"></button>
                    </div>

                    <input type="date" name="adding_date[]" value="${episode.adding_date}" class="form-add-info-episode" required>
                    <textarea name="ep_description[]" placeholder="Enter episode description" class="form-add-info-description-episode" required>${episode.description}</textarea>
                    <h3 class="ep-num">${index + 1}</h3>
                    <button type="button" onclick="editEpisode(this)">Edit</button>
                    <button type="button" onclick="deleteEpisode(this)">Delete</button>
                </div>
            `;

            episodeContainer.appendChild(newEpisode);
        });
    }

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
                <button type="button" onclick="this.previousElementSibling.click()">Insert cover</button>
            </div>

            <div class="episode-info">
                <input type="text" name="ep_name[]" placeholder="Episode Name" class="form-add-info-episode" required>
                <input type="time" name="time[]" step="1" class="form-add-info-episode" required>
                
                <div class="media-add">
                    <input type="file" name="media[]" class="form-add-info-episode" style="display: none;" onchange="handleFile(event)" required>
                    <button type="button" onclick="document.getElementById('media').click()" class="search-button"><span>Media</span><img src="icon/Folder Icon.png" alt="search-icon"></button>
                </div>

                <input type="date" name="adding_date[]" class="form-add-info-episode" required>
                <textarea name="ep_description[]" placeholder="Enter episode description" class="form-add-info-description-episode" required></textarea>
                <h3 class="ep-num">${episodeCount + 1}</h3>
                <button type="button" onclick="editEpisode(this)">Edit</button>
                <button type="button" onclick="deleteEpisode(this)">Delete</button>
            </div>
        `;

        episodeContainer.appendChild(newEpisode);
    }

    // Edit episode
    function editEpisode(button) {
        const episodeDiv = button.closest('.episode');
        const nameInput = episodeDiv.querySelector('input[name="ep_name[]"]');
        const descriptionTextarea = episodeDiv.querySelector('textarea[name="ep_description[]"]');
        
        // Enable editing for fields (Example: you could toggle the edit mode)
        nameInput.disabled = false;
        descriptionTextarea.disabled = false;
        button.textContent = 'Save'; // Change button text to "Save"
        button.setAttribute('onclick', 'saveEpisode(this)'); // Change function to save the episode
    }

    // Save episode after editing
    function saveEpisode(button) {
        const episodeDiv = button.closest('.episode');
        const nameInput = episodeDiv.querySelector('input[name="ep_name[]"]');
        const descriptionTextarea = episodeDiv.querySelector('textarea[name="ep_description[]"]');
        
        // Disable editing and update button text
        nameInput.disabled = true;
        descriptionTextarea.disabled = true;
        button.textContent = 'Edit'; // Change button text to "Edit"
        button.setAttribute('onclick', 'editEpisode(this)'); // Change function to edit the episode
    }

    // Delete episode
    function deleteEpisode(button) {
        const episodeDiv = button.closest('.episode');
        episodeDiv.remove(); // Remove episode div from DOM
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
        <form action="edit_movie.php?id=<?php echo $movieid; ?>" method="POST">
                <div class=" add-info">
                    <!-- Movie Name -->
                    <div class="name-add">
                        <label for="movie_name" class="label-info">Name</label>
                        <div class="movie-name-info">
                            <input type="text" id="movie_name" name="movie_name"  value="<?php echo htmlspecialchars($movie_name); ?>" class="form-add-info" required>
                        </div>
                    </div>

                    <!-- Studio -->
                    <div class="studio-add">
                        <label for="studio" class="label-info">Studio</label>
                        <div class="movie-studio-name-info">
                            <select name="studio" id="studio" class="form-add-info" required>
                                <?php
                                $studio_result = mysqli_query($conn, "SELECT * FROM studio");
                                while ($s = mysqli_fetch_array($studio_result)) {
                                    $selected = ($s['StudioID'] == $studioid) ? 'selected' : '';
                                    echo '<option value="' . $s['StudioID'] . '" ' . $selected . '>' . $s['Name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!--Director -->
                    <div class="add-movie-director">
                        <label class="label-info">Director</label>
                        <div class="list-director">
                            <select id="director" name="director[]" class="form-add-info" required>
                                <option value="" disabled selected>Default</option>
                                <?php
                                    // Get all persons (directors) for the movie
                                    $all_persons_result = mysqli_query($conn, "SELECT PersonID, Firstname, Middlename, Lastname FROM person");
                                    
                                    // Get selected directors for the movie
                                    $selected_result = mysqli_query($conn, "SELECT PersonID FROM movie_person WHERE MovieID = '$movie_id' AND RoleID = 'Rol01'");
                                    $selected_ids = [];
                                    while ($row = mysqli_fetch_assoc($selected_result)) {
                                        $selected_ids[] = $row['PersonID'];
                                    }

                                    // Display directors as select options
                                    while ($person = mysqli_fetch_assoc($all_persons_result)) {
                                        $selected = in_array($person['PersonID'], $selected_ids) ? "selected" : "";
                                        $full_name = htmlspecialchars($person['Firstname'] . " " . $person['Middlename'] . " " . $person['Lastname']);
                                        echo "<option value='" . htmlspecialchars($person['PersonID']) . "' $selected>" . $full_name . "</option>";
                                    }
                                ?>
                            </select>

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
                                    // Check if the selected value matches the country
                                    $selected = ($ct['ListID'] == $country) ? 'selected' : ''; // Assuming $country holds the selected country
                                    echo '<option value="' . $ct['ListID'] . '" ' . $selected . '>' . $ct['Description'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>


                    <!-- Production Year -->
                    <div class="p-year">
                        <label for="production-year" class="label-info">Production Year</label>
                        <div class="production-year-info">
                            <input type="number" id="p_year" name="p_year" 
                                value="<?php echo isset($p_year) ? htmlspecialchars($p_year) : ''; ?>" 
                                class="form-add-info" required>
                        </div>
                    </div>

                    <!-- Expire Date -->
                    <div class="e-date">
                        <label for="expire-date" class="label-info">Expire Date</label>
                        <div class="movie-name-info">
                            <input type="date" id="e_date" name="e_date" 
                                value="<?php echo isset($e_date) ? htmlspecialchars($e_date) : ''; ?>" 
                                class="form-add-info" required>
                        </div>
                    </div>

                    <!-- Rate Age -->
                    <div class="rate-age-add">
                        <label for="rate-age" class="label-info">Rate Age:</label>
                        <div class="rate-age-info">
                            <select name="rate-age" id="rate-age" class="form-add-info" required>
                                <?php
                                $rate_age_result = mysqli_query($conn, "SELECT * FROM list WHERE ListID LIKE 'Age%'");
                                while ($r = mysqli_fetch_array($rate_age_result)) {
                                    $selected = ($r['ListID'] == $rate_age) ? 'selected' : '';  // Use $r instead of $g
                                    echo '<option value="' . htmlspecialchars($r['ListID']) . '" ' . $selected . '>' . htmlspecialchars($r['Description']) . '</option>';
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
                                <input type="radio" name="type" value="TyM01" id="movie" <?php echo ($movie_type == 'TyM01') ? 'checked' : ''; ?> required />
                                <label for="movie" class="label-type">Movie</label>
                            </div>
                            <div>
                                <input type="radio" name="type" value="TyM02" id="series" <?php echo ($movie_type == 'TyM02') ? 'checked' : ''; ?> />
                                <label for="series" class="label-type">Series</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="submit" class="btn-add">Edit Movie</button>
                </div>
                <div class="add-movie-2">
                    <!-- Description -->
                    <div class="description-add">
                        <label for="description" class="label-info">Description</label>
                        <div class="description-info">
                            <textarea id="description" name="description" class="form-add-info-description" required><?php echo htmlspecialchars($description); ?></textarea>
                        </div>
                    </div>

                    <!-- Episode Information -->
                    <div class="layout-episode">
                        <div id="episode-container">
                            <label class="label-info">Episode</label>
                            <!-- Episode form will be appended here -->
                            <div id="add-episode">
                            <div class="image-episode">
                                <div id="preview-container">
                                    <img class="preview-image" src="icon/Ep_ Cover.png" alt="Image Preview" />
                                </div>
                                <input type="file" class="cover" name="cover" accept="image/*" style="display: none;" onchange="previewImage(event)">
                                <button type="button" onclick="this.previousElementSibling.click()">Insert cover</button>
                            </div>
                            <div class="episode-info">
                                <div class="">
                                    <input type="text" id="episode-name" name="ename[]" placeholder="Enter episode name" class="form-add-info-episode" required />
                                </div>
                                <div class="">
                                    <input type="text" id="duration" name="duration[]" placeholder="Time (hr:min:sec)" pattern="^([0-9]{1,2}):([0-5][0-9]):([0-5][0-9])$" class="form-add-info-episode" required>
                                </div>  
                                <div class="media-add">
                                    <input type="file" id="media" name="media[]" class="form-add-info-episode" style="display: none;" onchange="handleFile(event)">
                                    <button type="button" onclick="document.getElementById('media').click()" class="search-button">
                                        Media<img src="icon/Folder Icon.png" alt="search-icon">
                                    </button>
                                </div>
                                <div class="">
                                    <input type="time" id="adding-time" name="atime[]" class="form-add-info-episode">
                                </div>
                                <div class="">
                                    <textarea name="descriptionE" id="descriptionE[]" class="form-add-info-description-episode"></textarea>
                                </div>
                                <div>
                                    <input type="hidden" name="ep" id="ep[]" class="form-add-info-episode" value="Ep${episodeCount}">
                                </div>
                            </div> 
                        </div>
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
                                $all_persons_result = mysqli_query($conn, "SELECT PersonID, Firstname, Middlename, Lastname FROM person");
                                
                                // Get selected actors for the movie
                                $selected_result = mysqli_query($conn, "SELECT PersonID FROM movie_person WHERE MovieID = '$movie_id'");
                                $selected_ids = [];
                                while ($row = mysqli_fetch_assoc($selected_result)) {
                                    $selected_ids[] = $row['PersonID'];
                                }

                                // Display actors
                                while ($person = mysqli_fetch_assoc($all_persons_result)) {
                                    $checked = in_array($person['PersonID'], $selected_ids) ? "checked" : "";
                                    $full_name = htmlspecialchars($person['Firstname'] . " " . $person['Middlename'] . " " . $person['Lastname']);
                                    echo "<div class='deco-row'>
                                            <input type='checkbox' name='actor[]' value='" . htmlspecialchars($person['PersonID']) . "' $checked> " . 
                                            $full_name . "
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
                                // Get selected genres for the movie
                                $selected_genres_result = mysqli_query($conn, "SELECT Genre FROM movie_genre WHERE MovieID = '$movie_id'");
                                $selected_genres = [];
                                while ($row = mysqli_fetch_assoc($selected_genres_result)) {
                                    $selected_genres[] = $row['Genre'];
                                }

                                // Get all genres from the list
                                $genre_result = mysqli_query($conn, "SELECT Description, ListID FROM list WHERE ListID LIKE 'GeM%'");
                                while ($genre = mysqli_fetch_array($genre_result)) {
                                    $checked = in_array($genre['ListID'], $selected_genres) ? "checked" : "";
                                    $description = htmlspecialchars($genre['Description']);
                                    echo "<div class='deco-row'>
                                            <input type='checkbox' name='genre[]' value='" . htmlspecialchars($genre['ListID']) . "' $checked>
                                            " . $description . "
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