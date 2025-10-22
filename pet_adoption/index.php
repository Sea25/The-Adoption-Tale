<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Pet Adoption Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container">
        <h1>🐾 Welcome to Pet Adoption Portal 🐾</h1>
        <p>Find your new furry friend today!</p>

        <h2>Latest Pets</h2>
        <div class="pet-container">
            <?php
            $sql = "SELECT * FROM pets ORDER BY id DESC LIMIT 3";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='pet-card'>
                            <img src='{$row['image']}' alt='{$row['name']}'>
                            <h3>{$row['name']}</h3>
                            <p>{$row['breed']} | {$row['age']} years</p>
                            <a href='adopt_pet.php?pet_id={$row['id']}' class='btn'>Adopt</a>
                          </div>";
                }
            } else {
                echo "<p>No pets available right now.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>
