<?php
include('config.php');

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
        $media_name = $existingMedia; // Use the existing media if not uploading new
    }

    // Update episode details
    $stmt = $conn->prepare("UPDATE episode SET Ep_name = ?, Description = ?, Media = ? WHERE MovieID = ? AND Ep = ?");
    $stmt->bind_param("sssii", $ep_name, $description, $media_name, $movie_id, $ep);
    $stmt->execute();

    echo "Episode updated successfully. <a href='edit_page.php'>Back</a>";

    // Insert additional episodes if provided
    if (!empty($_POST['ep_name'])) {
        foreach ($_POST['ep_name'] as $key => $ep_name) {
            $ep = $_POST['ep'][$key];
            $ep_description = $_POST['ep_description'][$key];

            // Handle media and cover files for new episodes
            if (isset($_FILES['media']['name'][$key]) && isset($_FILES['cover']['name'][$key])) {
                $media_name = $_FILES['media']['name'][$key];
                $media_tmp = $_FILES['media']['tmp_name'][$key];
                $cover_name = $_FILES['cover']['name'][$key];
                $cover_tmp = $_FILES['cover']['tmp_name'][$key];

                move_uploaded_file($media_tmp, "uploads/media/" . $media_name);
                move_uploaded_file($cover_tmp, "uploads/cover/" . $cover_name);
            }

            $time = $_POST['time'][$key];
            $adding_date = $_POST['adding_date'][$key];

            $stmt2 = $conn->prepare("INSERT INTO episode (ep, Ep_name, Description, Media, Cover, Time, Adding_Date, MovieID) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param("issssssi", $ep, $ep_name, $ep_description, $media_name, $cover_name, $time, $adding_date, $movie_id);
            $stmt2->execute();
        }
    }
}
?>
