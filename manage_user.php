<?php
include('config.php');
session_start();

$username = $email = $phone = $birthdate = $country = $customerid = $creditid = $createdate = $subscriptid = $start = $expire = $profileImage = "";
$status = 0;
$showForm = false;

if (isset($_POST['search'])) {
    $username = $_POST['username'] ?? '';

    if (!empty($username)) {
        $select = "SELECT * FROM Customer JOIN customer_subscript ON Customer.CustomerID = customer_subscript.CustomerID JOIN subscript ON subscript.SubscriptID = customer_subscript.SubscriptID JOIN package ON subscript.Name_of_package = package.Name_of_package WHERE Customer.Username = '$username'";

        $result = mysqli_query($conn, $select);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $email = $row['Email'];
            $phone = $row['Phone'];
            $birthdate = $row['Birthdate'];
            $country = $row['Country'];
            $status = $row['Status'];
            $customerid = $row['CustomerID'];
            $password = $row['Password'];
            $profileImage = base64_encode($row['ProfileImage']);
            $name_of_package = $row['Name_of_package'];
            $start = $row['StartDate'];
            $cost = $row['Cost'];
            $expire = $row['ExpireDate'];
            $createdate = $row['CreateDate'];
            $subscriptid = $row['SubscriptID'];
            $creditid = $row['CreditID'];

            $showForm = true;
        } else {
            echo "<script>alert('User not found');</script>";
        }
    }
}


if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $birthdate = $_POST['birthdate'];
    $country = $_POST['country'];
    $status = isset($_POST['status']) ? 1 : 0;

    $update = "UPDATE Customer SET 
                Email = '$email',
                Phone = '$phone',
                Birthdate = '$birthdate',
                Country = '$country',
                Status = '$status'
               WHERE Username = '$username'";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Update successful');</script>";
    } else {
        echo "<script>alert('Update failed: " . mysqli_error($conn) . "');</script>";
    }
}


if (isset($_POST['delete'])) {
    $customerid = $_POST['customerid'];

    $delete = "DELETE FROM Customer WHERE CustomerID = '$customerid'";

    if (mysqli_query($conn, $delete)) {
        echo "<script>alert('DELETE successful');</script>";
    } else {
        echo "<script>alert('DELETE failed: " . mysqli_error($conn) . "');</script>";
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage User</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include('sidebar.html'); ?>
    <?php include('topbar.html'); ?>
    <main>
        <h1>Manage User</h1>

        <div class="desktop-manage-user">
            <div class="search">
                <!-- Search Form -->
                <form action="" method="POST">
                    <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>" />
                    <input type="hidden" name="customerid" value="<?php echo htmlspecialchars($customerid); ?>" />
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

                        <!-- <input type="hidden" name="customerid" value="<?php echo htmlspecialchars($customerid); ?>" />
                        <input type="hidden" name="Password" value="<?php echo htmlspecialchars($password); ?>" /> -->

                        <div class="content-manage-user">
                            <div class="show-edit">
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

                                <div class="show-info-phone">
                                    <label for="edit-country" class="label-info">Country</label>
                                    <div class="edit-phone">
                                        <select id="edit-country" name="country" class="form-edit-info" required>
                                            <?php
                                            $country_result = mysqli_query($conn, "SELECT * FROM list WHERE ListID LIKE 'Cou%'");
                                            while ($ct = mysqli_fetch_array($country_result)) {
                                                $selected = ($ct['ListID'] == $country) ? 'selected' : '';
                                                echo '<option value="' . $ct['ListID'] . '" ' . $selected . '>' . $ct['Description'] . '</option>';
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>

                                <div class="show-info-phone">
                                    <label for="edit-phone" class="label-info">DOB</label>
                                    <div class="edit-phone">
                                        <input type="date" id="edit-birthdate" name="birthdate" value="<?php echo htmlspecialchars($birthdate); ?>" class="form-edit-info" required />
                                    </div>
                                </div>

                                <button type="submit" name="update" class="save">Save Edit</button>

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

                            <div class="subscription-user">
                                <div class="info-subscription">
                                    <h3><?php echo htmlspecialchars($name_of_package); ?></h3>
                                    <p><sup>$</sup><?php echo htmlspecialchars($cost); ?><span>/mo</span></p>

                                    <ul>
                                        <li>Start At <?php echo htmlspecialchars($start); ?></li>
                                        <li>Expire At <?php echo htmlspecialchars($expire); ?></li>
                                        <li>Create Date <?php echo htmlspecialchars($createdate); ?></li>
                                        <li>Subscript ID: <?php echo htmlspecialchars($subscriptid); ?></li>
                                        <li>Credit ID: <?php echo htmlspecialchars($creditid); ?></li>
                                    </ul>
                                </div>
                                <div class="btm-edit-subscription">
                                    <a href="select_package.php">Edit</a>
                                </div>
                            </div>

                        </div>
                    </form>

                <?php endif; ?>
            </div>
        </div>
    </main>
</body>

</html>