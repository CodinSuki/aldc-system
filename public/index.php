<?php include "../config/db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>ALDC Properties</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h1>ALDC Property Listings</h1>

<a href="add_property.php">Add New Property</a>

<table>
    <tr>
        <th>Name</th>
        <th>Type</th>
        <th>Location</th>
        <th>Size</th>
        <th>Price</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM properties");

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= $row['property_name'] ?></td>
    <td><?= $row['property_type'] ?></td>
    <td><?= $row['location'] ?></td>
    <td><?= $row['size'] ?></td>
    <td>₱<?= number_format($row['price'], 2) ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <a href="edit_property.php?id=<?= $row['property_id'] ?>">Edit</a> |
        <a href="delete_property.php?id=<?= $row['property_id'] ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
