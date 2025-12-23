<?php
include "../connect.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $convoData = [];
    $userId = $_GET['userId'];
    $keyword = $_GET['keyword'];
    $receiver = $_GET['receiver'];
    $receiverColumn = $receiver == 'employee' ? 'convos.emp_id' : 'convos.cus_id';
    $query = mysqli_query($conn, "
    SELECT name
    FROM tickets
    INNER JOIN convos
    ON tickets.id = convos.ticket_id
    WHERE $receiverColumn = $userId AND
    (name LIKE '%$keyword%'
    OR tickets.subject LIKE '%$keyword%');
    ");
    while ($row = mysqli_fetch_assoc($query)) {
        $convoData[] = $row;
    }
    echo json_encode($convoData);
}

?>