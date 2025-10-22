<?php include 'db_connect.php'; ?>

<?php
// Delete pet if delete_id is set
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $conn->query("DELETE FROM pets WHERE id=$delete_id");
    header("Location: view_pets.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Pets</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container">
        <h1>Available Pets for Adoption</h1>
        <div class="pet-container">
            <?php
            $sql = "SELECT * FROM pets";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='pet-card'>
                            <img src='{$row['image']}' alt='{$row['name']}'>
                            <h3>{$row['name']}</h3>
                            <p>{$row['breed']} | {$row['age']} years</p>
                            <p>{$row['description']}</p>
                            <div style='width:100%; display:flex; justify-content:space-between; gap:10px;'>
                                <a href='adopt_pet.php?pet_id={$row['id']}' class='btn'>Adopt</a>
                                <a href='view_pets.php?delete_id={$row['id']}' class='btn delete-btn'>Delete</a>
                            </div>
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
