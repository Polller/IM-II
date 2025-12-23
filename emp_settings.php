<?php
include "connect.php";
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: signup.php");
    exit();
}

$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $oldPass = $_POST['old-password'];
    $newPass = $_POST['new-password'];
    $conPass = $_POST['confirm-password'];

    if ($newPass != $conPass) {
        echo "<script>alert('New passwords do not match');</script>";
    } else {
        $userId = $user['id'];
        $hashed_password = '';
        $query = $conn->query("SELECT registration_password FROM registration WHERE id = $userId");
        if ($query->num_rows > 0) {
            $hashed_password = $query->fetch_column();
        }

        if (password_verify($oldPass, $hashed_password)) {
            $newHashedPass = password_hash($newPass, PASSWORD_DEFAULT);
            $query = "UPDATE registration SET registration_password = '$newHashedPass' WHERE id = $userId";
            $result = mysqli_query($conn, $query);

            if ($result) {
                echo "<script>alert('Password change successful');</script>";
            } else {
                echo "<script>alert('There was an error changing your password.');</script>";
            }
        } else {
            echo "<script>alert('Old password does not match');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css" />
    <link rel="stylesheet" href="style_format.css" />
    <title>Tickets</title>
</head>

<body>
    <div class="app-container">
        <div class="sideNavBar">
            <div class="increment">
                <h1 class="incre">incre</h1>
                <h1 class="ment">ment</h1>
                <h5 style="
              margin: 0;
              margin-left: -50px;
              color: #5e18ea;
              align-self: flex-end;
            ">
                    Employee
                </h5>
            </div>
            <div class="nav-links">
                <a href="emp_dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="emp_message.php"><i class="fas fa-envelope"></i> Messages</a>
                <a href="emp_ticket.php"><i class="fas fa-ticket-alt"></i> Tickets</a>
                <a href="emp_account.php"><i class="fa-solid fa-user"></i> Account</a>
                <a href="emp_settings.php" class="active"><i class="fa-solid fa-cog"></i> Settings</a>
                <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Log Out</a>
            </div>
            <div class="profile1">
                <img src="img/account.png" alt="Profile Picture" />
                <div class="profile-info">
                    <h2><?php echo $user['fname'] . ' ' . $user['lname']; ?></h2>
                    <p>Employee</p>
                </div>
            </div>
        </div>
        <div class="main-content">
            <div class="header">Settings</div>
            <div class="admin_settings">
                <div class="password-change-form">
                    <form action="#" method="POST">
                        <div class="form-group">
                            <label for="old-password">Old Password</label>
                            <input type="password" id="old-password" name="old-password" placeholder="Old Password" />
                        </div>
                        <div class="form-group">
                            <label for="new-password">New Password</label>
                            <input type="password" id="new-password" name="new-password" placeholder="New Password" />
                        </div>
                        <div class="form-group">
                            <label for="confirm-password">Confirm Password</label>
                            <input type="password" id="confirm-password" name="confirm-password"
                                placeholder="Confirm Password" />
                        </div>
                        <button type="submit" class="btn submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>