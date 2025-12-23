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
    <title>Dashboard</title>
</head>

<body>
    <div class="app-container">
        <div class="sideNavBar">
            <div>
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
                    <a href="emp_dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
                    <a href="emp_message.php"><i class="fas fa-envelope"></i> Messages</a>
                    <a href="emp_ticket.php"><i class="fas fa-ticket-alt"></i> Tickets</a>
                    <a href="emp_account.php"><i class="fa-solid fa-user"></i> Account</a>
                    <a href="emp_settings.php"><i class="fa-solid fa-cog"></i> Settings</a>
                    <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Log Out</a>
                </div>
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
                Dashboard
            </div>
            <div class="container">
                <div class="content">
                    <h2>Ticket List Summary</h2>
                    <div class="summary">
                        <div>
                            <h3>Active</h3>
                            <p>
                                <?php
                                $query = $conn->query("SELECT COUNT(status) FROM tickets WHERE status = 'active'");
                                if ($query->num_rows > 0) {
                                    echo $query->fetch_column();
                                }
                                ?>
                            </p>
                        </div>
                        <div>
                            <h3>In Progress</h3>
                            <p>
                                <?php
                                $query = $conn->query("SELECT COUNT(status) FROM tickets WHERE status = 'in progress'");
                                if ($query->num_rows > 0) {
                                    echo $query->fetch_column();
                                }
                                ?>
                            </p>
                        </div>
                        <div>
                            <h3>On Hold</h3>
                            <p>
                                <?php
                                $query = $conn->query("SELECT COUNT(status) FROM tickets WHERE status = 'on hold'");
                                if ($query->num_rows > 0) {
                                    echo $query->fetch_column();
                                }
                                ?>
                            </p>
                        </div>
                        <div>
                            <h3>Closed</h3>
                            <p>
                                <?php
                                $query = $conn->query("SELECT COUNT(status) FROM tickets WHERE status = 'closed'");
                                if ($query->num_rows > 0) {
                                    echo $query->fetch_column();
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="content">
                    <div class="todo-list">
                        <h2 style="padding-bottom: 30px; border-bottom: 1px solid #ddd;">To-Do List</h2>
                        <ul>
                            <li><input type="checkbox" class="largeCheckbox"> Regularly check updates on ticket
                                resolution progress</li>
                            <li><input type="checkbox" class="largeCheckbox"> Keep client informed about the status of
                                their tickets and expected resolution times</li>
                            <li><input type="checkbox" class="largeCheckbox"> Assign tickets related to network issues
                                to a software specialist</li>
                            <li><input type="checkbox" class="largeCheckbox"> Confirm that the software issues are fully
                                resolved, conduct thorough testing if necessary, and document any follow-up actions
                                required for ongoing support</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
</body>

</html>