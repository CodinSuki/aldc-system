<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "../config/db.php";

$query = "SELECT property_id, property_name, property_type, location, size, price, status 
          FROM properties 
          WHERE status = 'Available'";

$result = mysqli_query($conn, $query);

$properties = [];

while ($row = mysqli_fetch_assoc($result)) {
    $properties[] = $row;
}

echo json_encode($properties);
