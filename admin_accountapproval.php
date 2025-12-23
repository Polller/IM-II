<?php
include "connect.php";
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: signup.php");
    exit();
}

$user = $_SESSION['user'];

$employeeData = [];

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $query = mysqli_query($conn, "SELECT * FROM registration WHERE registration_email LIKE '%@increment.com' AND approved IS NULL ORDER BY created_at DESC");
    while ($row = mysqli_fetch_assoc($query)) {
        $employeeData[] = $row;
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
                    Admin
                </h5>
            </div>

            <div class="nav-links">
                <a href="admin_dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="admin_employeelist.php"><i class="fas fa-envelope"></i> Employee List</a>
                <a href="admin_assigntickets.php"><i class="fas fa-ticket-alt"></i> Assign Tickets</a>
                <a href="admin_accountapproval.php" class="active"><i class="fa-solid fa-user"></i> Account Approval</a>
                <a href="#"><i class="fa-solid fa-cog"></i> Settings</a>
            </div>
            <div class="profile">
                <div class="profile-info">
                    <div class="nav-links">
                        <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Log Out</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-content">
            <div class="header_message">Employee Account Approval</div>
            <?php foreach ($employeeData as $employee): ?>
                <div class="employee-card1">
                    <div class="employee-header1">
                        <div class="profile-picture1">
                            <img src="img/account.png" alt="Profile Picture">
                        </div>
                        <div class="employee-info1">
                            <h2><u><?php echo $employee['registration_fname'] . ' ' . $employee['registration_lname']; ?></u>
                            </h2>
                        </div>
                        <div class="action-buttons1">
                            <button class="btn approve" onclick="approve(<?php echo $employee['id'] ?>)">Approved</button>
                            <button class="btn deny" onclick="deny(<?php echo $employee['id'] ?>)">Denied</button>
                        </div>
                    </div>
                    <hr>
                    <div class="employee-details1">
                        <div class="left-info1">
                            <p>Employee Staff</p>
                            <p><strong>First Name:</strong> <?php echo $employee['registration_fname']; ?></p>
                            <p><strong>Last name:</strong> <?php echo $employee['registration_lname']; ?></p>
                            <p><strong>Gender:</strong> <?php echo $employee['registration_gender']; ?></p>
                        </div>
                        <div class="right-info1">
                            <p><strong>Employee Email Account:</strong> <?php echo $employee['registration_email']; ?></p>
                            <p><strong>Contact number:</strong> <?php echo $employee['registration_phone']; ?></p>
                            <p><strong>Address:</strong> <?php echo $employee['registration_address']; ?></p>
                            <p><strong>Date of Birth:</strong> <?php echo $employee['registration_birth']; ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
            <script>
                function approve(id) {
                    fetch(`api/approveEmployee.php?id=${id}`)
                        .then(function (response) {
                            if (!response.ok) {
                                throw new Error("Network response was not ok");
                            }
                            return response.text();
                        })
                        .then(function (data) {
                            console.log("Received data:", data);
                            window.location.reload();
                        })
                        .catch(function (error) {
                            console.error("Error fetching data:", error);
                        });
                }

                function deny(id) {
                    fetch(`api/denyEmployee.php?id=${id}`)
                        .then(function (response) {
                            if (!response.ok) {
                                throw new Error("Network response was not ok");
                            }
                            return response.text();
                        })
                        .then(function (data) {
                            console.log("Received data:", data);
                            window.location.reload();
                        })
                        .catch(function (error) {
                            console.error("Error fetching data:", error);
                        });
                }
            </script>
</body>

</html>