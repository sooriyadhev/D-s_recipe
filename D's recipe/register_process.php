<?php
session_start();
include "db.php";

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $hashedPass = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users(username, email, password) 
            VALUES('$username','$email','$hashedPass')";

    if(mysqli_query($conn, $sql)){

        header("Location: index.html");
        exit();
    }else{
        echo "Error: " . mysqli_error($conn);
        echo "<br><a href='register.html'>Go Back</a>";
    }
}
?>