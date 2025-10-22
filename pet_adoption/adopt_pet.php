<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Adopt Pet</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container">
        <?php
        if (isset($_GET['pet_id'])) {
            $pet_id = $_GET['pet_id'];
            $pet = $conn->query("SELECT * FROM pets WHERE id=$pet_id")->fetch_assoc();

            if ($pet) {
                echo "<h1>Adopt {$pet['name']}</h1>
                      <img src='{$pet['image']}' class='adopt-img'>
                      <p><strong>Breed:</strong> {$pet['breed']}</p>
                      <p><strong>Age:</strong> {$pet['age']} years</p>
                      <p>{$pet['description']}</p>";
            }
        }
        ?>

        <form method="POST">
            <input type="text" name="adopter_name" placeholder="Your Name" required><br>
            <input type="text" name="contact" placeholder="Email or Phone" required><br>
            <button type="submit" name="submit">Submit Request</button>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $name = $_POST['adopter_name'];
            $contact = $_POST['contact'];

            $sql = "INSERT INTO adoptions (pet_id, adopter_name, contact) VALUES ('$pet_id', '$name', '$contact')";
            if ($conn->query($sql)) {
                echo "<p class='success'>✅ Your adoption request has been submitted!</p>";
            } else {
                echo "<p class='error'>❌ Error submitting request.</p>";
            }
        }
        ?>
    </div>
</body>
</html>
