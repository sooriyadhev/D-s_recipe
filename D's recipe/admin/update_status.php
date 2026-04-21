<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.html");
    exit;
}

include "../db.php";

$type = $_GET['type'];  // food / drink
$id   = intval($_GET['id']);    
$status = $_GET['s'];   // approved / rejected

$admin_id = $_SESSION['user_id'];

$table = ($type == "food") ? "recipes_food" : "recipes_drink";

// UPDATE
$sql = "UPDATE $table 
        SET status='$status', approved_by='$admin_id'
        WHERE id=$id";

if(mysqli_query($conn, $sql)){
    header("Location: pending.php");
}else{
    echo "Error: ".mysqli_error($conn);
}
?>