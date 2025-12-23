<?php
include "connect.php";
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: signup.php");
    exit();
}

$user = $_SESSION['user'];

$convoData = [];
if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $query = mysqli_query($conn, "SELECT * FROM convos WHERE emp_id = '" . $user['id'] . "' ORDER BY date_created DESC");
    while ($row = mysqli_fetch_assoc($query)) {
        $convoData[] = $row;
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
                <a href="emp_message.php" class="active"><i class="fas fa-envelope"></i> Messages</a>
                <a href="emp_ticket.php"><i class="fas fa-ticket-alt"></i> Tickets</a>
                <a href="emp_account.php"><i class="fa-solid fa-user"></i> Account</a>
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
            <div class="containerchat">
                <div class="inbox1">
                    <h2>Inbox</h2>
                    <?php
                    foreach ($convoData as $convo):
                        $query = "SELECT registration_fname, registration_lname FROM registration WHERE id = " . $convo['cus_id'];
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result)) {
                            $columns = mysqli_fetch_all($result, MYSQLI_ASSOC);
                            $empName = $columns[0]['registration_fname'] . " " . $columns[0]['registration_lname'];
                        }
                        ?>

                        <div id="<?php echo $convo['id']; ?>" class="contact" data-userId="<?php echo $user['id'] ?>"
                            onclick="setActiveConvo(this, <?php echo $convo['id'] ?>, <?php echo $user['id'] ?>)">
                            <div class="avatar"></div>
                            <div class="contact-info">
                                <p class="name"><?php echo $empName ?></p>
                                <?php
                                $query = "SELECT msg FROM messages WHERE convo_id = " . $convo['id'] . " ORDER BY created_at DESC LIMIT 1;";
                                $result = mysqli_query($conn, $query);
                                if (mysqli_num_rows($result)) {
                                    $readQuery = "SELECT emp_read FROM convos WHERE id = " . $convo['id'];
                                    $readResult = mysqli_query($conn, $readQuery);
                                    $readValue = mysqli_fetch_column($readResult);
                                    $readBold = !$readValue ? " style='font-weight: bold; color: black;'" : "";
                                    echo '<p class="message-preview"' . $readBold . '> ' . mysqli_fetch_column($result) . '</p>';
                                }
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="chat">
                    <h2 id="subject"></h2>
                    <div class="messages" id="messages">
                    </div>
                    <div class="input-box">
                        <input type="text" placeholder="Type your message here..." id="messageInput" <?php echo !$convoData ? "disabled" : null ?> />
                        <button onclick="sendMessage(<?php echo $user['id']; ?>)" <?php echo !$convoData ? "disabled" : null ?>>&#9658;</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const firstContactList = document.querySelector(".contact");
        let currentConvo = firstContactList.id;
        const contactList = document.querySelectorAll(".contact");
        const messagesTab = document.getElementById("messages");

        const messageInput = document.getElementById('messageInput');

        function updateConvoSubject(convoId) {
            fetch(`api/fetchConvoSubject.php?id=${convoId}`)
            .then(function (response) {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    return response.text();
                })
                .then(function (data) {
                    let subjectElement = document.getElementById("subject");
                    subjectElement.textContent = data;
                })
                .catch(function (error) {
                    console.error("Error fetching data:", error);
                });
        }

        function setActiveConvo(divElement, convoId, userId) {
            contactList.forEach(node => {
                node.classList.remove("active");
            });
            divElement.classList.add("active");
            messagesTab.innerHTML = "";
            currentConvo = convoId;

            fetch(`api/fetchMessages.php?` + new URLSearchParams({
                id: convoId,
                receiver: "employee"
            }))
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    return response.text();
                })
                .then(function (data) {
                    data = JSON.parse(data);
                    if (data) {
                        data.forEach(msgData => {
                            const senderElement = document.createElement('p');
                            const senderValue = document.createTextNode(msgData.sender_value);
                            senderElement.appendChild(senderValue);
                            senderElement.classList.add(msgData.sender_id == userId ? "employee" : "client");
                            messagesTab.appendChild(senderElement);

                            const containerElement = document.createElement('div');
                            containerElement.classList.add("message", msgData.sender_id == userId ? "to" : "from");
                            const messageElement = document.createElement('p');
                            const messageValue = document.createTextNode(msgData.msg);
                            messageElement.appendChild(messageValue);
                            containerElement.appendChild(messageElement);
                            messagesTab.appendChild(containerElement);
                        });
                    }
                })
                .catch(function (error) {
                    console.error("Error fetching data:", error);
                });
        }

        function sendMessage(senderId) {
            const message = messageInput.value;
            messageInput.value = "";

            const apiBody = new FormData();
            apiBody.append("senderId", senderId);
            apiBody.append("message", message);
            apiBody.append("currentConvo", currentConvo);

            fetch(`api/sendMessage.php?`, {
                method: "POST",
                body: apiBody
            })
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

        setActiveConvo(firstContactList, firstContactList.id, firstContactList.getAttribute('data-userId'))
    </script>
</body>

</html>