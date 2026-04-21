<?php

$host = "localhost";
$user = "root";
$pass = "";   // your password if any
$dbname = "dsrecipe";
$port = 8081; // use correct port

$conn = mysqli_connect($host, $user, $pass, $dbname, $port);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

?>
