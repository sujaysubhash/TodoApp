<?php
include 'db.php';

$message = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $pwd = $_POST['pwd'];
    
    $sql = "SELECT username FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result && $result->num_rows > 0 ){
        $message = "Please choose another username";
    } else {
        $sql = "INSERT INTO users(username, password) VALUES(?, ?) ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $pwd);
        $stmt->execute();
        if($stmt->execute()){
            header('Location: login.php');
        } else {
            $message = "Error occured in registration";
        }
        
    }

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <form action="" method="post">
           &nbsp; Enter your name: <input type="text" name="username"><br><br>
           &nbsp; Enter your password: <input type="password" name="pwd"><br><br>
           &nbsp; <input type="submit" value="Register">
        </form>
    </div>
    <div>
        <p><?php echo $message; ?></p>
    </div>
    <div>
        <form action="login.php">
            Already registered? <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>