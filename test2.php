<?php
include('config.php');

// รับค่าจากฟอร์ม
$cat_report = $_POST['fname'] ?? '';
$customerid = $_POST['customerid'] ?? '';
$report = $_POST['report'] ?? '';
$date = $_POST['date'] ?? '';
$status = 0; // status ยังไม่แก้

// เช็คก่อนว่าเคยมีการแทรกรายงานนี้แล้วหรือไม่
$sql_check = "SELECT COUNT(*) FROM Report WHERE Category_Report = ? AND CustomerID = ? AND Date = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("sis", $cat_report, $customerid, $date);
$stmt_check->execute();
$stmt_check->bind_result($count);
$stmt_check->fetch();

// ปล่อยผลลัพธ์จากคำสั่ง SELECT ก่อน
$stmt_check->free_result();

if ($count > 0) {
    // ถ้ามีข้อมูลซ้ำ ให้ทำการอัปเดตแทน
    $update = $conn->prepare("UPDATE Report SET report = ?, status = ? WHERE Category_Report = ? AND CustomerID = ? AND Date = ?");
    $update->bind_param("sis", $report, $status, $cat_report, $customerid, $date);
    if ($update->execute()) {
        echo "<script>alert('Report updated successfully'); window.location.href='manage_person.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . $update->error . "');</script>";
    }
    $update->close();
} else {
    // ถ้าไม่มีข้อมูลซ้ำ ก็ทำการแทรกข้อมูลใหม่
    $sql = $conn->prepare("INSERT INTO Report (Category_Report, CustomerID, report, Date, status) VALUES (?, ?, ?, ?, ?)");
    $sql->bind_param("sis", $cat_report, $customerid, $report, $date, $status);
    if ($sql->execute()) {
        echo "<script>alert('Report added successfully'); window.location.href='manage_person.php';</script>";
    } else {
        echo "<script>alert('Failed to add report: " . $sql->error . "');</script>";
    }
    $sql->close();
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unresolved Reports</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS if any -->
</head>
<body>

<h2>Unresolved Reports</h2>

<?php if (!empty($reports)): ?>
    <table border="1">
        <thead>
            <tr>
                <th>Category Report</th>
                <th>Customer ID</th>
                <th>Description</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reports as $report): ?>
                <tr>
                    <td><?php echo htmlspecialchars($report["Category_Report"]); ?></td>
                    <td><?php echo htmlspecialchars($report["CustomerID"]); ?></td>
                    <td><?php echo htmlspecialchars($report["description"]); ?></td>
                    <td><?php echo htmlspecialchars($report["Date"]); ?></td>
                    <td>
                        <!-- Edit Button (Update status to 1) -->
                        <form action="" method="POST" style="display:inline;">
                            <input type="hidden" name="report_id" value="<?php echo $report['Category_Report']; ?>">
                            <button type="submit" name="edit_report" onclick="return confirm('Are you sure you want to mark this report as resolved?');">Edit</button>
                        </form>
                        
                        <!-- Delete Button (Delete record) -->
                        <form action="" method="POST" style="display:inline;">
                            <input type="hidden" name="report_id" value="<?php echo $report['Category_Report']; ?>">
                            <button type="submit" name="delete_report" onclick="return confirm('Are you sure you want to delete this report?');">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No unresolved reports found.</p>
<?php endif; ?>

</body>
</html>
