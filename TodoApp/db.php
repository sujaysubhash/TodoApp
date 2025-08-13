<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "todo";

$conn = new mysqli($servername, $username, $password, $database);

if(!$conn){
    echo "Error occured in connection";
}

?>