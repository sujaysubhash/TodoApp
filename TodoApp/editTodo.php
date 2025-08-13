<?php
session_start();
include 'db.php';

if(!$_SESSION['userid']){
    header('Location: login.php');
    exit();
}

if($_POST['todoid']) {
    $todoid = $_POST['todoid'];
    $userid = $_SESSION['userid'];

    $selectquery = "SELECT title, description, due_date FROM todos WHERE todoid = ?";
    $stmt = $conn->prepare($selectquery);
    $stmt->bind_param('i', $todoid);
    if($stmt->execute()){
        $result = $stmt->get_result();
        if($row = $result->fetch_assoc()) {
            echo json_encode($row);
            $deletequery = "DELETE FROM todos WHERE todoid = ? AND userid = ?";
            $stmt = $conn->prepare($deletequery);
            $stmt->bind_param('ii', $todoid, $userid);
            $stmt->execute();

        } else {
            echo "Failed to encode row";
        }
    } else {
        echo "Error occured while fetching data";
    }
}

?>
