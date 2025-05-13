<?php
include('config.php');

$sql = "SELECT ReportID, CustomerID, Category_Report, report, Date FROM Report WHERE status = 0 ORDER BY Date DESC";
$result = $conn->query($sql);

if (isset($_POST['edit_report'])) {
    $reportid = $_POST['reportid'];
    $customerid = $_POST['customerid']; 
    $category_report = $_POST['category_report'];
    $report = $_POST['report'];
    $date = $_POST['date'];
    $status = 1; 

    $update = "UPDATE `Report` SET `Category_Report`=?, `CustomerID`=?, `report`=?, `Date`=?, `status`=? WHERE `ReportID`=?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("sisssi", $category_report, $customerid, $report, $date, $status, $reportid);

    if ($stmt->execute()) {
        echo "<script>alert('Report updated successfully'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}

if (isset($_GET['delete_id'])) {
    $reportid = $_GET['delete_id'];  

    $delete_sql = "DELETE FROM Report WHERE ReportID = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $reportid);  

    if ($delete_stmt->execute()) {
        echo "<script>alert('Report deleted successfully'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Delete failed: " . $delete_stmt->error . "');</script>";
    }
    $delete_stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unresolved Reports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="edit-modal">
        <form method="POST" action="">
            <input type="hidden" name="reportid" id="reportid" >
            <input type="text" name="category_report" id="category_report" style="display:none;" required>

            <textarea name="report" id="report" style="display:none;" required></textarea>

            <input type="date" name="date" id="date"style="display:none;" required>

            <input type="hidden" name="customerid" id="customerid">
            
            <button type="submit" name="edit_report" style="color:white;">Update Report</button>
            <button onclick="document.getElementById('edit-modal').style.display='none'" style="color:white;">Close</button>
        </form>
        
    </div>
    <div class="table-report">
        <!-- <table> -->
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='deco-row-table'>";
                    echo "<tr>";
                    echo "<td><img src='icon/Customer.png' alt='customer icon'></td>";
                    echo "<td>" . htmlspecialchars($row['report']) . "</td>";
                    echo "<td><a href='#' class='edit-btn' data-id='" . $row['ReportID'] . "' data-customer='" . $row['CustomerID'] . "' data-category='" . htmlspecialchars($row['Category_Report']) . "' data-report='" . htmlspecialchars($row['report']) . "' data-date='" . $row['Date'] . "'>Edit</a></td>";
                    echo "<td><a href='?delete_id=" . $row['ReportID'] . "'><button><img src='icon/delete.png' alt='delete icon'></button></a></td><br>";
                    echo "</tr>";
                    echo "</div>";
                }
            } else {
                echo "<h3 style='overflow: hidden;'>No unresolved reports found.</h3>";
            }
            ?>
        <!-- </table> -->
    </div>



<script>
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const reportid = this.dataset.id;
            const customerid = this.dataset.customer;
            const category_report = this.dataset.category;
            const report = this.dataset.report;
            const date = this.dataset.date;

            document.getElementById('reportid').value = reportid;
            document.getElementById('customerid').value = customerid;  
            document.getElementById('category_report').value = category_report; 
            document.getElementById('report').value = report; 
            document.getElementById('date').value = date; 
            document.getElementById('edit-modal').style.display = 'flex';
        });
    });
</script>

</body>
</html>
