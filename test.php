<?php
include('config.php');
session_start();

if (isset($_POST['submit'])) {
  // รับข้อมูลจากฟอร์ม
  $name = $_POST['movie_name'];
  $rate_age = $_POST['rate-age'];
  $rate = 0;  // ค่าเริ่มต้น
  $studio = $_POST['studio'];
  $type = $_POST['type'];
  $country = $_POST['country'];
  $description = $_POST['description'];
  $p_year = $_POST['production-year'];
  $e_date = $_POST['expire-date'];

  // เพิ่มข้อมูลในตาราง movie
  $stmt = $conn->prepare("INSERT INTO movie (Name, RateAge, Rate, StudioID, Type, Country, Description, Production_year, ExpireDate) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssdisssis", $name, $rate_age, $rate, $studio, $type, $country, $description, $p_year, $e_date);
  $stmt->execute();
  $movie_id = $stmt->insert_id; // ใช้ MovieID ที่ได้จากการเพิ่มข้อมูล

  // เพิ่มข้อมูลในตาราง episode
  if (!empty($_POST['ep_name'])) {
    foreach ($_POST['ep_name'] as $key => $ep_name) {
      $ep = $_POST['ep'][$key];
      $ep_description = $_POST['ep_description'][$key];

      // ตรวจสอบว่ามีไฟล์อัปโหลดจริง
      if (isset($_FILES['media']['name'][$key]) && isset($_FILES['cover']['name'][$key])) {
        $media_name = $_FILES['media']['name'][$key];
        $media_tmp = $_FILES['media']['tmp_name'][$key];
        $cover_name = $_FILES['cover']['name'][$key];
        $cover_tmp = $_FILES['cover']['tmp_name'][$key];

        move_uploaded_file($media_tmp, "uploads/media/" . $media_name);
        move_uploaded_file($cover_tmp, "uploads/cover/" . $cover_name);
      } else {
        // ถ้าไม่มีไฟล์ให้ข้าม loop นี้
        continue;
      }

      $time = $_POST['time'][$key];
      $adding_date = $_POST['adding_date'][$key];

      // bind_param ต้องตรงกับจำนวน argument และลำดับ
      $stmt2 = $conn->prepare("INSERT INTO episode (ep, Ep_name, Description, Media, Cover, Time, Adding_Date, MovieID) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
      $stmt2->bind_param("issssssi", $ep, $ep_name, $ep_description, $media_name, $cover_name, $time, $adding_date, $movie_id);
      $stmt2->execute();
    }
  }



  echo "Movie and Episodes added successfully!";
  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Movie and Episodes</title>
  <script>
    // ฟังก์ชันเพิ่มตอนใหม่
    function addEpisode() {
      const episodeContainer = document.getElementById("episode-container");
      const episodeCount = episodeContainer.children.length;

      // สร้างฟอร์มสำหรับตอนใหม่
      const newEpisode = document.createElement("div");
      newEpisode.classList.add("episode");
      newEpisode.innerHTML = `
          <h4>Episode ${episodeCount + 1}</h4>
          <input type="hidden" name="ep[]" value="${episodeCount + 1}">
          <label for="ep_name[]">Episode Name:</label>
          <input type="text" name="ep_name[]" placeholder="Enter episode name" required><br>
          <label for="ep_description[]">Episode Description:</label>
          <textarea name="ep_description[]" placeholder="Enter episode description" required></textarea><br>
          <label for="media[]">Media:</label>
          <input type="file" name="media[]" required><br>
          <label for="cover[]">Cover Image:</label>
          <input type="file" name="cover[]" required><br>
          <label for="time[]">Episode Time:</label>
          <input type="time" name="time[]" required><br>
          <label for="adding_date[]">Adding Date:</label>
          <input type="date" name="adding_date[]" required><br><br>
      `;

      episodeContainer.appendChild(newEpisode);
    }
  </script>
</head>

<body>
  <form action="test.php" method="POST" enctype="multipart/form-data">
    <!-- Movie Name -->
    <div>
      <label for="movie_name">Movie Name:</label>
      <input type="text" id="movie_name" name="movie_name" placeholder="Enter movie name" required>
    </div>

    <!-- Rate Age -->
    <div>
      <label for="rate-age">Rate Age:</label>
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

    <!-- Studio -->
    <div>
      <label for="studio">Studio:</label>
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

    <!-- Type (Movie/Series) -->
    <div>
      <label for="type">Type:</label>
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

    <!-- Country -->
    <div>
      <label for="country">Country:</label>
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

    <!-- Description -->
    <div>
      <label for="description">Description:</label>
      <textarea id="description" name="description" placeholder="Enter movie description" required></textarea>
    </div>

    <!-- Production Year -->
    <div>
      <label for="production-year">Production Year:</label>
      <input type="number" id="production-year" name="production-year" placeholder="Enter production year" required>
    </div>

    <!-- Expire Date -->
    <div>
      <label for="expire-date">Expire Date:</label>
      <input type="date" id="expire-date" name="expire-date" required>
    </div>

    <!-- Episode Information -->
    <h3>Episode Information</h3>
    <div id="episode-container">
      <!-- Episode form will be appended here -->
    </div>
    <button type="button" onclick="addEpisode()">Add Episode</button><br><br>

    <button type="submit" name="submit">Submit</button>
  </form>
</body>

</html>