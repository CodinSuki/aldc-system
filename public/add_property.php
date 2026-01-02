<?php include "../config/db.php"; ?>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $location = $_POST['location'];
    $size = $_POST['size'];
    $price = $_POST['price'];

    $query = "INSERT INTO properties 
        (property_name, property_type, location, size, price)
        VALUES ('$name', '$type', '$location', '$size', '$price')";

    mysqli_query($conn, $query);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Add Property</title></head>
<body>

<h2>Add Property</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Property Name" required><br>
    
    <select name="type">
        <option>Residential</option>
        <option>Agricultural</option>
        <option>Commercial</option>
        <option>Industrial</option>
    </select><br>

    <input type="text" name="location" placeholder="Location" required><br>
    <input type="text" name="size" placeholder="Size"><br>
    <input type="number" name="price" placeholder="Price"><br>

    <button type="submit" name="submit">Save</button>
</form>

</body>
</html>
