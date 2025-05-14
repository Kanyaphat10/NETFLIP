<?php

// รับ movie_id
if (!isset($movie_id) && isset($_GET['id'])) {
    $movie_id = $_GET['id'];
}

// ตรวจสอบ MovieID และดึงข้อมูล
if (isset($movie_id)) {
    // นับจำนวน Episode เพื่อใช้ใน JavaScript
    $episodeCountSQL = "SELECT COUNT(*) AS total FROM episode WHERE MovieID = ?";
    $stmt = $conn->prepare($episodeCountSQL);
    $stmt->bind_param("i", $movie_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $episodeCountRow = $result->fetch_assoc();
    $episodeCountFromDB = (int)$episodeCountRow['total'];
    $stmt->close();

    // ดึงข้อมูล Episode ทั้งหมด
    $sql = "SELECT * FROM episode WHERE MovieID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $movie_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    echo "<p style='color:red;'>Movie ID not provided.</p>";
    exit;
}

// อัปเดตข้อมูล Episode ถ้ามีการกด submit
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
    $movie_id = $_POST['movie_id'];
    $ep = $_POST['Ep'];
    $ep_name = $_POST['Name'];
    $time = $_POST['Time'];
    $adate = $_POST['adate'];
    $description = $_POST['Description'];

    // ตรวจสอบ media ที่มีอยู่
    $existingMedia = $_POST['ExistingMedia'] ?? '';

    if (!empty($_FILES['MediaFile']['name'])) {
        $media_name = basename($_FILES['MediaFile']['name']);
        $media_tmp = $_FILES['MediaFile']['tmp_name'];
        move_uploaded_file($media_tmp, "uploads/media/" . $media_name);
    } else {
        $media_name = $existingMedia;
    }

    // Update episode details
    $stmt = $conn->prepare("UPDATE episode SET Ep_name = ?, Description = ?, Media = ? WHERE MovieID = ? AND Ep = ?");
    $stmt->bind_param("sssii", $ep_name, $description, $media_name, $movie_id, $ep);
    $stmt->execute();
    echo "<pre>";
    print_r($_POST);  // แสดงค่าทั้งหมดที่ถูกส่งมาใน POST
    echo "</pre>";

    // Insert additional episodes
    if (!empty($_POST['ep_name'])) {
        foreach ($_POST['ep_name'] as $key => $new_ep_name) {
            $new_ep = $_POST['ep'][$key];
            $ep_description = $_POST['ep_description'][$key];
            $time = $_POST['time'][$key];
            $adding_date = $_POST['adding_date'][$key];

            $media_name = $_FILES['media']['name'][$key];
            $media_tmp = $_FILES['media']['tmp_name'][$key];
            $cover_name = $_FILES['cover']['name'][$key];
            $cover_tmp = $_FILES['cover']['tmp_name'][$key];

            move_uploaded_file($media_tmp, "uploads/media/" . $media_name);
            move_uploaded_file($cover_tmp, "uploads/cover/" . $cover_name);

            $stmt2 = $conn->prepare("INSERT INTO episode (ep, Ep_name, Description, Media, Cover, Time, Adding_Date, MovieID) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param("issssssi", $new_ep, $new_ep_name, $ep_description, $media_name, $cover_name, $time, $adding_date, $movie_id);
            $stmt2->execute();
        }
    }


    echo "Episode updated and inserted successfully. <a href='edit_page.php'>Back</a>";
    exit();


}

?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Movie Episodes</title>
    <link rel="stylesheet" href="style.css">
    <script>
        let episodeCount = <?php echo $episodeCountFromDB; ?>;

        function addEpisode() {
            episodeCount++;

            const episodeContainer = document.getElementById("episode-container");
            const newEpisode = document.createElement("div");
            newEpisode.classList.add("episode");

            newEpisode.innerHTML = `
                <input type="hidden" name="ep[]" value="${episodeCount}">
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
                    <h3 class="ep-num">${episodeCount}</h3>
                </div>`;
            episodeContainer.appendChild(newEpisode);
        }

        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const imageContainer = event.target.closest('.image-episode');
                const previewImage = imageContainer.querySelector('.preview-image');
                previewImage.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        function openCoverFileInput(button) {
            button.closest('.image-episode').querySelector('input[type="file"]').click();
        }

        function openMediaFileInput(button) {
            button.closest('.media-add').querySelector('input[type="file"]').click();
        }

        function handleFile(event) {
            const fileName = event.target.files[0]?.name || "Media";
            event.target.nextElementSibling.querySelector('span').textContent = fileName;
        }
    </script>
</head>
<body>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="movie_id" value="<?php echo $movie_id; ?>">
                <input type="hidden" name="Ep" value="<?php echo $row['Ep']; ?>">
                <input type="hidden" name="MovieID" value="<?php echo $row['MovieID']; ?>">

                <label>Media File</label>
                <input type="file" name="MediaFile">
                <input type="hidden" name="ExistingMedia" value="<?php echo htmlspecialchars($row['Media']); ?>">

                <div class="episode-info">
                    <input type="text" name="Name" class="form-add-info-episode" value="<?php echo htmlspecialchars($row['Ep_name']); ?>" required>
                    <input type="time" name="Time" class="form-add-info-episode" step="1" value="<?php echo htmlspecialchars($row['Time']); ?>" required>
                    <input type="date" name="adate" class="form-add-info-episode" value="<?php echo htmlspecialchars($row['Adding_Date']); ?>" required>
                    <textarea name="Description" class="form-add-info-description-episode" required><?php echo htmlspecialchars($row['Description']); ?></textarea>
                    <h3 class="ep-num"><?php echo htmlspecialchars($row['Ep']); ?></h3>
                </div>

                <input type="submit" name="submit" value="Update">
            </form>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No episodes found.</p>
    <?php endif; ?>

    <div id="episode-container"></div>
    <button type="button" onclick="addEpisode()">Add Episode</button>

</body>
</html>
