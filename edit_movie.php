<?php
include('config.php');
session_start();

if (isset($_GET["id"])) {
    $movie_id = $_GET["id"];

    $sql = "SELECT Name, RateAge, StudioID, Type, Country, Description, production_year, ExpireDate FROM movie WHERE MovieID = '$movie_id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = $result->fetch_assoc();
        $name = $row["Name"];
        $rateAge = $row["RateAge"];
        $studioid = $row["StudioID"];
        $type = $row["Type"];
        $country = $row["Country"];
        $description = $row["Description"];
        $p_year = $row["production_year"];
        $e_date = $row["ExpireDate"];
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST["name"] ?? null;
        $rateAge = $_POST["rate-age"] ?? null;
        $studioid = $_POST["studio"] ?? null;
        $type = $_POST["type"] ?? null;
        $country = $_POST["country"] ?? null;
        $p_year = $_POST["p_year"] ?? null;
        $e_date = $_POST["e_date"] ?? null;
        $description = $_POST["description"] ?? null;

    
        $update = "UPDATE movie SET Name='$name', RateAge='$rateAge', StudioID='$studioid', Type='$type', Country='$country', Description='$description', production_year='$p_year', ExpireDate='$e_date' WHERE MovieID = '$movie_id'";

        mysqli_query($conn, $update);

        // Delete old actor and director entries
        mysqli_query($conn, "DELETE FROM movie_person WHERE MovieID = '$movie_id'");

        // Delete old genre entries
        mysqli_query($conn, "DELETE FROM movie_genre WHERE MovieID = '$movie_id'");

        // Add updated directors
        if (!empty($_POST['director'])) {
            foreach ($_POST['director'] as $director_id) {
                $director_id = mysqli_real_escape_string($conn, $director_id);
                mysqli_query($conn, "INSERT INTO movie_person (MovieID, PersonID, RoleID) VALUES ('$movie_id', '$director_id', 'Rol01')");
            }
        }


        // Add updated actors
        if (!empty($_POST['actor'])) {
            foreach ($_POST['actor'] as $actor_id) {
                $actor_id = mysqli_real_escape_string($conn, $actor_id);
                mysqli_query($conn, "INSERT INTO movie_person (MovieID, PersonID, RoleID) VALUES ('$movie_id', '$actor_id', 'Rol02')");
            }
        }

        // Add updated genres
        if (!empty($_POST['genre'])) {
            foreach ($_POST['genre'] as $genre_id) {
                $genre_id = mysqli_real_escape_string($conn, $genre_id);
                mysqli_query($conn, "INSERT INTO movie_genre (MovieID, Genre) VALUES ('$movie_id', '$genre_id')");
            }
        }
        header('location: about_movie.php');

    }

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie and Episodes</title>
    <link rel="stylesheet" href="style.css">

</head>

<body class="add-movie">
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>
    <main>
        <h1>Add Movie</h1>
        <div class="desktop-about-movie-add">
            <form action="edit_movie.php?id=<?php echo $movie_id; ?>" method="POST">
                <div class=" add-info">
                    <!-- Movie Name -->
                    <div class="name-add">
                        <label for="name" class="label-info">Name</label>
                        <div class="movie-name-info">
                            <input type="text" id="name" name="name"
                                value="<?php echo htmlspecialchars($name); ?>" class="form-add-info" required>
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
                        <div class="list-director-checkbox">
                            <?php
                                // ดึงรายชื่อทั้งหมด
                                $all_persons_result = mysqli_query($conn, "SELECT PersonID, Firstname, Middlename, Lastname FROM person");

                                // ดึงรายชื่อผู้กำกับที่เคยถูกเลือกในหนังนี้
                                $selected_result = mysqli_query($conn, "SELECT PersonID FROM movie_person WHERE MovieID = '$movie_id' AND RoleID = 'Rol01'");
                                $selected_ids = [];
                                while ($row = mysqli_fetch_assoc($selected_result)) {
                                    $selected_ids[] = $row['PersonID'];
                                }

                                // สร้าง checkbox
                                while ($person = mysqli_fetch_assoc($all_persons_result)) {
                                    $person_id = htmlspecialchars($person['PersonID']);
                                    $full_name = htmlspecialchars($person['Firstname'] . " " . $person['Middlename'] . " " . $person['Lastname']);
                                    $checked = in_array($person_id, $selected_ids) ? "checked" : "";
                                    echo "<div class='checkbox-director'>";
                                    echo "<label>";
                                    echo "<input type='checkbox' name='director[]' value='$person_id' $checked> $full_name";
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
                                    $selected = ($r['ListID'] == $rateAge) ? 'selected' : '';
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
                                <input type="radio" name="type" value="TyM01" id="movie" <?php echo
                                    ($type=='TyM01' ) ? 'checked' : '' ; ?> required />
                                <label for="movie" class="label-type">Movie</label>
                            </div>
                            <div>
                                <input type="radio" name="type" value="TyM02" id="series" <?php echo
                                    ($type=='TyM02' ) ? 'checked' : '' ; ?> />
                                <label for="series" class="label-type">Series</label>
                            </div>
                        </div>
                    </div>
      
                    <button type="submit" name="submit" class="btn-add">Edit Movie</button>
                </div>
                <div class="add-movie-3">
                    <!-- Actor -->
                        <div class="add-movie-actor">
                            <label class="label-info">Actor</label>
                            <div class="list-actor">
                            <?php
                                $all_persons_result = mysqli_query($conn, "SELECT PersonID, Firstname, Middlename, Lastname FROM person");
                                        
                                // Get selected actors for the movie
                                $selected_result = mysqli_query($conn, "SELECT PersonID FROM movie_person WHERE MovieID = '$movie_id' AND RoleID = 'Rol02'");
                                $selected_ids = [];
                                  while ($row = mysqli_fetch_assoc($selected_result)) {
                                            $selected_ids[] = $row['PersonID'];
                                        }

                                        // Display actors
                                        while ($person = mysqli_fetch_assoc($all_persons_result)) {
                                            $person_id = htmlspecialchars($person['PersonID']);
                                        $full_name = htmlspecialchars($person['Firstname'] . " " . $person['Middlename'] . " " . $person['Lastname']);
                                        $checked = in_array($person_id, $selected_ids) ? "checked" : "";
                                        echo "<div class='deco-row'>";
                                        echo "<label>";
                                        echo "<input type='checkbox' name='actor[]' value='$person_id' $checked> $full_name";
                                        echo "</label>";
                                        echo "</div>";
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
                
                <div class="add-movie-2">
                    <!-- Description -->
                    <div class="description-add">
                        <label for="description" class="label-info">Description</label>
                        <div class="description-info">
                            <textarea id="description" name="description" class="form-add-info-description"
                                required><?php echo htmlspecialchars($description); ?></textarea>
                        </div>
                    </div>

                    <!-- Episode Information -->
                    <div class="layout-episode">
                        <div id="episode-container">
                            <label class="label-info">Episode</label>
                            <?php
                                if (isset($_GET['id'])) {
                                    $movie_id = $_GET['id'];
                                    include('test2.php'); 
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