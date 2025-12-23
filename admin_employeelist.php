<?php
include "connect.php";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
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
                <h5 style="margin: 0; margin-left: -50px; color: #5E18EA; align-self: flex-end;">Admin</h5>
            </div>

            <div class="nav-links">
                <a href="admin_dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="admin_employeelist.php" class="active"><i class="fas fa-envelope"></i> Employee List</a>
                <a href="admin_assigntickets.php"><i class="fas fa-ticket-alt"></i> Assign Tickets</a>
                <a href="admin_accountapproval.php"><i class="fa-solid fa-user"></i> Account Approval</a>
                <a href="admin_settings.php"><i class="fa-solid fa-cog"></i> Settings</a>
            </div>
            <div class="profile1">
                <div class="profile-info">
                    <div class="nav-links">
                        <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Log Out</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-content">
            <div class="header_message">
                Employee list
            </div>
            <div class="employee-card">
                <div class="employee-details">
                    <div class="profile-picture">
                        <img src="img/account.png" alt="Profile Picture">
                    </div>
                    <div class="employee-info">
                        <h2><u>Nicole Joligon</u></h2>
                        <p>Employee ID:00123</p>
                    </div>
                </div>
                <div class="additional-info">
                    <div class="left-info">
                        <p>First Name: Nicole</p>
                        <p>Last Name: Joligon</p>
                        <p>Contact Number: 09928274143</p>
                    </div>
                    <div class="right-info">
                        <p>Date of Birth: 11-22-1999</p>
                        <p>Gender: Female</p>
                        <p>Address: Liloan Cebu</p>
                    </div>
                </div>
            </div>

            <div class="employee-card">
                <div class="employee-details">
                    <div class="profile-picture">
                        <img src="img/account.png" alt="Profile Picture">
                    </div>
                    <div class="employee-info">
                        <h2><u>Moon Ito</u></h2>
                        <p>Employee ID:00122</p>
                    </div>
                </div>
                <div class="additional-info">
                    <div class="left-info">
                        <p>First Name: Moon</p>
                        <p>Last Name: Ito</p>
                        <p>Contact Number: 09610295388</p>
                    </div>
                    <div class="right-info">
                        <p>Date of Birth: 08-19-1997</p>
                        <p>Gender: Male</p>
                        <p>Address: Lapu Lapu City</p>
                    </div>
                </div>
            </div>

            <div class="employee-card">
                <div class="employee-details">
                    <div class="profile-picture">
                        <img src="img/account.png" alt="Profile Picture">
                    </div>
                    <div class="employee-info">
                        <h2><u>Jyreneah Angel</u></h2>
                        <p>Employee ID:00121</p>
                    </div>
                </div>
                <div class="additional-info">
                    <div class="left-info">
                        <p>First Name: Jyreneah</p>
                        <p>Last Name: Angel</p>
                        <p>Contact Number: 09665766322</p>
                    </div>
                    <div class="right-info">
                        <p>Date of Birth: 07-25-1999</p>
                        <p>Gender: Female</p>
                        <p>Address: Mandaue City</p>
                    </div>
                </div>
            </div>

            <div class="employee-card">
                <div class="employee-details">
                    <div class="profile-picture">
                        <img src="img/account.png" alt="Profile Picture">
                    </div>
                    <div class="employee-info">
                        <h2><u>Paul Ancajas</u></h2>
                        <p>Employee ID:00120</p>
                    </div>
                </div>
                <div class="additional-info">
                    <div class="left-info">
                        <p>First Name: Paul</p>
                        <p>Last Name: Ancajas</p>
                        <p>Contact Number: 09111111111</p>
                    </div>
                    <div class="right-info">
                        <p>Date of Birth: 02-18-1989</p>
                        <p>Gender: Male</p>
                        <p>Address: Mandaue City</p>
                    </div>
                </div>
            </div>

            <div class="employee-card">
                <div class="employee-details">
                    <div class="profile-picture">
                        <img src="img/account.png" alt="Profile Picture">
                    </div>
                    <div class="employee-info">
                        <h2><u>Jolan olmo</u></h2>
                        <p>Employee ID:00119</p>
                    </div>
                </div>
                <div class="additional-info">
                    <div class="left-info">
                        <p>First Name: Jolan</p>
                        <p>Last Name: Olmo</p>
                        <p>Contact Number: 09222222222</p>
                    </div>
                    <div class="right-info">
                        <p>Date of Birth: 02-11-1989</p>
                        <p>Gender: Male</p>
                        <p>Address: Mandaue City</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>