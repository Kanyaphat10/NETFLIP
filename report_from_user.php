<?php
include('config.php');
session_start();

// Fetch unresolved reports from the database
$sql = "SELECT ReportID, CustomerID, Category_Report, report, Date FROM Report WHERE status = 0 ORDER BY Date DESC";
$result = $conn->query($sql);

if (isset($_POST['edit_report'])) {
    // Get the CustomerID from the hidden input
    $customerid = $_POST['customerid']; // This should be passed as a hidden field from the form
    $category_report = $_POST['category_report'];
    $report = $_POST['report'];
    $date = $_POST['date'];

    // Prepare the SQL statement to update the report
    $update_sql = "UPDATE Report SET Category_Report=?, report=?, Date=?, status=1 WHERE CustomerID=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sssi", $category_report, $report, $date, $customerid);

    if ($update_stmt->execute()) {
        echo "<script>alert('Report updated successfully'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . $update_stmt->error . "');</script>";
    }
    $update_stmt->close();
}

// Handle Delete
if (isset($_GET['delete_id'])) {
    $reportid = $_GET['delete_id'];  // Get the ReportID from the URL

    // Prepare the SQL statement to delete the report
    $delete_sql = "DELETE FROM Report WHERE ReportID = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $reportid);  // 'i' means integer for ReportID

    if ($delete_stmt->execute()) {
        echo "<script>alert('Report deleted successfully'); window.location.href='report_from_user.php';</script>";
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
    <div class="table-report">
        <table>
            <tr>
                <th>Customer</th>
                <th>Report</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                // Loop through the result set and display each row
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><img src='icon/Customer.png' alt='customer icon'></td>";
                    echo "<td>" . htmlspecialchars($row['report']) . "</td>";
                    echo "<td><a href='#' class='edit-btn' data-id='" . $row['ReportID'] . "' data-customer='" . $row['CustomerID'] . "' data-category='" . htmlspecialchars($row['Category_Report']) . "' data-report='" . htmlspecialchars($row['report']) . "' data-date='" . $row['Date'] . "'>Edit</a></td>";
                    echo "<td><a href='?delete_id=" . $row['ReportID'] . "'><button><img src='icon/delete.png' alt='delete icon'></button></a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No unresolved reports found.</td></tr>";
            }
            ?>
        </table>
    </div>

   <!-- Modal for Editing Report -->
<div id="edit-modal" style="display:none;">
    <form method="POST" action="">
        <label for="category_report">Category:</label>
        <input type="text" name="category_report" id="category_report" required>

        <label for="report">Report:</label>
        <textarea name="report" id="report" required></textarea>

        <label for="date">Date:</label>
        <input type="date" name="date" id="date" required>

        <!-- Hidden field for CustomerID -->
        <input type="hidden" name="customerid" id="customerid">
        <button type="submit" name="edit_report">Update Report</button>
    </form>
    <button onclick="document.getElementById('edit-modal').style.display='none'">Close</button>
</div>

<script>
    // Open the modal when "Edit" is clicked
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const customerid = this.dataset.id;
            const category_report = this.dataset.category;
            const report = this.dataset.report;
            const date = this.dataset.date;

            // Populate modal with current values
            document.getElementById('customerid').value = customerid;  // Set CustomerID
            document.getElementById('category_report').value = category_report; // Set category report
            document.getElementById('report').value = report; // Set report text
            document.getElementById('date').value = date; // Set date value

            // Show the modal
            document.getElementById('edit-modal').style.display = 'block';
        });
    });
</script>

</body>
</html>
