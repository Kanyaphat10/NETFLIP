<?php
    include('config.php');
    session_start();

    $createdFile = "";
    if (isset($_GET['create_file'])) {
        // Query แรก
        $sql1 = "SELECT Description, 
                         (SELECT COUNT(c.CustomerID) 
                          FROM Customer c 
                          WHERE c.Country = l.ListID) AS Number_of_user 
                  FROM List l 
                  WHERE l.ListID LIKE 'Cou%' 
                  ORDER BY Number_of_user DESC";
        $result1 = $conn->query($sql1);

        // Query ที่สอง
        $sql2 = "SELECT Name, 
                         (SELECT COUNT(o.OrderID) 
                          FROM Orders o 
                          WHERE o.CustomerID = c.CustomerID) AS Order_count 
                  FROM Customer c 
                  ORDER BY Order_count DESC";
        $result2 = $conn->query($sql2);

        // ตรวจสอบการมีข้อมูลจาก query
        if ($result1->num_rows > 0 || $result2->num_rows > 0) {
            $directory = "files";
            if (!file_exists($directory)) {
                mkdir($directory, 0777, true); // สร้างโฟลเดอร์หากยังไม่มี
            }

            // สร้างชื่อไฟล์ CSV
            $filename = $directory . "/list_" . date("Ymd_His") . ".csv";

            // เปิดไฟล์เพื่อเขียน
            $file = fopen($filename, "w");

            if ($file === false) {
                echo "Failed to create file.";
                exit;
            }

            // เขียนหัวข้อสำหรับ query แรก
            fputcsv($file, ['Description', 'Number_of_user']);
            while ($row = $result1->fetch_assoc()) {
                fputcsv($file, [$row['Description'], $row['Number_of_user']]);
            }

            // เขียนหัวข้อสำหรับ query ที่สอง
            fputcsv($file, ['Name', 'Order_count']);
            while ($row = $result2->fetch_assoc()) {
                fputcsv($file, [$row['Name'], $row['Order_count']]);
            }

            // ปิดไฟล์หลังจากเขียนเสร็จ
            fclose($file);

            // เก็บชื่อไฟล์ที่สร้างขึ้น
            $createdFile = $filename;
        }
    }
?>


<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>List Manager</title>

</head>
<body>


<!-- 📄 SECTION 2: สร้างและเปิดไฟล์ -->
<div class="section">
  <h2>📄 สร้างไฟล์ CSV จากข้อมูล</h2>
  <form method="get">
    <input type="hidden" name="create_file" value="1">
    <button type="submit" class="button">🔧 สร้างไฟล์ CSV</button>
  </form>

  <?php if ($createdFile): ?>
    <p>✅ ไฟล์ถูกสร้างแล้ว: <a href="<?= $createdFile ?>" target="_blank">📂 เปิดไฟล์ CSV</a></p>
  <?php endif; ?>
</div>
</body>
</html>
