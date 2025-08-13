
<?php
include 'db.php';
session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $pwd = $_POST['pwd'];
    
    $sql = "SELECT userid, username, password FROM users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $username, $pwd);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && $result->num_rows > 0){
        if($row = $result->fetch_assoc()){
            
            $_SESSION['username'] = $username;
            $_SESSION['password'] = $pwd;
            $_SESSION['userid'] = $row['userid'];

            header("Location: index.php");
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
           &nbsp; <input type="submit" value="Login"><br><br>
        </form>
    </div>
    <div>
        <form action="register.php">
            &nbsp; Not registered? <input type="submit" value="Register">
        </form>
    </div>
</body>
</html>