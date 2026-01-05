<?php
$conn = mysqli_connect("localhost", "root", "", "aldc");

if (!$conn) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}
