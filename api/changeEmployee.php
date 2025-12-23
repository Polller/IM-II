<?php
include "../connect.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $ticketId = $_GET['id'];
    $empId = $_GET['val'];
    $query = "UPDATE tickets SET emp_id = $empId WHERE id = $ticketId";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "Ticket with ID $ticketId has been assigned to Employee ID $empId!\n";
        createConversation($conn, $ticketId, $empId);
    } else {
        echo "Error updating ticket status.";
    }
}

function createConversation($conn, $ticketId, $empId)
{
    $cusId = getCustomerIdFromTicket($conn, $ticketId);
    if (!$cusId)
        return;
    $query = "INSERT INTO convos (ticket_id, emp_id, cus_id) VALUES ($ticketId, $empId, $cusId)";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "Conversation with ID " . mysqli_insert_id($conn) . " has been created with Employee ID $empId and Customer ID $cusId!";
    } else {
        echo "Error creating conversation.";
    }
}

function getCustomerIdFromTicket($conn, $ticketId)
{
    $query = "SELECT client_id FROM tickets WHERE id = $ticketId";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result))
        return mysqli_fetch_column($result);
    return null;
}

?>