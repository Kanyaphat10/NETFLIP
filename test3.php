<?php
include('config.php');
session_start();
// ถ้ามีการส่งคำค้นหามา จะตอบกลับ JSON (AJAX)
if (isset($_GET['q'])) {
    $sql = "SELECT list.Description, list.ListID FROM list WHERE listID LIKE 'GeM%'";
    $result = $conn->query($sql);

    $genres = [];
    while ($row = $result->fetch_assoc()) {
        $genres[] = $row;
    }
    echo json_encode($genres);
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Genre List</title>
    <style>
        table {
            width: 300px;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h3>Genre</h3>
    <input type="text" id="searchInput" placeholder="Search...">

    <table style="height: 200px; overflow-y: scroll;">
        <tbody id="genreList">
            <!-- data will be loaded here -->
        </tbody>
    </table>

    <script>
        function loadGenres(query = "") {
            fetch("<?php echo $_SERVER['PHP_SELF']; ?>?q=" + encodeURIComponent(query))
                .then(res => res.json())
                .then(data => {
                    let html = "";
                    data.forEach(genre => {
                        html += `
              <tr>
                <td><input type="checkbox" name="genre[]" value="${genre.ListID}"></td>
                <td>${genre.Description}</td>
              </tr>`;
                    });
                    document.getElementById("genreList").innerHTML = html;
                });
        }

        document.getElementById("searchInput").addEventListener("input", e => {
            loadGenres(e.target.value);
        });

        loadGenres(); // load on first load
    </script>
</body>

</html>