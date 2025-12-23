<?php
include "../connect.php";

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $empId = $_GET['id'];
    $query = "UPDATE registration SET approved = 1 WHERE id = $empId";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "Employee with ID $empId has been approved!";
    } else {
        echo "Error updating employee status.";
    }
}

?>