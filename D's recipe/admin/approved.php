<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.html");
    exit;
}

include "../db.php";

// Handle DELETE request (for permanent deletion)
if (isset($_GET['delete']) && isset($_GET['type']) && isset($_GET['id'])) {
    $type = $_GET['type'];
    $id = intval($_GET['id']);

    if ($type == 'Food') {
        $del_sql = "DELETE FROM recipes_food WHERE id = $id";
    } elseif ($type == 'Drink') {
        $del_sql = "DELETE FROM recipes_drink WHERE id = $id";
    }

    if (mysqli_query($conn, $del_sql)) {
        echo "<script>alert('Recipe deleted successfully!'); window.location='approved.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error deleting recipe!');</script>";
    }
}

// FETCH APPROVED ITEMS (FOOD + DRINKS)
$sql = "
    SELECT 
        f.id, 
        f.recipe_name, 
        f.image, 
        f.food_type AS type, 
        'Food' AS category, 
        u.username AS uploaded_user, 
        a.username AS approved_admin
    FROM recipes_food f
    LEFT JOIN users u ON f.user_id = u.id
    LEFT JOIN users a ON f.approved_by = a.id
    WHERE f.status = 'approved'
    
    UNION ALL
    
    SELECT 
        d.id, 
        d.recipe_name, 
        d.image, 
        d.drink_type AS type, 
        'Drink' AS category, 
        u.username AS uploaded_user, 
        a.username AS approved_admin
    FROM recipes_drink d
    LEFT JOIN users u ON d.user_id = u.id
    LEFT JOIN users a ON d.approved_by = a.id
    WHERE d.status = 'approved'
    
    ORDER BY id DESC
";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Approved Recipes</title>
<link rel="stylesheet" href="admin.css">
</head>

<body>
            <div class="navbar">
        <div class="logo">D's recipe Admin</div>
        <nav>
            <a href="pending.php">Pending</a>
            <a href="approved.php">Approved</a>
            <a href="../logout.php" class="logout-button">Logout</a>
        </nav>
</div>

<h2 class="section-title">Approved Recipes</h2>

<div class="card-container">
<?php if (mysqli_num_rows($result) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <?php
            $image_folder = ($row['category'] == 'Food') ? '../food_images/' : '../drink_images/';
        ?>
        <div class="card">
            <img src="<?= $image_folder . htmlspecialchars($row['image']); ?>" alt="<?= htmlspecialchars($row['recipe_name']); ?>">
            <h3><?= htmlspecialchars($row['recipe_name']); ?></h3>
            <span class="type-label"><?= htmlspecialchars($row['type']); ?></span>
            <p><strong>Category:</strong> <?= htmlspecialchars($row['category']); ?></p>
            <p><strong>Uploaded by:</strong> <?= htmlspecialchars($row['uploaded_user'] ?? 'Unknown'); ?></p>
            <p><strong>Approved by:</strong> <?= htmlspecialchars($row['approved_admin'] ?? 'Admin'); ?></p>

            <div class="btn-container">
                <a href="review.php?type=<?= urlencode(strtolower($row['category'])) ?>&id=<?= $row['id'] ?>" class="btn btn-review">Review</a>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center; font-size:18px; color:#555;">No approved recipes yet.</p>
<?php endif; ?>
</div>

</body>
</html>
