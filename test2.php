<?php
include('config.php');
session_start();

$username = $email = $phone = $firstname = $middlename = $lastname = $rank = $password = "";

$showForm = false;

if (isset($_POST['search'])) {
    $username = $_POST['username'] ?? '';
    if (!empty($username)) {
        $select = "SELECT Firstname, Middlename, Lastname, Password, Email, Phone, list.Description AS Rank FROM admin JOIN list ON admin.Rank = list.ListID WHERE admin.Username = ?";
        $stmt = mysqli_prepare($conn, $select);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $firstname = $row['Firstname'];
            $middlename = $row['Middlename'];
            $lastname = $row['Lastname'];
            $password = $row['Password'];
            $phone = $row['Phone'];
            $email = $row['Email'];
            $rank = $row['Rank'];
            $showForm = true;
        } else {
            echo "<script>alert('User not found');</script>";
        }
    }
}


if (isset($_POST['update'])) {
    $firstname = isset($_POST['firstname']) ? $_POST['firstname'] : '';
    $middlename = isset($_POST['middlename']) ? $_POST['middlename'] : '';
    $lastname = isset($_POST['lastname']) ? $_POST['lastname'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $rank = isset($_POST['rank']) ? $_POST['rank'] : '';
    $username = $_POST['username']; // Get the username for the WHERE clause
    
    $update = "UPDATE `admin` SET 
                `Firstname` = ?, 
                `Middlename` = ?, 
                `Lastname` = ?, 
                `Email` = ?, 
                `Phone` = ?, 
                `Rank` = ? 
               WHERE `username` = ?";
    
    // Prepare the statement
    $stmt = mysqli_prepare($conn, $update);

    if ($stmt) {
        // Bind the parameters
        mysqli_stmt_bind_param($stmt, "sssssss", $firstname, $middlename, $lastname, $email, $phone, $rank, $username);
        
        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Update successful');</script>";
        } else {
            echo "<script>alert('Update failed: " . mysqli_stmt_error($stmt) . "');</script>";
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Prepared statement failed: " . mysqli_error($conn) . "');</script>";
    }
}






if (isset($_POST['delete'])) {
    // Make sure the 'username' field is set in the form
    if (isset($_POST['username']) && !empty($_POST['username'])) {
        $username = $_POST['username'];

        // Prepare the DELETE query
        $delete = "DELETE FROM admin WHERE username = ?";

        // Prepare statement
        $stmt = mysqli_prepare($conn, $delete);

        if ($stmt) {
            // Bind the parameter
            mysqli_stmt_bind_param($stmt, "s", $username);
            
            // Execute the statement
            $executeResult = mysqli_stmt_execute($stmt);

            // Check for success or failure
            if ($executeResult) {
                // Check if any row was affected (deleted)
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    echo "<script>alert('DELETE successful');</script>";
                } else {
                    echo "<script>alert('No user found with the username: $username');</script>";
                }
            } else {
                echo "<script>alert('DELETE failed: " . mysqli_stmt_error($stmt) . "');</script>";
            }

            // Close the statement
            mysqli_stmt_close($stmt);
        } else {
            echo "<script>alert('Prepared statement failed: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Username is required for deletion');</script>";
    }
}




?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admin</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>
    <main>
        <h1>Manage Admin</h1>

        <div class="desktop-manage-user">
            <div class="search">
                <!-- Search Form -->
                <form action="" method="POST">
                    <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>" />

                    <div class="search-username">
                        <input type="text" name="username" required class="form-search" placeholder="Username" />
                        <button type="submit" name="search" class="search-button">
                            <img src="icon/material-symbols_search.png" alt="search-icon">
                        </button>
                    </div>
                </form>
            </div>


            <div class="manage-user">
                <?php if ($showForm): ?>
                    <form action="" method="POST">
                        <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>" />

                        <div class="content-manage-user">
                            <div class="show-edit">
                                <div class="show-info-firstname">
                                    <label for="edit-firstname" class="label-info">Fistname</label>
                                    <div class="edit-firstname">
                                        <input type="text" id="edit-firstname" name="firstname" value="<?php echo htmlspecialchars($firstname); ?>" class="form-edit-info" required />
                                    </div>
                                </div>
                                <div class="show-info-middlename">
                                    <label for="edit-middlename" class="label-info">Middlename</label>
                                    <div class="edit-middlename">
                                        <input type="text" id="edit-middlename" name="middlename" value="<?php echo htmlspecialchars($middlename); ?>" class="form-edit-info" required />
                                    </div>
                                </div>
                                <div class="show-info-lastname">
                                    <label for="edit-lastname" class="label-info">Lastname</label>
                                    <div class="edit-lastname">
                                        <input type="text" id="edit-lastname" name="lastname" value="<?php echo htmlspecialchars($lastname); ?>" class="form-edit-info" required />
                                    </div>
                                </div>
                            
                                <div class="show-info-email">
                                    <label for="edit-email" class="label-info">Email</label>
                                    <div class="edit-email">
                                        <input type="text" id="edit-email" name="email" value="<?php echo htmlspecialchars($email); ?>" class="form-edit-info" required />
                                    </div>
                                </div>

                                <div class="show-info-phone">
                                    <label for="edit-phone" class="label-info">Phone</label>
                                    <div class="edit-phone">
                                        <input type="number" id="edit-phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" class="form-edit-info" required />
                                    </div>
                                </div>

                                <div class="show-info-rank">
                                    <label for="edit-rank" class="label-info">Rank</label>
                                    <div class="edit-phone">
                                        <select id="edit-rank" name="rank" class="form-edit-info" required>
                                            <?php
                                            $country_result = mysqli_query($conn, "SELECT * FROM list WHERE ListID LIKE 'Rank%'");
                                            while ($ct = mysqli_fetch_array($country_result)) {
                                                $selected = ($ct['ListID'] == $rank) ? 'selected' : '';
                                                echo '<option value="' . $ct['ListID'] . '" ' . $selected . '>' . $ct['Description'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>


                                <button type="submit" name="update" class="save">Save Edit</button>
                                <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>" />
                                <button type="submit" name="delete" class="delete" onclick="return confirm('Are you sure you want to delete this user?');">Delete User</button>

                            </div>

                            <div class="show-profile">
                                <?php if (!empty($profileImage)): ?>
                                    <label>Profile Image:</label><br>
                                    <img src="data:image/jpeg;base64,<?php echo $profileImage; ?>" width="150"><br><br>
                                <?php else: ?>
                                    <img src="icon/User.png" width="150"><br><br>
                                <?php endif; ?>
                                <h1 name="username"><?php echo htmlspecialchars($username); ?></h1>
                                <label name="Password">Password : <?php echo htmlspecialchars($password); ?></label>
                            </div>

                        </div>
                    </form>

                <?php endif; ?>
            </div>
        </div>
        <div class="switch">
            <a href="Super_manage_user.php">Switch to Admin</a>
        </div