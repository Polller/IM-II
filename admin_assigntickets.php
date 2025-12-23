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
    $query = mysqli_query($conn, "SELECT * FROM tickets WHERE status <> 'open' ORDER BY date_created DESC");
    while ($row = mysqli_fetch_assoc($query)) {
        $ticketData[] = $row;
    }
}

$employeeData = [];

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $query = mysqli_query($conn, "SELECT * FROM registration WHERE registration_email LIKE '%@increment.com' AND approved = 1 ORDER BY created_at DESC");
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
                <a href="admin_assigntickets.php" class="active"><i class="fas fa-ticket-alt"></i> Assign Tickets</a>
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
            <div class="header_message">Assign Tickets</div>
            <div class="container">
                <div class="content">
                    <h2>Ticket List</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Ticket ID</th>
                                <th>Date Created</th>
                                <th>Subject</th>
                                <th>Client ID</th>
                                <th>Service Type</th>
                                <th>Assigned To</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ticketData as $ticket): ?>
                                <tr>
                                    <td><?php echo $ticket['id'] ?></td>
                                    <td>
                                        <?php
                                        $dateTime = new DateTime($ticket['date_created']);
                                        $formattedDate = $dateTime->format('Y-m-d');
                                        echo $formattedDate;
                                        ?>
                                    </td>
                                    <td><?php echo $ticket['subject'] ?></td>
                                    <td><?php echo $ticket['client_id'] ?></td>
                                    <td>
                                        <select onchange="changeService(this, <?php echo $ticket['id'] ?>)">
                                            <option selected>Select</option>
                                            <option value="web development" <?php if ($ticket['service_type'] == "web development")
                                                echo "selected"; ?>>Web Development</option>
                                            <option value="software development" <?php if ($ticket['service_type'] == "software development")
                                                echo "selected"; ?>>Software Development</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select onchange="changeEmployee(this, <?php echo $ticket['id'] ?>)">
                                            <option>Select Employee</option>
                                            <?php foreach ($employeeData as $employee): ?>
                                                <option value="<?php echo $employee['id'] ?>" <?php if ($ticket['emp_id'] == $employee['id'])
                                                       echo "selected" ?>>
                                                    <?php echo $employee['registration_fname'] . " " . $employee['registration_lname']; ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select onchange="changeStatus(this, <?php echo $ticket['id'] ?>)">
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
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function changeService(selectElement, id) {
            fetch(`api/changeService.php?` + new URLSearchParams({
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
        }

        function changeEmployee(selectElement, id) {
            fetch(`api/changeEmployee.php?id=${id}&val=${selectElement.value}`)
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
        }

        function changeStatus(selectElement, id) {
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
        }
    </script>
</body>

</html>