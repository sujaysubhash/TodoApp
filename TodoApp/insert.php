<?php
session_start();
include 'db.php';


if(isset($_SESSION['username'], $_POST['title'], $_POST['description'], $_POST['due_date'])) {
    $userid = $_SESSION['userid'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $duedate = $_POST['due_date'];
    $status = $_POST['status'];

    $sql = "INSERT INTO todos(userid, title, description, due_date, is_completed) VALUES(?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('issss', $userid, $title, $description, $duedate, $status);
    $stmt->execute();

}

$sql = "SELECT todoid, title, description, due_date, is_completed, created_at FROM todos WHERE userid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $userid);

if($stmt->execute()){
    $result = $stmt->get_result();

    echo "<table id='todo-table' border='1' cellpadding='8'>";
    echo " <thead>";
    echo "<tr>";
    echo  "<th>Title</th>";
    echo  "<th>Description</th>";
    echo  "<th>Due Date</th>";
    echo  "<th>Completed</th>";
    echo  "<th>Created At</th>";
    echo  "<th>Remove</th>";
    echo  "<th>Update</th>";
    echo "</tr>";
    echo "</thead>";
    
    while($row = $result->fetch_assoc()){
        $todoid = $row['todoid'];
        echo "<tr>";
            echo "<td>".htmlspecialchars($row['title'])."</td>";
            echo "<td>".htmlspecialchars($row['description'])."</td>";
            echo "<td>".htmlspecialchars($row['due_date'])."</td>";
            echo "<td>".htmlspecialchars($row['is_completed'])."</td>";
            echo "<td>".htmlspecialchars($row['created_at'])."</td>";
            echo "<td><button onclick='deleteTodo($todoid)'>Delete</button></td>";
            echo "<td><button onclick='editTodo($todoid)'>Edit</button></td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>
