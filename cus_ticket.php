<?php
include "connect.php";
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: signup.php");
    exit();
}

$user = $_SESSION['user'];

$ticketData = [];

if($_SERVER['REQUEST_METHOD'] == "GET") {
    $query = mysqli_query($conn, "SELECT * FROM tickets WHERE email = '" . $user['email'] . "' ORDER BY date_created DESC");
    while ($row = mysqli_fetch_assoc($query)) {
        $ticketData[] = $row;
    }
}

// Fetch ticket data from the database (this is just a placeholder for actual database fetching logic)
// $ticketData = [
//     [
//         'ticket_id' => 'IT-001',
//         'date_created' => '2024-07-09',
//         'subject' => 'Troubleshooting Login Issues',
//         'client_id' => '000123',
//         'service_type' => 'Software Development',
//         'status' => 'In Progress'
//     ],
//     [
//         'ticket_id' => 'IT-002',
//         'date_created' => '2024-08-09',
//         'subject' => 'Troubleshootings Login Issues',
//         'client_id' => '000124',
//         'service_type' => 'Software Development',
//         'status' => 'Closed'
//     ],
// ] // Add more tickets as needed ]; 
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
    <title>Customer Tickets</title>
    <style>
        .progress-container {
            width: 100%;
            background-color: #f3f3f3;
            border-radius: 4px;
            overflow: hidden;
            height: 20px;
            margin-bottom: 20px;
        }

        .progress-bar {
            width: 0;
            height: 100%;
            background-color: #4caf50;
            text-align: center;
            color: white;
            line-height: 20px;
            transition: width 0.5s;
        }
    </style>
</head>

<body>
    <div class="app-container">
        <div class="sideNavBar">
            <div class="increment">
                <h1 class="incre">incre</h1>
                <h1 class="ment">ment</h1>
            </div>
            <div class="nav-links">
                <a href="cus_dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
                <a href="cus_message.php"><i class="fas fa-envelope"></i> Messages</a>
                <a href="cus_ticket.php" class="active"><i class="fas fa-ticket-alt"></i> Tickets</a>
                <a href="cus_account.php"><i class="fa-solid fa-user"></i> Account</a>
                <a href="#"><i class="fa-solid fa-cog"></i> Settings</a>
                <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Log Out</a>
            </div>
            <div class="profile1">
                <img src="img/account.png" alt="Profile Picture" />
                <div class="profile-info">
                    <h2><?php echo $user['fname'] . ' ' . $user['lname']; ?></h2>
                    <p>Customer</p>
                </div>
            </div>
        </div>
        <div class="main-content">
            <div class="header">Tickets</div>
            <div class="container">
                <div class="content">
                    <div class="progress-section">
                        <h3>Progress</h3>
                        <div class="progress-container">
                            <div class="progress-bar" data-progress="0">0%</div>
                        </div>
                    </div>
                    <h2>Ticket List</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Ticket ID</th>
                                <th>Date Created</th>
                                <th>Subject</th>
                                <th>Client ID</th>
                                <th>Service Type</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ticketData as $ticket): ?>
                                <tr>
                                    <td><?php echo $ticket['id']; ?></td>
                                    <td><?php 
                                        $dateTime = new DateTime($ticket['date_created']);
                                        $formattedDate = $dateTime->format('Y-m-d');
                                        echo $formattedDate; 
                                    ?></td>
                                    <td><?php echo $ticket['subject']; ?></td>
                                    <td><?php echo $ticket['client_id']; ?></td>
                                    <td><?php echo $ticket['service_type'] ? ucwords($ticket['service_type']) : "Unassigned"; ?></td>
                                    <td>
                                        <span class="status"><?php echo ucwords($ticket['status']); ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="container_ticket" onclick="window.location.href='SBT.php'" style="cursor: pointer; margin-top: 24px; padding-top: 2px;">
                    <img style="width: 10%" src="img/plus.PNG" /><span>Create A New Ticket</span>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const progressBar = document.querySelector(".progress-bar");
            let totalProgress = 0;
            const statusElements = document.querySelectorAll(".status");

            statusElements.forEach((status) => {
                switch (status.textContent) {
                    case "Active":
                        totalProgress += 0;
                        break;
                    case "Closed":
                        totalProgress += 100;
                        break;
                    case "In Progress":
                        totalProgress += 50;
                        break;
                    case "On Hold":
                        totalProgress += 25;
                        break;
                    case "Done":
                        totalProgress += 100;
                        break;
                    case "Cancelled":
                        totalProgress += 0;
                        break;
                    default:
                        totalProgress += 0;
                }
            });
            let averageProgress = totalProgress;
            if(statusElements.length) averageProgress = totalProgress / statusElements.length;
            progressBar.style.width = averageProgress + "%";
            progressBar.setAttribute("data-progress", averageProgress);
            progressBar.textContent = Math.round(averageProgress) + "%";
        });
    </script>
</body>

</html>