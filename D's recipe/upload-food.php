<?php
session_start();
if(!isset($_SESSION['user_id'])){
    // not logged in
    echo "<script>alert('Please login to upload a recipe!'); window.location='login.html';</script>";
    exit();
}
include "db.php";

if(isset($_POST['submit'])){

    $user_id      = $_SESSION['user_id'];   // IMPORTANT
    $recipe_name  = $_POST['recipe_name'];
    $food_type    = $_POST['food_type'];
    $ingredients  = $_POST['ingredients'];
    $steps        = $_POST['steps'];

    // ---- duplicate check ----
    $check = "SELECT * FROM recipes_food
              WHERE recipe_name='$recipe_name'
              AND user_id=$user_id";
    $res = mysqli_query($conn,$check);

    if(mysqli_num_rows($res) > 0){
        echo "You already uploaded this recipe!";
        exit;
    }

    // ---- image upload ----
    $image_name = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $upload_to = "food_images/" . $image_name;
    move_uploaded_file($tmp, $upload_to);

    // ---- insert ----
    $sql = "INSERT INTO recipes_food(recipe_name,user_id,image,food_type,ingredients,steps,status)
            VALUES('$recipe_name',$user_id,'$image_name','$food_type','$ingredients','$steps','pending')";

    if(mysqli_query($conn,$sql)){
        echo "Food uploaded and waiting for admin approval!";
    }else{
        echo "Error : ".$conn->error;
    }
}
?>
