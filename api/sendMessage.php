<?php
include "../connect.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $convoId = $_POST['currentConvo'];
    $senderId = $_POST['senderId'];
    $message = $_POST['message'];
    
    $escaped_message = mysqli_escape_string($conn, $message);
    $query = "INSERT INTO messages (convo_id, sender_id, msg) VALUES ($convoId, $senderId, '$escaped_message')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        updateConvo($conn, $convoId);
        echo "Message \"$message\" has been sent!";
    } else {
        echo "Error sending message.";
    }
}

function updateConvo($conn, $convoId)
{
    $query = "UPDATE convos SET emp_read = 0, cus_read = 0 WHERE id = $convoId";
    mysqli_query($conn, $query);

    $query = "UPDATE convos SET date_updated = now() WHERE id = $convoId";
    mysqli_query($conn, $query);
}



?>