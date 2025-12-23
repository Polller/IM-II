<?php
include "../connect.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $convoId = $_GET['id'];
    
    $query = "SELECT ticket_id FROM convos WHERE id = $convoId";
    $result = mysqli_query($conn, $query);
    $ticketId = mysqli_fetch_column($result);

    $query = "SELECT subject FROM tickets WHERE id = $ticketId";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo mysqli_fetch_column($result);
    } else {
        echo "Error fetching conversation messages.";
    }
}