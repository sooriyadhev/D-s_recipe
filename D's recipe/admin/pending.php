<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.html");
    exit;
}
include "../db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pending Recipes</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="navbar">
    <div class="logo">D's Recipe Admin</div>
    <nav>
        <a href="pending.php" class="active">Pending</a>
        <a href="approved.php">Approved</a>
        <a href="../logout.php" class="logout-button">Logout</a>
    </nav>
</div>

<h2 class="section-title">Pending Recipes</h2>
<div class="card-container">
<?php
// FOOD
$sql_food = "SELECT f.*, u.username FROM recipes_food f LEFT JOIN users u ON f.user_id=u.id WHERE f.status='pending'";
$res_food = mysqli_query($conn, $sql_food);

// DRINK
$sql_drink = "SELECT d.*, u.username FROM recipes_drink d LEFT JOIN users u ON d.user_id=u.id WHERE d.status='pending'";
$res_drink = mysqli_query($conn, $sql_drink);

if(mysqli_num_rows($res_food) > 0){
    while($row = mysqli_fetch_assoc($res_food)){
        echo "
        <div class='card'>
            <img src='../food_images/{$row['image']}' alt='Food Image'>
            <h3>{$row['recipe_name']}</h3>
            <p><strong>Type:</strong> {$row['food_type']}</p>
            <p><strong>By:</strong> {$row['username']}</p>
            <a href='review.php?type=food&id={$row['id']}&source=pending' class='btn'>Review</a>
        </div>";
    }
}

if(mysqli_num_rows($res_drink) > 0){
    while($row2 = mysqli_fetch_assoc($res_drink)){
        echo "
        <div class='card'>
            <img src='../drink_images/{$row2['image']}' alt='Drink Image'>
            <h3>{$row2['recipe_name']}</h3>
            <p><strong>Type:</strong> {$row2['drink_type']}</p>
            <p><strong>By:</strong> {$row2['username']}</p>
            <a href='review.php?type=drink&id={$row2['id']}&source=pending' class='btn'>Review</a>
        </div>";
    }
}
?>
</div>
</body>
</html>
