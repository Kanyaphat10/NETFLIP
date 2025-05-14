<?php
include('config.php');
session_start();

// ==== ถ้าเป็นการ submit ฟอร์ม ====
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $movie_id = $_POST['MovieID'];
    $ep = $_POST['Ep'];
    $name = $_POST['Name'];
    $ep_name = $_POST['Ep_name'];
    $description = $_POST['Description'];
    $existingMedia = $_POST['ExistingMedia'];

    // Handle media file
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


<?php
$sql = "SELECT * FROM movie JOIN episode ON movie.MovieID = episode.MovieID WHERE movie.MovieID = 14";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Movie Episodes</title>
    <link rel="stylesheet" href="style.css">
    <style> 
    form { border: 1px solid #ccc; padding: 10px; margin-bottom: 15px; }
        input[type=text], textarea { width: 100%; padding: 5px; margin: 5px 0; }
        input[type=submit] { padding: 6px 12px; }
    </style>
    <script> 
    function addEpisode() {
            console.log("addEpisode function called"); // ตรวจสอบว่าฟังก์ชันถูกเรียกจริง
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
<body>
    <h2>Edit Movie Episodes</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="MovieID" value="<?php echo $row['MovieID']; ?>">
                <input type="hidden" name="Ep" value="<?php echo $row['Ep']; ?>">
                
                <input type="text" name="Name" value="<?php echo htmlspecialchars($row['Name']); ?>">

                <label>Episode Number</label>
                <input type="text" name="Ep_name" value="<?php echo htmlspecialchars($row['Ep_name']); ?>">

                <label>Description</label>
                <textarea name="Description"><?php echo htmlspecialchars($row['Description']); ?></textarea>

                <label>Media File</label>
                <input type="file" name="MediaFile">
                <input type="hidden" name="ExistingMedia" value="<?php echo htmlspecialchars($row['Media']); ?>">
                <p>Current: <?php echo htmlspecialchars($row['Media']); ?></p>

                <input type="submit" name="submit" value="Update">
                <div id="episode-container"></div>
                <button type="button" onclick="addEpisode()">Add Episode</button>
            </form>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No episodes found.</p>
    <?php endif; ?>
</body>
</html>

<?php $conn->close(); ?>
