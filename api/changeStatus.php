<?php
include "../connect.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $ticketId = $_GET['id'];
    $status = $_GET['val'];
    $query = "UPDATE tickets SET status = '$status' WHERE id = $ticketId";
    $result = mysqli_query($conn, $query);

    if ($result) {
        if ($status == "cancelled" || $status == "done" || $status == "closed")
            deleteConvo($conn, $ticketId);
        echo "Ticket with ID $ticketId has been set to $status!";
    } else {
        echo "Error updating ticket status.";
    }
}

function deleteConvo($conn, $ticketId) {
    $query = "DELETE FROM convos WHERE ticket_id = $ticketId";
    $result = mysqli_query($conn, $query);
}

?>