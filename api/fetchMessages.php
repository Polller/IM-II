<?php
include "../connect.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $convoId = $_GET['id'];
    $receiver = $_GET['receiver'];
    $query = "SELECT * FROM messages WHERE convo_id = $convoId";
    $result = mysqli_query($conn, $query);

    if ($result) {
        setConvoRead($conn, $convoId, $receiver);
        $messages = mysqli_fetch_all($result, MYSQLI_ASSOC);
        $finalMessages = [];
        foreach ($messages as $msg) {
            $msg['sender_value'] = fetchNameById($conn, $msg['sender_id']);
            array_push($finalMessages, $msg);
        }
        echo json_encode($finalMessages);
    } else {
        echo "Error fetching conversation messages.";
    }
}

function fetchNameById($conn, $id)
{
    $query = "SELECT registration_fname, registration_lname FROM registration WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result)) {
        $row = mysqli_fetch_array($result);
        return $row['registration_fname'] . " " . $row['registration_lname'];
    }
}

function fetchSubjectByConvo($conn, $convoId)
{
    $query = "SELECT ticket_id FROM convos WHERE id = $convoId";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $ticketId = mysqli_fetch_column($result);
        $ticketQuery = "SELECT subject FROM tickets WHERE id = $ticketId";
        $ticketResult = mysqli_query($conn, $ticketQuery);

        if ($ticketResult)
            return mysqli_fetch_column($ticketResult);
    }
}

function setConvoRead($conn, $convoId, $receiver)
{
    $receiverColumn = $receiver == "customer" ? "cus_read" : "emp_read";
    $query = "UPDATE convos SET $receiverColumn = 1 WHERE id = $convoId";
    mysqli_query($conn, $query);
}

?>