<?php
header("Content-Type: application/json");
require_once "../../../config/db.php";

$sql = "
SELECT 
    p.property_id,
    p.property_code,
    p.lot_size,
    p.price,
    p.status,
    pr.project_name,
    pr.project_type,
    l.city,
    l.province
FROM property p
JOIN project pr ON p.project_id = pr.project_id
JOIN location l ON p.location_id = l.location_id
ORDER BY p.property_id DESC
";

$result = mysqli_query($conn, $sql);

$properties = [];

while ($row = mysqli_fetch_assoc($result)) {
    $properties[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $properties
]);

