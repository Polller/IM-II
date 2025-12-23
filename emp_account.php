<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: signup.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="style_format.css">
    <title>Tickets</title>
</head>
<body>
    <div class="app-container">
        <div class="sideNavBar">
            <div class="increment">
                <h1 class="incre">incre</h1>
                <h1 class="ment">ment</h1>
                <h5
            style="
              margin: 0;
              margin-left: -50px;
              color: #5e18ea;
              align-self: flex-end;
            "
          >
            Employee
          </h5>
            </div>
            <div class="nav-links">
                <a href="emp_dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="emp_message.php"><i class="fas fa-envelope"></i> Messages</a>
                <a href="emp_ticket.php"><i class="fas fa-ticket-alt"></i> Tickets</a>
                <a href="emp_account.php" class="active"><i class="fa-solid fa-user"></i> Account</a>
                <a href="emp_settings.php"><i class="fa-solid fa-cog"></i> Settings</a>
                <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Log Out</a>
            </div>
            
            <div class="profile1">
                <img src="img/account.png" alt="Profile Picture">
                <div class="profile-info">
                    <h2><?php echo $user['fname'] . ' ' . $user['lname']; ?></h2>
                    <p>Employee</p>

                </div>
            </div>
        </div>
        <div class="main-content">
            <div class="header">
                Account
            </div>
            <div class="employee-card">
                <div class="employee-details">
                    <div class="profile-picture">
                        <img src="img/account.png" alt="Profile Picture">
                    </div>
                    <div class="employee-info">
                        <h2><?php echo $user['fname'] . ' ' . $user['lname']; ?></h2>
                    </div>
                </div>
                <div class="additional-info">
                    <div class="left-info">
                        <p>First Name: <?php echo $user['fname']; ?></p>
                        <p>Last Name: <?php echo $user['lname']; ?></p>
                        <p>Contact number: <?php echo $user['phone']; ?></p>
                    </div>
                    <div class="right-info">
                        <p>Date of Birth: <?php echo $user['email']; ?></p>
                        <p>Gender: <?php echo $user['gender']; ?></p>
                        <p>Address: <?php echo $user['email']; ?></p>
                    </div>
                </div>
                <div class="action-button">
                    <button class="btn_change-password">Change Password</button>
                </div>
            </div>
        </div>
</body>
</html>