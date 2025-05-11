<?php
include('config.php');
if (isset($_POST['submit'])) {
    if (!empty($_FILES['file']['name'][0])) {
        foreach ($_FILES['file']['tmp_name'] as $index => $fileTmpPath) {
            if ($_FILES['file']['error'][$index] === 0) {
                $fileName = $_FILES['file']['name'][$index];
                $fileType = $_FILES['file']['type'][$index];
                $fileData = file_get_contents($fileTmpPath);

                $stmt = $conn->prepare("INSERT INTO files (name, type, data) VALUES (?, ?, ?)");
                $null = NULL;
                $stmt->bind_param("ssb", $fileName, $fileType, $null);
                $stmt->send_long_data(2, $fileData);

                if ($stmt->execute()) {
                    echo "✅ อัปโหลดไฟล์ตอน '$fileName' สำเร็จ (" . strlen($fileData) . " bytes)<br>";
                } else {
                    echo "❌ ตอน '$fileName' เกิดข้อผิดพลาด: " . $stmt->error . "<br>";
                }

                $stmt->close();
            }
        }
        $conn->close();
    } else {
        echo "❌ ไม่มีไฟล์หรือเกิดข้อผิดพลาดในการอัปโหลด";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Upload</title>
    <script>
        let episodeCount = 1;

        function addEpisodeRow() {
            const container = document.getElementById('episodes');
            const newDiv = document.createElement('div');
            newDiv.className = "episode-row";
            newDiv.innerHTML = `
        <label>Episode ${episodeCount}:</label>
        <input type="file" name="file[]"><br>
      `;
            container.appendChild(newDiv);
            episodeCount++;
        }
    </script>
</head>

<body>
    <form method="post" enctype="multipart/form-data">
        <div id="episodes">
            <div class="episode-row">
                <label>Episode 1:</label>
                <input type="file" name="file[]"><br>
            </div>
        </div>
        <button type="button" onclick="addEpisodeRow()">➕ เพิ่มตอน</button><br><br>
        <button type="submit" name="submit">Submit</button>
    </form>
</body>

</html>