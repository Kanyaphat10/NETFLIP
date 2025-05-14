<?php
include('config.php');
session_start();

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
            <form method="post" action="update_episode.php" enctype="multipart/form-data">
                <input type="hidden" name="MovieID" value="<?php echo $row['MovieID']; ?>">
                <input type="hidden" name="Ep" value="<?php echo $row['Ep']; ?>">

                <label>Movie Name</label>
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
                <div id="episode-container"></div> <!-- เพิ่มที่นี่เพื่อให้การสร้างช่องเพิ่ม episode ทำงานได้ -->
                <button type="button" onclick="addEpisode()">Add Episode</button>

            </form>

        <?php endwhile; ?>
    <?php else: ?>
        <p>No episodes found.</p>
    <?php endif; ?>

</body>
</html>

