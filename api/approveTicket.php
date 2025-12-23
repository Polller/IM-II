<?php
include "../connect.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $ticketId = $_GET['id'];
    $query = "UPDATE tickets SET status = 'active' WHERE id = $ticketId";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "Ticket with ID $ticketId has been approved!";
    } else {
        echo "Error updating ticket status.";
    }
}

?>