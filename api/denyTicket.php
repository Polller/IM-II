<?php
include "../connect.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $ticketId = $_GET['id'];
    $query = "UPDATE tickets SET status = 'closed' WHERE id = $ticketId";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "Ticket with ID $ticketId has been denied!";
    } else {
        echo "Error updating ticket status.";
    }
}

?>