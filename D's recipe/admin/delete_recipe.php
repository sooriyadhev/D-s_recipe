<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.html");
    exit;
}

include "../db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $type = $_POST['type'];
    $source = $_POST['source'] ?? 'pending';

    if ($type === 'food') {
        $table = 'recipes_food';
    } else {
        $table = 'recipes_drink';
    }

    // Delete the recipe
    $sql = "DELETE FROM $table WHERE id = $id";
    
    if(mysqli_query($conn, $sql)){
        // Redirect back to appropriate page
        if ($source === 'approved') {
            header("Location: approved.php");
        } else {
            header("Location: pending.php");
        }
    } else {
        echo "Error deleting recipe: " . mysqli_error($conn);
    }
} else {
    header("Location: pending.php");
}
?>