<?php
session_start();
include "db.php";

// Filter logic
$filter = "";
$where = "";
if (isset($_GET['filter']) && $_GET['filter'] != "") {
    $filter = $_GET['filter'];
    $where = "WHERE food_type='$filter'";
}

$sql = "SELECT * FROM recipes_food $where ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="recipe.css">
    <link rel="icon" type="image/png" href="images/app icon.png">
    <title>D's Recipe</title>
</head>

<body>
    <div class="navbar">
        <div class="logo">D's recipe</div>
        <nav>
            <a href="index.html">Home</a>
            <a href="recipe.php">Recipe</a>
            <a href="drinks.html">Drinks</a>
            <a href="upload.html">Upload yours</a>
            <a href="logout.php" class="logout-button">Logout</a>
        </nav>
    </div>

    <div class="filter-bar">
        <form method="GET" action="">
            <select name="filter">
                <option value="">All</option>
                <option value="veg" <?= ($filter == 'veg') ? 'selected' : '' ?>>Veg</option>
                <option value="nonveg" <?= ($filter == 'nonveg') ? 'selected' : '' ?>>Non-Veg</option>
            </select>
            <button type="submit">Filter</button>
        </form>
    </div>

    <div class="content">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "
                <div class='card'>
                    <img src='food_images/{$row['image']}' alt='{$row['food_type']}'>
                    <h4>{$row['recipe_name']}</h4>
                    <h4>{$row['food_type']}</h4>
                    <a href='view_recipe.php?id={$row['id']}'>View Recipe</a>
                </div>
                ";
            }
        } else {
            echo "<p class='no-data'>No recipes found!</p>";
        }
        ?>
    </div>
</body>

</html>
