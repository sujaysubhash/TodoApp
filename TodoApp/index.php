<?php
    session_start();
    include 'db.php';
    
    $message = "";

    if(!isset($_SESSION['userid'])){
        header("Location: login.php");
        exit();
    } else {
        $userid = $_SESSION['userid'];
        $sql = "SELECT todoid, title, description, due_date, is_completed, created_at FROM todos WHERE userid = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $userid);
        if($stmt->execute()){
            $result = $stmt->get_result();
          
        } else {
            $message = "Error occured in fetching the data";
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App</title>
</head>
<body>
    <div>
    <h2 style="margin-left:550px">Add your To-Do List</h2>
    <form action="" method="POST" id="insertForm" onsubmit="listInsert(event)">
        <center>
            <table border="1" cellpadding='8'>
              <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Add List</th>
              </tr>
              <tr>
                <td><input type="text" name="title" id="input-title" required></td>
                <td><textarea name="description" id="input-desc" rows="2" cols="30" required></textarea></td>
                <td><input type="date" name="due_date" id="input-date" required></td>
                <td>
                  <select name="status" id="status_input">
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                  </select>
                </td>
                <td><input type="submit" id="submit-form" name="submit-form" value="Add Todo"></td>
              </tr>
            </table>
        </center>
    </form>
    </div>
    
    <div>
        <p id="success-p"></p>
    </div>
  
    <center>
    <table id="todo-table" border="1" cellpadding="8">
    <?php if($result->num_rows > 0) { ?>
      <thead>
        <tr>
          <th>Title</th>
          <th>Description</th>
          <th>Due Date</th>
          <th>Completed</th>
          <th>Created At</th>
          <th>Remove</th>
          <th>Update</th>
        </tr>
      </thead>
    <?php } ?>  
    
      <tbody id="todo-table-body">
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr id="todo-row-<?= $row['todoid'] ?>">
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td><?= htmlspecialchars($row['due_date']) ?></td>
            <td><?= htmlspecialchars($row['is_completed']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td>
              <button onclick="deleteTodo(<?= $row['todoid']; ?>)">Delete</button>
            </td>
            <td>
              <button onclick="editTodo(<?= $row['todoid']; ?>)">Edit</button>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    </center>
    <p><?php echo $message; ?></p>

    <div>
        <form action="logout.php">
            <br>&nbsp; Do you wanted to logout? <input type="submit" value="Logout">
        </form>
    </div>

    <script>
        function listInsert(event){

            event.preventDefault();
            let form = document.getElementById('insertForm');
            let formData = new FormData(form);

            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if(this.readyState == 4 && this.status == 200) {

                    const tbody = document.getElementById('todo-table');
                    tbody.innerHTML = this.responseText;  
                    form.reset();                  
                    document.getElementById('success-p').innerHTML = "Todo added successfully.";

                }   
            };

            xhttp.open('POST', 'insert.php', true);
            xhttp.send(formData);
        }

        function deleteTodo(todoid) {

          let xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
              if(this.readyState == 4 && this.status == 200) {
                const todoRow = document.getElementById('todo-row-'+todoid);
                if(todoRow) {
                  todoRow.remove();
                }

                document.getElementById('success-p').innerHTML = "Todo Deleted Successfully";

                const tbody = document.getElementById('todo-table');
                tbody.innerHTML = this.responseText;  
              }
          };
          xhttp.open('POST', 'deleteTodo.php', true);
          xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
          xhttp.send('todoid='+todoid);
        }

        function editTodo(todoid) {

          let xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if(this.readyState == 4 && this.status == 200) {
              const todoRow = document.getElementById('todo-row-'+todoid);
              if(todoRow) {
                todoRow.remove();
              }

              const data = JSON.parse(this.responseText);
              if(data.error){
                document.getElementById('success-p').innerHTML = "Data error while fetching/converting";
              } else {
                document.getElementById('input-title').value = data.title;
                document.getElementById('input-desc').value = data.description;
                document.getElementById('input-date').value = data.due_date;

                document.getElementById('submit-form').value = "Update Todo";

              }
          
            }
          };

          xhttp.open('POST', 'editTodo.php', true);
          xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
          xhttp.send('todoid='+todoid);
        }
    </script>
</body>
</html>