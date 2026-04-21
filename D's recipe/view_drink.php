<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Join recipes_drink and users table to get uploader name
    $sql = "SELECT r.*, u.username 
            FROM recipes_drink r
            LEFT JOIN users u ON r.user_id = u.id
            WHERE r.id = $id";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "<p>Recipe not found!</p>";
        exit;
    }
} else {
    echo "<p>Invalid Request!</p>";
    exit;
}

// Convert comma-separated text into array
$ingredients = array_filter(array_map('trim', explode(',', $row['ingredients'] ?? '')));
$steps = array_filter(array_map('trim', explode(',', $row['steps'] ?? '')));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view.css?v=2">
    <link rel="icon" type="image/png" href="images/app icon.png">
    <title><?= htmlspecialchars($row['recipe_name']) ?> - D's Recipe</title>

    <style>
        ul {
            text-align: left;
            margin: 10px 0 20px 50px;
        }

        li {
            margin: 5px 0;
            list-style-type: none;
            font-size: 20px;
        }
    </style>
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
        <img src="drink_images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['recipe_name']) ?>">
        <h2><?= htmlspecialchars($row['recipe_name']) ?></h2>
        <p><strong>Uploaded by:</strong> <?= htmlspecialchars($row['username'] ?? 'Unknown User') ?></p>

        <h3>Ingredients:</h3>
        <ul>
            <?php foreach ($ingredients as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
        </ul>

        <h3>Steps:</h3>
        <ul>
            <?php foreach ($steps as $step): ?>
                <li><?= htmlspecialchars($step) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
