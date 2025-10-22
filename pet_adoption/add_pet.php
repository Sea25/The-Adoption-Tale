<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add a Pet</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container">
        <h1>Add a New Pet</h1>
        <form method="POST">
            <input type="text" name="name" placeholder="Pet Name" required><br>
            <input type="number" name="age" placeholder="Age" required><br>
            <input type="text" name="breed" placeholder="Breed / Type" required><br>
            <textarea name="description" placeholder="Description" required></textarea><br>
            <input type="text" name="image" placeholder="Image URL or path (e.g., images/fluffy.jpg)" required><br>
            <button type="submit" name="submit">Add Pet</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $name = $_POST['name'];
            $age = $_POST['age'];
            $breed = $_POST['breed'];
            $description = $_POST['description'];
            $image = $_POST['image'];

            $sql = "INSERT INTO pets (name, age, breed, description, image) VALUES ('$name', '$age', '$breed', '$description', '$image')";
            if ($conn->query($sql)) {
                echo "<p class='success'>✅ Pet added successfully!</p>";
            } else {
                echo "<p class='error'>❌ Error adding pet.</p>";
            }
        }
        ?>
    </div>
</body>
</html>
