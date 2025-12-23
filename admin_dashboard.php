<?php
include "connect.php";
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: signup.php");
    exit();
}

$user = $_SESSION['user'];

$ticketData = [];

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $query = mysqli_query($conn, "SELECT * FROM tickets WHERE status = 'open' ORDER BY date_created DESC");
    while ($row = mysqli_fetch_assoc($query)) {
        $ticketData[] = $row;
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
                <a href="admin_dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="admin_employeelist.php"><i class="fas fa-envelope"></i> Employee List</a>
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
            <div class="header_message">Dashboard</div>
            <div class="container">
                <div class="content">
                    <div class="summary">
                        <div>
                            <h3>Employees</h3>
                            <p><?php
                            $query = $conn->query("SELECT COUNT(registration_email) FROM registration WHERE registration_email LIKE '%@increment.com' AND approved = 1");
                            if ($query->num_rows > 0) {
                                echo $query->fetch_column();
                            }
                            ?></p>
                        </div>
                        <div>
                            <h3>Assigned Tickets</h3>
                            <p><?php
                            $query = $conn->query("SELECT COUNT(*) FROM tickets WHERE emp_id IS NOT NULL");
                            if ($query->num_rows > 0) {
                                echo $query->fetch_column();
                            }
                            ?></p>
                        </div>
                        <div>
                            <h3>Users</h3>
                            <p><?php
                            $query = $conn->query("SELECT COUNT(registration_email) FROM registration WHERE registration_email NOT LIKE '%@increment.com'");
                            if ($query->num_rows > 0) {
                                echo $query->fetch_column();
                            }
                            ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php foreach ($ticketData as $ticket): ?>
                <div class="container">
                    <div class="content">
                        <div class="todo-list">
                            <h1 style="color: #750cff">Ticket ID: <?php echo $ticket['id']; ?></h1>
                            <div class="subject-container">
                                <div style="display: flex; align-items: center">
                                    <span class="subject-label">Subject:</span>
                                    <span class="subject-text"><?php echo $ticket['subject']; ?></span>
                                    <div class="approval">
                                        <button class="approve1" type="submit"
                                            onclick="approve(<?php echo $ticket['id'] ?>)">Approved</button>
                                        <button class="deny1" type="submit"
                                            onclick="deny(<?php echo $ticket['id'] ?>)">Denied</button>
                                    </div>
                                </div>
                            </div>
                            <div class="subject-container">
                                <span class="subject-label">Submitted by: </span>
                                <span class="subject-text"><?php echo $ticket['name'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>

        </div>
    </div>
    <script>
        function approve(id) {
            fetch(`api/approveTicket.php?id=${id}`)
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
            fetch(`api/denyTicket.php?id=${id}`)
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