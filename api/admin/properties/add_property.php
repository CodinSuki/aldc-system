<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once('../../../config/db.php');

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Basic validation
$required = ['project_id', 'location_id', 'lot_size', 'price'];

foreach ($required as $field) {
    if (!isset($data[$field]) || $data[$field] === '') {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "error" => "Missing required field: $field"
        ]);
        exit;
    }
}

// Sanitize inputs
$project_id   = (int)$data['project_id'];
$location_id  = (int)$data['location_id'];
$landowner_id = isset($data['landowner_id']) ? (int)$data['landowner_id'] : null;
$property_code = $data['property_code'] ?? null;
$lot_size     = (float)$data['lot_size'];
$price        = (float)$data['price'];
$status       = $data['status'] ?? 'Available';

// Prepare SQL
$sql = "INSERT INTO property 
        (project_id, location_id, landowner_id, property_code, lot_size, price, status)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "iiisdss",
    $project_id,
    $location_id,
    $landowner_id,
    $property_code,
    $lot_size,
    $price,
    $status
);

// Execute
if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "success" => true,
        "property_id" => mysqli_insert_id($conn)
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => mysqli_error($conn)
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
