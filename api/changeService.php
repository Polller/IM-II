<?php
include "../connect.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $ticketId = $_GET['id'];
    $service = $_GET['val'];
    $query = "UPDATE tickets SET service_type = '$service' WHERE id = $ticketId";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "Ticket with ID $ticketId has been set to $service!";
    } else {
        echo "Error updating ticket status.";
    }
}

?>