<?php
include('config.php');
session_start();

$movieID = isset($_SESSION['movieID']) ? $_SESSION['movieID'] : (isset($_GET['movieID']) ? $_GET['movieID'] : null);

if (!$movieID) {
    // Handle the error if movieID is not available
    echo "<script>alert('Movie ID not found!');</script>";
    exit();
}

if (isset($_POST['submit'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        echo "<pre>";
        print_r($_POST);  // ดูค่าของ $_POST ที่ส่งมาจากฟอร์ม
        echo "</pre>";

        $ep = $_POST['ep'];
        $cover = $_POST['cover'];
        $ename = $_POST['ename'];
        $duration = $_POST['duration'];
        $media = $_POST['media'];
        $atime = $_POST['atime'];
        $descriptionE = $_POST['descriptionE'];


        $stmt = $conn->prepare("INSERT INTO episode(Ep, Ep_name, Description, Media, cover, Time, Adding_Date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issbbss", $ep, $ename, $descriptionE, $media, $cover, $duration, $atime);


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
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <style></style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            let episodeCount = 1;
            $("#btn1").click(function() {
                $("#episode-list").append(`
                <div id="add-episode">
                    <div class="image-episode">
                        <div id="preview-container">
                            <img class="preview-image" src="icon/Ep_ Cover.png" alt="Image Preview" />
                        </div>
                        <input type="file" class="cover" name="cover[]" accept="image/*" style="display: none;" onchange="previewImage(event)">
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
                            <textarea name="descriptionE[]" id="descriptionE" class="form-add-info-description-episode"></textarea>
                        </div>
                        <div>
                            <input type="hidden" name="ep[]" id="ep" class="form-add-info-episode" value="Ep${episodeCount}">
                        </div>
                    </div>
                </div>
                `);
                episodeCount++;
            });
        });

        function previewImage(event) {
            var reader = new FileReader();

            reader.onload = function() {
                var previewImage = $(event.target).closest('.image-episode').find('.preview-image')[0];

                if (previewImage) {
                    previewImage.src = reader.result;
                }
            };

            reader.readAsDataURL(event.target.files[0]);
        }

        function handleFile(event) {
            var file = event.target.files[0];
            console.log(file.name);
        }
    </script>
</head>

<body>
    <form action="" method="POST">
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
                    <input type="file" id="media" name="media" class="form-add-info-episode" style="display: none;" onchange="handleFile(event)">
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
        <button class="btn-add" name="submit">Add Movie</button>
    </form>
</body>

</html>