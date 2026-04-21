<?php
session_start();
if(!isset($_SESSION['user_id'])){
    // not logged in
    echo "<script>alert('Please login to upload a recipe!'); window.location='login.html';</script>";
    exit();
}
include "db.php";

if(isset($_POST['submit'])){

    $user_id     = $_SESSION['user_id']; // IMPORTANT
    $recipe_name = $_POST['recipe_name'];
    $drink_type  = $_POST['drink_type'];
    $ingredients = $_POST['ingredients'];
    $steps       = $_POST['steps'];

    // ---- check duplicate ----
    $check = "SELECT * FROM recipes_drink 
              WHERE recipe_name='$recipe_name' 
              AND user_id=$user_id";
    $res = mysqli_query($conn,$check);

    if(mysqli_num_rows($res) > 0){
        echo "You already uploaded this drink recipe!";
        exit;
    }

    // ---- image upload ----
    $image_name = $_FILES['image']['name'];
    $tmp        = $_FILES['image']['tmp_name'];

    $upload_to = "drink_images/" . $image_name;
    move_uploaded_file($tmp, $upload_to);

    // ---- insert ----
    $sql = "INSERT INTO recipes_drink(recipe_name,user_id,image,drink_type,ingredients,steps,status)
            VALUES('$recipe_name',$user_id,'$image_name','$drink_type','$ingredients','$steps','pending')";

    if(mysqli_query($conn,$sql)){
        echo "Drink uploaded and waiting for admin approval!";
    }else{
        echo "Error : ".$conn->error;
    }
}
?>
