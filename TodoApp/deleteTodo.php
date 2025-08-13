<?php
session_start();
include 'db.php';
if(!isset($_SESSION['userid'])){
    header("Location: login.php");
    exit();
}
    if($_POST['todoid']){

        $todoid = $_POST['todoid'];
        $userid = $_SESSION['userid'];
        $sql = "DELETE FROM todos WHERE todoid = ? AND userid = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ii', $todoid, $userid);
        if($stmt->execute()){

            $sql = "SELECT todoid, title, description, due_date, is_completed, created_at FROM todos WHERE userid = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $userid);
            if($stmt->execute()){
                $result = $stmt->get_result();

                if($result->num_rows == 1) {
                    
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
                }

                while($row = $result->fetch_assoc()){
                    $todoid = $row['todoid'];
                    echo "<tr>";
                        echo "<td>".htmlspecialchars($row['title'])."</td>";
                        echo "<td>".htmlspecialchars($row['description'])."</td>";
                        echo "<td>".htmlspecialchars($row['due_date'])."</td>";
                        echo "<td>".($row['is_completed'] ? "Yes" : "No")."</td>";
                        echo "<td>".htmlspecialchars($row['created_at'])."</td>";
                        echo "<td><button onclick='deleteTodo($todoid)'>Delete</button></td>";
                        echo "<td><button onclick='editTodo($todoid)'>Edit</button></td>";
                    echo "</tr>";
                }
            }

            
        } else {
            echo "Error occured in deletion";
        }
    }
?>