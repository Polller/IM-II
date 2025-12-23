<?php
include "connect.php";
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: signup.php");
    exit();
}

$user = $_SESSION['user'];
$login_email = $user['email'];

$latestTicket = [];
$latestUnreadConvo = [];
$latestMessage = [];
if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $query = mysqli_query($conn, "SELECT * FROM tickets WHERE client_id = " . $user['id'] . " ORDER BY date_created DESC LIMIT 1");
    $latestTicket = mysqli_fetch_assoc($query);

    $query = mysqli_query($conn, "SELECT id, emp_id FROM convos WHERE cus_id = " . $user['id'] . " AND cus_read = 0 ORDER BY date_updated DESC LIMIT 1");
    $latestUnreadConvo = mysqli_fetch_assoc($query);

    if ($latestUnreadConvo) {
        $query = mysqli_query($conn, "SELECT msg FROM messages WHERE convo_id = " . $latestUnreadConvo['id'] . " ORDER BY created_at DESC LIMIT 1;");
        $latestMessage['emp_id'] = $latestUnreadConvo['emp_id'];
        $latestMessage['msg'] = mysqli_fetch_column($query);

        $query = mysqli_query($conn, "SELECT registration_fname, registration_lname FROM registration WHERE id = " . $latestMessage['emp_id']);
        $name = mysqli_fetch_assoc($query);
        $latestMessage['emp_name'] = $name['registration_fname'] . " " . $name['registration_lname'];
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
    <title>Dashboard</title>
</head>

<body>
    <div class="app-container">
        <div class="sideNavBar">
            <div>
                <div class="increment">
                    <h1 class="incre">incre</h1>
                    <h1 class="ment">ment</h1>
                </div>
                <div class="nav-links">
                    <a href="cus_dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
                    <a href="cus_message.php"><i class="fas fa-envelope"></i> Messages</a>
                    <a href="cus_ticket.php"><i class="fas fa-ticket-alt"></i> Tickets</a>
                    <a href="cus_account.php"><i class="fa-solid fa-user"></i> Account</a>
                    <a href="cus_settings.php"><i class="fa-solid fa-cog"></i> Settings</a>
                    <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Log Out</a>
                </div>
            </div>
            <div class="profile1">
                <img src="img/account.png" alt="Profile Picture">
                <div class="profile-info">
                    <h2><?php echo $user['fname'] . ' ' . $user['lname']; ?></h2>
                    <p>Client</p>
                </div>
            </div>
        </div>
        <div class="main-content">
            <div class="header">
                Dashboard
            </div>

            <div class="container">
                <div class="content">
                    <div class="todo-list">
                        <?php if ($latestTicket) { ?>
                            <h2>Ticket Detail</h2>
                            <div style="border: 2px solid #ddd;color: #750CFF">
                                <div class="todo-list">
                                    <h1>Ticket ID: <?php echo $latestTicket['id']; ?></h1>
                                    <div class="subject-container">
                                        <span class="subject-label">Subject:</span>
                                        <span class="subject-text"><?php echo $latestTicket['subject']; ?></span>
                                    </div>
                                    <div class="subject-container">
                                        <span class="subject-label">Submitted by: </span>
                                        <span
                                            class="subject-text"><?php echo $user['fname'] . ' ' . $user['lname']; ?></span>
                                    </div>
                                    <div class="subject-container">
                                        <span style="margin-left:700px" class="subject-label">Date Created: </span>
                                        <span class="subject-text">
                                            <?php
                                            $dateTime = new DateTime($latestTicket['date_created']);
                                            $formattedDate = $dateTime->format('Y-m-d');
                                            echo $formattedDate;
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if ($latestMessage) { ?>
                            <h2>New Message</h2>
                            <div style="border: 2px solid #ddd;color: #750CFF">
                                <div class="todo-list">
                                    <div class="profile">
                                        <div class="profile-pic"></div>
                                        <div class="profile-info">
                                            <p class="client-name"><?php echo $latestMessage['emp_name']; ?></p>
                                            <p class="client-id">Employee ID: <?php echo $latestMessage['emp_id']; ?></p>
                                        </div>
                                    </div>
                                    <p style="color: black;"><?php echo $latestMessage['msg'];?></p>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
</body>

</html>