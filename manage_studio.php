<?php
include('config.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Studio</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="desktop-manage-studio">
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>

    <main>
        <h1>Manage Studio</h1>
        <div class="desktop-manage-studio">
            <div class="btn-manage-studio">
                <a href="manage_person.php" class="person">Manage Person</a>
                <a href="add_studio.php" class="studio">Add Studio</a>
                <div class="edit-studio-btn">
                    <a href="edit_studio.php" id="editStudioLink" class="edit-studio">Edit Studio</a>
                </div>
            </div>
            <div class="table-manage-studio">
                <form action="" method="POST">
                    <table>
                        <tr>
                            <th>Studio Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Website</th>
                        </tr>
                        <?php
                        $sql = "SELECT `Name`, `Phone`, `Email`, `Website` FROM `studio`";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr onclick='showEditButton(this, \"" . $row["Name"] . "\")'>";
                                echo "<td>" . $row["Name"] . "</td>";
                                echo "<td>" . $row["Phone"] . "</td>";
                                echo "<td>" . $row["Email"] . "</td>";
                                echo "<td>" . $row["Website"] . "</td>";
                                echo "</tr>";

                            }
                        } else {
                            echo "<tr><td colspan='4'>No results found</td></tr>";
                        }
                        ?>
                    </table>
                </form>
            </div>
        </div>
    </main>

    <!-- <script>
        function showEditButton(row, studioId, studioName) {
            // ลบคลาส 'clicked' จากทุกแถวก่อนหน้า
            const rows = document.querySelectorAll("table tr");
            rows.forEach(row => row.classList.remove("clicked"));

            // เพิ่มคลาส 'clicked' ให้แถวที่ถูกคลิก
            row.classList.add("clicked");

            // เปลี่ยน URL ของปุ่ม Edit Studio ให้ไปยังหน้า edit_studio.php พร้อมกับ studio ID และ name
            const editLink = document.getElementById("editStudioLink");
            editLink.href = "edit_studio.php?StudioID=" + studioId + "&name=" + encodeURIComponent(studioName);

            // แสดงปุ่ม Edit Studio
            const editBtnDiv = document.querySelector('.edit-studio-btn');
            editBtnDiv.style.display = 'block';
        }
    </script> -->

</body>

</html>