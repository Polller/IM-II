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
    $query = mysqli_query($conn, "SELECT * FROM tickets WHERE emp_id = '" . $user['id'] . "' ORDER BY date_created DESC");
    while ($row = mysqli_fetch_assoc($query)) {
        $ticketData[] = $row;
    }
}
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
                <a href="emp_ticket.php" class="active"><i class="fas fa-ticket-alt"></i> Tickets</a>
                <a href="emp_account.php"><i class="fa-solid fa-user"></i> Account</a>
                <a href="#"><i class="fa-solid fa-cog"></i> Settings</a>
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
                Tickets
            </div>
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
                                    <td><?php echo ucwords($ticket['service_type']); ?></td>
                                    <td>
                                        <select class="status" onchange="changeProgress(this, <?php echo $ticket['id'] ?>)">
                                            <option>Select</option>
                                            <option value="active" <?php if ($ticket['status'] == "active")
                                                echo "selected"; ?>>Active</option>
                                            <option value="closed" <?php if ($ticket['status'] == "closed")
                                                echo "selected"; ?>>Closed</option>
                                            <option value="in progress" <?php if ($ticket['status'] == "in progress")
                                                echo "selected"; ?>>In Progress</option>
                                            <option value="on hold" <?php if ($ticket['status'] == "on hold")
                                                echo "selected"; ?>>On Hold</option>
                                            <option value="done" <?php if ($ticket['status'] == "done")
                                                echo "selected"; ?>>Done</option>
                                            <option value="cancelled" <?php if ($ticket['status'] == "cancelled")
                                                echo "selected"; ?>>Cancelled</option>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>

        function updateProgress() {
            const progressBar = document.querySelector(".progress-bar");
            let totalProgress = 0;
            const statusElements = document.querySelectorAll(".status");

            statusElements.forEach((status) => {
                switch (status.value) {
                    case "active":
                        totalProgress += 0;
                        break;
                    case "closed":
                        totalProgress += 100;
                        break;
                    case "in progress":
                        totalProgress += 50;
                        break;
                    case "on hold":
                        totalProgress += 25;
                        break;
                    case "done":
                        totalProgress += 100;
                        break;
                    case "cancelled":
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
        }

        function changeProgress(selectElement, id) {
            fetch(`api/changeStatus.php?` + new URLSearchParams({
                id,
                val: selectElement.value,
            }))
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    return response.text();
                })
                .then(function (data) {
                    console.log("Received data:", data);
                    // window.location.reload();
                })
                .catch(function (error) {
                    console.error("Error fetching data:", error);
                });
            
            updateProgress();
        }

        updateProgress();
    </script>
</body>

</html>