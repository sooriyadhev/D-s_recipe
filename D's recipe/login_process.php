<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $res = mysqli_query($conn, $sql);

if(!$res){
    die("Query failed : " . mysqli_error($conn));
}

    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);

        if(password_verify($password, $row['password'])){
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['username']  = $row['username'];
            $_SESSION['role']      = $row['role'];

            if($row['role'] == 'admin'){
                header("Location: admin/pending.php");
            }else{
                header("Location: home.html");
            }
            exit;
        }else{
            echo "Wrong password";
        }
    }else{
        echo "User not found!";
    }
}
?>
