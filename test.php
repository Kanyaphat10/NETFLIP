<?php
include('config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['movie_name'];
    $studio = $_POST['movie_studio'];
    $director = $_POST['director'];
    $country = $_POST['country'];
    $year = $_POST['production_year'];
    $expire = $_POST['expire_date'];
    $rate = $_POST['rate_age'];

    // ป้องกัน SQL Injection
    $stmt = $conn->prepare("INSERT INTO movies (name, studio, director, country, production_year, expire_date, rate_age) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $studio, $director, $country, $year, $expire, $rate);

    if ($stmt->execute()) {
        echo "<script>alert('Movie added successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Add Movie</title>
  <link rel="stylesheet" href="style.css"/>
</head>
<body>
  <?php include('sidebar.html'); ?>
  <?php include('topbar.html'); ?>

  <main>
    <h1>Add Movie</h1>
    <form method="POST" action="" class="desktop-about-movie-add">
      <div class="add-info">

        <!-- name -->
        <label class="label-info">Name</label>
        <input type="text" name="movie_name" placeholder="Enter movie name" class="form-add-info" required />

        <!-- studio -->
        <label class="label-info">Studio</label>
        <select name="movie_studio" required>
          <option value="Apple">Apple</option>
          <option value="Warner">Warner</option>
          <option value="Sony">Sony</option>
        </select>

        <!-- director -->
        <label class="label-info">Director</label>
        <input type="text" name="director" placeholder="Enter director name" class="form-add-info" required />

        <!-- country -->
        <label class="label-info">Country</label>
        <input type="text" name="country" placeholder="Enter country" class="form-add-info" required />

        <!-- production year -->
        <label class="label-info">Production Year</label>
        <input type="number" name="production_year" placeholder="e.g. 2024" class="form-add-info" required />

        <!-- expire date -->
        <label class="label-info">Expire Date</label>
        <input type="date" name="expire_date" class="form-add-info" required />

        <!-- rate age -->
        <label class="label-info">Rate Age</label>
        <input type="text" name="rate_age" placeholder="e.g. PG-13" class="form-add-info" required />

        <br/>
        <button type="submit">Add Movie</button>
      </div>
    </form>
  </main>
</body>
</html>
