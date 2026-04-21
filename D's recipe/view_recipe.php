<?php
session_start();
include "db.php";

if (!isset($_GET['id'])) {
    header("Location: recipe.php");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT f.*, u.username 
        FROM recipes_food f 
        LEFT JOIN users u ON f.user_id = u.id 
        WHERE f.id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Recipe not found!";
    exit;
}

// Convert comma-separated values to arrays for better display
$ingredients = array_filter(array_map('trim', explode(',', $row['ingredients'] ?? '')));
$steps = array_filter(array_map('trim', explode(',', $row['steps'] ?? '')));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view.css">
    <link rel="icon" type="image/png" href="images/app icon.png">
    <title><?= htmlspecialchars($row['recipe_name']) ?> - D's Recipe</title>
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

    <div class="recipe-details">
        <img src="food_images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['recipe_name']) ?>">
        <h1><?= htmlspecialchars($row['recipe_name']) ?></h1>
        
        <p class="type-tag"><?= htmlspecialchars(ucfirst($row['food_type'])) ?></p>
        <p class="uploaded-by"><strong>Uploaded by:</strong> <?= htmlspecialchars($row['username'] ?? 'Anonymous') ?></p>

        <div class="ingredients-section">
            <h3>Ingredients:</h3>
            <ul>
                <?php foreach ($ingredients as $item): ?>
                    <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="steps-section">
            <h3>Steps:</h3>
            <ul>
                <?php foreach ($steps as $index => $step): ?>
                    <li><?= htmlspecialchars($step) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</body>
</html>