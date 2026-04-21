<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Milkshakes - D's Recipe</title>
  <link rel="stylesheet" href="recipe.css">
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

  <div class="content">
    <?php
    $sql = "SELECT * FROM recipes_drink WHERE drink_type='shake' AND status='approved'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "
        <div class='card'>
          <img src='drink_images/{$row['image']}' alt='{$row['recipe_name']}'>
          <h4>{$row['recipe_name']}</h4>
          <a href='view_drink.php?id={$row['id']}' class='btn'>View Recipe</a>
        </div>
        ";
      }
    } else {
      echo "<p>No approved milkshake recipes available.</p>";
    }
    ?>
  </div>
</body>
</html>
