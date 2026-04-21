<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.html");
    exit;
}

include '../db.php';

if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = intval($_GET['id']);
    $type = $_GET['type']; // 'food' or 'drink'
    $source = $_GET['source'] ?? ''; // FIXED: Changed 'from' to 'source'

    if ($type === 'food') {
        $table = 'recipes_food';
        $folder = '../food_images/';
        $typeColumn = 'food_type';
    } else {
        $table = 'recipes_drink';
        $folder = '../drink_images/';
        $typeColumn = 'drink_type';
    }

    $sql = "SELECT r.*, u.username 
            FROM $table r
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

$ingredients = array_filter(array_map('trim', explode(',', $row['ingredients'] ?? '')));
$steps = array_filter(array_map('trim', explode(',', $row['steps'] ?? '')));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../view.css">
    <link rel="icon" type="image/png" href="../images/app icon.png">
    <title><?= htmlspecialchars($row['recipe_name']) ?> - D's Recipe</title>

    <style>
        .action-buttons {
            margin-top: 20px;
            text-align: center;
        }

        .action-buttons form {
            display: inline-block;
            margin: 0 10px;
        }

        .action-buttons button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .action-buttons button:hover {
            background: #218838;
        }

        .action-buttons button.delete {
            background: #dc3545;
        }

        .action-buttons button.delete:hover {
            background: #c82333;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="logo">D's Recipe Admin</div>
        <nav>
            <a href="pending.php">Pending</a>
            <a href="approved.php">Approved</a>
            <a href="../logout.php" class="logout-button">Logout</a>
        </nav>
    </div>

    <div class="recipe-details">
        <img src="<?= $folder . htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['recipe_name']) ?>">
        <h2><?= htmlspecialchars($row['recipe_name']) ?></h2>

        <p class="type-tag"><?= htmlspecialchars(ucfirst($row[$typeColumn])) ?></p>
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

        <div class="action-buttons">
            <?php if ($source === 'pending'): ?>
                <!-- Approve Button - Only show for pending recipes -->
                <form action="update_status.php" method="GET">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="type" value="<?= $type ?>">
                    <input type="hidden" name="s" value="approved">
                    <button type="submit">✓ Approve Recipe</button>
                </form>
            <?php endif; ?>

            <!-- Delete Button - Show for both pending and approved -->
            <form action="delete_recipe.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this recipe?');">
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="hidden" name="type" value="<?= $type ?>">
                <input type="hidden" name="source" value="<?= $source ?>">
                <button type="submit" class="delete">🗑 Delete Recipe</button>
            </form>
        </div>
    </div>
</body>
</html>